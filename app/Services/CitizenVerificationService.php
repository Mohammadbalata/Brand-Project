<?php

namespace App\Services;

use App\Models\Citizen;
use App\Models\CivilRegistry;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class CitizenVerificationService
{
    /**
     * Verify national ID and generate security questions
     *
     * @param string $nationalId
     * @return array
     * @throws UnauthorizedHttpException
     * @throws HttpException
     */
    public function verifyNationalId(string $nationalId): array
    {
        $idNum = (int) $nationalId;
        if ($idNum <= 0 || !is_numeric($nationalId)) {
            throw new UnauthorizedHttpException('', 'الرقم الوطني غير صالح');
        }

        // Fetch person from civil registry
        $person = CivilRegistry::where('national_id', $nationalId)->first();

        if (!$person) {
            throw new UnauthorizedHttpException('', 'الرقم الوطني غير موجود في السجل المدني');
        }

        // Upsert citizen record
        $result = $this->upsertCitizenToNationalVerified($nationalId);
        $citizen = $result['citizen'];
        $message = $result['message'];

        // Build verification questions
        $allQuestions = $this->buildVerificationQuestions($person);

        if (count($allQuestions) === 0) {
            throw new HttpException(400, 'بيانات غير كافية لتوليد أسئلة التحقق');
        }

        // Select 2 random questions
        $selectedQuestions = $this->selectRandomQuestions($allQuestions, 2);

        return [
            'success' => true,
            'message' => $message,
            'verification_status' => $citizen->verification_status,
            'questions' => $selectedQuestions,
        ];
    }

    /**
     * Verify security questions answers
     *
     * @param string $nationalId
     * @param array $answers
     * @return array
     * @throws UnauthorizedHttpException
     * @throws AccessDeniedHttpException
     */
    public function verifySecurityQuestions(string $nationalId, array $answers): array
    {
        $citizen = Citizen::where('national_id', $nationalId)->first();

        if (!$citizen) {
            throw new UnauthorizedHttpException('', 'المواطن غير موجود');
        }

        if ($citizen->verification_status === 'QUESTIONS_VERIFIED' && $citizen->password) {
            throw new AccessDeniedHttpException('تم التحقق من الرقم الوطني مسبقاً توجه لصفحة الدخول');
        }

        // Validate answers
        $isValid = $this->validateAnswers($nationalId, $answers);

        if (!$isValid) {
            throw new UnauthorizedHttpException('', 'فشل التحقق من الهوية - إجابات غير صحيحة');
        }

        // Update verification status
        $citizen->update([
            'verification_status' => 'NATIONAL_ID_VERIFIED',
        ]);

        return [
            'success' => true,
            'message' => 'تم التحقق من الأسئلة الأمنية بنجاح. يمكنك الآن إكمال التسجيل.',
        ];
    }

    // ============================================
    // PRIVATE HELPER METHODS
    // ============================================

    /**
     * Upsert citizen to national verified status
     *
     * @param string $nationalId
     * @return array
     * @throws AccessDeniedHttpException
     * @throws HttpException
     */
    private function upsertCitizenToNationalVerified(string $nationalId): array
    {
        $citizen = Citizen::where('national_id', $nationalId)->first();

        if ($citizen) {
            // Check if already at or beyond national_id_verified stage
            if ($citizen->verification_status === 'QUESTIONS_VERIFIED' && $citizen->password) {
                throw new AccessDeniedHttpException('تم التحقق من الرقم الوطني مسبقاً توجه لصفحة الدخول');
            }

            return [
                'citizen' => $citizen,
                'message' => 'تم التحقق من الرقم الوطني للمواطن الموجود',
            ];
        }

        // Create new citizen
        try {
            $newCitizen = Citizen::create([
                'national_id' => $nationalId,
                'verification_status' => 'NATIONAL_ID_VERIFIED',
            ]);

            return [
                'citizen' => $newCitizen,
                'message' => 'تم إنشاء المواطن والتحقق من الرقم الوطني',
            ];
        } catch (\Exception $e) {
            // Handle race condition (duplicate key)
            if ($e->getCode() == 23000) { // Integrity constraint violation
                $existing = Citizen::where('national_id', $nationalId)->first();

                if ($existing) {
                    $existing->update([
                        'verification_status' => 'NATIONAL_ID_VERIFIED',
                    ]);

                    return [
                        'citizen' => $existing,
                        'message' => 'تم التحقق من الرقم الوطني (تم معالجة الإنشاء المتزامن)',
                    ];
                }
            }

            throw new HttpException(500, 'فشل التحقق من الرقم الوطني');
        }
    }

    /**
     * Build verification questions from civil registry data
     * Questions are contextual based on the person's role in the family
     *
     * @param CivilRegistry $person
     * @return array
     */
    private function buildVerificationQuestions(CivilRegistry $person): array
    {
        $questions = [];

        // Determine the person's role in the family
        // If relationship is "ابن" → they are a child, ask about parents
        // If relationship is "رب الاسرة" or "زوج" → they are a parent, ask about children
        // If they have their own children → ask about children
        $isChild = ($person->relationship === 'ابن');
        
        // Check if this person has children (they would be head of family for their children)
        $hasChildren = CivilRegistry::where('father_national_id', $person->national_id)
            ->orWhere('mother_national_id', $person->national_id)
            ->exists();

        // Strategy:
        // 1. If person has children → ask about their children and spouse
        // 2. If person is a child (no children) → ask about their parents and siblings
        // 3. Always include personal birth date
        
        if ($hasChildren) {
            // This person is a parent - ask about their children
            $this->addChildrenQuestions($questions, $person);
            $this->addSpouseQuestions($questions, $person);
        } else {
            // This person doesn't have children - ask about their parents
            $this->addParentQuestions($questions, $person);
            // Optionally add siblings questions for more variety
            $this->addSiblingsQuestions($questions, $person);
        }

        // Always add personal birth date question
        if ($person->birth_date) {
            $questions[] = [
                'key' => "personal_{$person->id}_bd",
                'question' => 'ما هو تاريخ ميلادك؟ (يوم/شهر/سنة)',
                'en_question' => 'What is your birth date? (DD/MM/YYYY)',
            ];
        }

        return $questions;
    }

    /**
     * Add questions about the person's children
     *
     * @param array &$questions
     * @param CivilRegistry $person
     * @return void
     */
    private function addChildrenQuestions(array &$questions, CivilRegistry $person): void
    {
        // Get children where this person is the father or mother
        $children = CivilRegistry::where(function($query) use ($person) {
            $query->where('father_national_id', $person->national_id)
                  ->orWhere('mother_national_id', $person->national_id);
        })->get();

        if ($children->isEmpty()) {
            return;
        }

        $sons = $children->where('gender', 'ذكر')->values();
        $daughters = $children->where('gender', 'أنثى')->values();

        // Add son questions
        foreach ($sons as $index => $son) {
            if ($son->first_name) {
                $questions[] = [
                    'key' => "son_{$index}_{$son->id}_nid",
                    'question' => "ما هو الرقم الوطني لابنك {$son->first_name}؟",
                    'en_question' => "What is the national ID of your son ({$son->first_name})?",
                ];

                if ($son->birth_date) {
                    $questions[] = [
                        'key' => "son_{$index}_{$son->id}_bd",
                        'question' => "ما هو تاريخ ميلاد ابنك {$son->first_name}؟ (يوم/شهر/سنة)",
                        'en_question' => "What is the birth date of your son ({$son->first_name})? (DD/MM/YYYY)",
                    ];
                }
            }
        }

        // Add daughter questions
        foreach ($daughters as $index => $daughter) {
            if ($daughter->first_name) {
                $questions[] = [
                    'key' => "daughter_{$index}_{$daughter->id}_nid",
                    'question' => "ما هو الرقم الوطني لابنتك {$daughter->first_name}؟",
                    'en_question' => "What is the national ID of your daughter ({$daughter->first_name})?",
                ];

                if ($daughter->birth_date) {
                    $questions[] = [
                        'key' => "daughter_{$index}_{$daughter->id}_bd",
                        'question' => "ما هو تاريخ ميلاد ابنتك {$daughter->first_name}؟ (يوم/شهر/سنة)",
                        'en_question' => "What is the birth date of your daughter ({$daughter->first_name})? (DD/MM/YYYY)",
                    ];
                }
            }
        }
    }

    /**
     * Add questions about the person's spouse
     *
     * @param array &$questions
     * @param CivilRegistry $person
     * @return void
     */
    private function addSpouseQuestions(array &$questions, CivilRegistry $person): void
    {
        // Get spouse from the same family
        $headOfFamilyId = $person->head_of_family_id ?? $person->national_id;
        
        $spouse = CivilRegistry::where('head_of_family_id', $headOfFamilyId)
            ->where('relationship', 'زوج')
            ->where('national_id', '!=', $person->national_id)
            ->first();

        if (!$spouse) {
            return;
        }

        $questions[] = [
            'key' => "spouse_{$spouse->id}_nid",
            'question' => 'ما هو الرقم الوطني لزوجك/زوجتك؟',
            'en_question' => "What is the national ID of your spouse ({$spouse->first_name})?",
        ];

        if ($spouse->birth_date) {
            $questions[] = [
                'key' => "spouse_{$spouse->id}_bd",
                'question' => 'ما هو تاريخ ميلاد زوجك/زوجتك؟ (يوم/شهر/سنة)',
                'en_question' => "What is the birth date of your spouse ({$spouse->first_name})? (DD/MM/YYYY)",
            ];
        }
    }

    /**
     * Add questions about the person's parents
     *
     * @param array &$questions
     * @param CivilRegistry $person
     * @return void
     */
    private function addParentQuestions(array &$questions, CivilRegistry $person): void
    {
        // Get father
        if ($person->father_national_id) {
            $father = CivilRegistry::where('national_id', $person->father_national_id)->first();
            
            if ($father) {
                $questions[] = [
                    'key' => "father_{$father->id}_nid",
                    'question' => 'ما هو الرقم الوطني لوالدك؟',
                    'en_question' => "What is the national ID of your father ({$father->first_name})?",
                ];

                if ($father->birth_date) {
                    $questions[] = [
                        'key' => "father_{$father->id}_bd",
                        'question' => 'ما هو تاريخ ميلاد والدك؟ (يوم/شهر/سنة)',
                        'en_question' => "What is the birth date of your father ({$father->first_name})? (DD/MM/YYYY)",
                    ];
                }
            }
        }

        // Get mother
        if ($person->mother_national_id) {
            $mother = CivilRegistry::where('national_id', $person->mother_national_id)->first();
            
            if ($mother) {
                $questions[] = [
                    'key' => "mother_{$mother->id}_nid",
                    'question' => 'ما هو الرقم الوطني لوالدتك؟',
                    'en_question' => "What is the national ID of your mother ({$mother->first_name})?",
                ];

                if ($mother->birth_date) {
                    $questions[] = [
                        'key' => "mother_{$mother->id}_bd",
                        'question' => 'ما هو تاريخ ميلاد والدتك؟ (يوم/شهر/سنة)',
                        'en_question' => "What is the birth date of your mother ({$mother->first_name})? (DD/MM/YYYY)",
                    ];
                }
            }
        }
    }

    /**
     * Add questions about the person's siblings (optional, for more variety)
     *
     * @param array &$questions
     * @param CivilRegistry $person
     * @return void
     */
    private function addSiblingsQuestions(array &$questions, CivilRegistry $person): void
    {
        // Get siblings (people with same head_of_family_id and relationship "ابن")
        $headOfFamilyId = $person->head_of_family_id;
        
        if (!$headOfFamilyId) {
            return;
        }

        $siblings = CivilRegistry::where('head_of_family_id', $headOfFamilyId)
            ->where('relationship', 'ابن')
            ->where('national_id', '!=', $person->national_id)
            ->get();

        if ($siblings->isEmpty()) {
            return;
        }

        // Limit to 2 siblings to avoid too many questions
        $siblings = $siblings->take(2);

        foreach ($siblings as $index => $sibling) {
            if ($sibling->first_name) {
                $siblingType = $sibling->gender === 'ذكر' ? 'brother' : 'sister';
                $siblingArabic = $sibling->gender === 'ذكر' ? 'أخيك' : 'أختك';

                $questions[] = [
                    'key' => "sibling_{$index}_{$sibling->id}_nid",
                    'question' => "ما هو الرقم الوطني ل{$siblingArabic} {$sibling->first_name}؟",
                    'en_question' => "What is the national ID of your {$siblingType} ({$sibling->first_name})?",
                ];

                if ($sibling->birth_date) {
                    $questions[] = [
                        'key' => "sibling_{$index}_{$sibling->id}_bd",
                        'question' => "ما هو تاريخ ميلاد {$siblingArabic} {$sibling->first_name}؟ (يوم/شهر/سنة)",
                        'en_question' => "What is the birth date of your {$siblingType} ({$sibling->first_name})? (DD/MM/YYYY)",
                    ];
                }
            }
        }
    }

    /**
     * Validate user answers against civil registry data
     *
     * @param string $nationalId
     * @param array $answers
     * @return bool
     */
    private function validateAnswers(string $nationalId, array $answers): bool
    {
        // Extract person IDs from question keys
        $personIds = [];
        $questionMetadata = [];

        foreach (array_keys($answers) as $key) {
            $personId = null;
            $field = null;

            if (str_starts_with($key, 'son_') || str_starts_with($key, 'daughter_') || str_starts_with($key, 'sibling_')) {
                $parts = explode('_', $key);
                $personId = (int) $parts[2];
                $field = $parts[3];
            } elseif (str_starts_with($key, 'spouse_')) {
                $parts = explode('_', $key);
                $personId = (int) $parts[1];
                $field = $parts[2];
            } elseif (str_starts_with($key, 'personal_')) {
                $parts = explode('_', $key);
                $personId = (int) $parts[1];
                $field = $parts[2];
            } elseif (str_starts_with($key, 'father_')) {
                $parts = explode('_', $key);
                $personId = (int) $parts[1];
                $field = $parts[2];
            } elseif (str_starts_with($key, 'mother_')) {
                $parts = explode('_', $key);
                $personId = (int) $parts[1];
                $field = $parts[2];
            } else {
                return false;
            }

            if (!$personId || $personId <= 0) {
                return false;
            }

            $personIds[] = $personId;
            $questionMetadata[] = [
                'key' => $key,
                'person_id' => $personId,
                'field' => $field,
            ];
        }

        // Fetch all persons we need to validate against
        $persons = CivilRegistry::whereIn('id', $personIds)->get();

        // Create a map for quick lookup
        $personMap = [];
        foreach ($persons as $person) {
            $personMap[$person->id] = $person;
        }

        // Validate each answer
        foreach ($questionMetadata as $questionMeta) {
            $userAnswer = trim($answers[$questionMeta['key']] ?? '');

            if (empty($userAnswer)) {
                return false;
            }

            if (!isset($personMap[$questionMeta['person_id']])) {
                return false;
            }

            $person = $personMap[$questionMeta['person_id']];

            // Validate based on field type
            if ($questionMeta['field'] === 'nid') {
                $personNationalId = (string) $person->national_id;
                if ($personNationalId !== $userAnswer) {
                    return false;
                }
            } elseif ($questionMeta['field'] === 'bd') {
                if (!$this->compareDates($person->birth_date, $userAnswer)) {
                    return false;
                }
            } else {
                return false;
            }
        }

        return true;
    }

    /**
     * Compare two dates regardless of format
     * Handles various date formats and normalizes them for comparison
     *
     * @param string|null $dbDate Date from database
     * @param string|null $userDate Date from user input
     * @return bool
     */
    private function compareDates(?string $dbDate, ?string $userDate): bool
    {
        // If either date is null or empty, they don't match
        if (empty($dbDate) || empty($userDate)) {
            return false;
        }

        try {
            // Parse database date (usually Y-m-d format)
            $dbDateObj = \Carbon\Carbon::parse($dbDate);
            
            // Try to parse user date with multiple possible formats
            $userDateObj = null;
            
            // Common date formats to try
            $formats = [
                'd/m/Y',    // 14/06/1999
                'd-m-Y',    // 14-06-1999
                'd.m.Y',    // 14.06.1999
                'Y-m-d',    // 1999-06-14
                'Y/m/d',    // 1999/06/14
                'm/d/Y',    // 06/14/1999 (US format)
                'd/m/y',    // 14/06/99
                'd-m-y',    // 14-06-99
            ];

            foreach ($formats as $format) {
                try {
                    $userDateObj = \Carbon\Carbon::createFromFormat($format, trim($userDate));
                    // If parsing succeeded and resulted in a valid date, break
                    if ($userDateObj && $userDateObj->year >= 1900 && $userDateObj->year <= 2100) {
                        break;
                    }
                    $userDateObj = null;
                } catch (\Exception $e) {
                    continue;
                }
            }

            // If no format matched, try Carbon's automatic parsing as last resort
            if (!$userDateObj) {
                try {
                    $userDateObj = \Carbon\Carbon::parse($userDate);
                } catch (\Exception $e) {
                    return false;
                }
            }

            // Compare only the date parts (ignore time)
            return $dbDateObj->isSameDay($userDateObj);
            
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Select random questions from the pool
     *
     * @param array $questions
     * @param int $count
     * @return array
     */
    private function selectRandomQuestions(array $questions, int $count): array
    {
        $shuffled = collect($questions)->shuffle()->toArray();
        return array_slice($shuffled, 0, min($count, count($shuffled)));
    }
}