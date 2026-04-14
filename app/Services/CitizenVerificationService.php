<?php

namespace App\Services;

use App\Models\Citizen;
use App\Models\CivilRegistry;
use App\Enums\CitizenVerificationStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class CitizenVerificationService
{
    /**
     * How long to cache civil registry records (read-only data, rarely changes).
     */
    private const CACHE_TTL_HOURS = 24;

    /**
     * Verify national ID and generate security questions.
     *
     * @param string $nationalId
     * @return JsonResponse
     */
    public function verifyNationalId(string $nationalId): JsonResponse
    {
        $idNum = (int) $nationalId;
        if ($idNum <= 0 || !is_numeric($nationalId)) {
            throw new UnauthorizedHttpException('', 'الرقم الوطني غير صالح');
        }


        // Fetch person from civil registry with eager-loaded relations.
        // Uses a cache layer since civil registry data is rarely changed.
        $person = $this->getCivilRegistryPerson($nationalId);

        if (!$person) {
            return jsonResponse(false, 404, 'الرقم الوطني غير موجود في السجل المدني');
        }

        // Upsert citizen record (atomic, race-condition safe via firstOrCreate)
        [$citizen, $message] = $this->upsertCitizenToNationalVerified($person);

        // $citizen could be a JsonResponse if blocked (already fully verified)
        if ($citizen instanceof JsonResponse) {
            return $citizen;
        }

        // Build verification questions from the loaded person (no extra queries)
        $allQuestions = $this->buildVerificationQuestions($person);
        if (count($allQuestions) === 0) {
            return jsonResponse(false, 400, 'بيانات غير كافية لتوليد أسئلة التحقق');
        }

        // Select 2 random questions
        $selectedQuestions = $this->selectRandomQuestions($allQuestions, 2);

        return jsonResponse(
            true,
            200,
            $message,
            [
                'verification_status' => $citizen->verification_status,
                'questions' => $selectedQuestions,
            ]
        );
    }

    /**
     * Verify security questions answers.
     *
     * @param string $nationalId
     * @param array $answers
     * @return JsonResponse
     */
    public function verifySecurityQuestions(string $nationalId, array $answers): JsonResponse
    {
        $citizen = Citizen::where('national_id', $nationalId)->first();

        if (!$citizen) {
            return jsonResponse(false, 404, 'المواطن غير موجود');
        }

        if ($citizen->verification_status === CitizenVerificationStatus::QUESTIONS_VERIFIED && $citizen->password) {
            return jsonResponse(false, 403, 'تم التحقق من الرقم الوطني مسبقاً توجه لصفحة الدخول');
        }

        // Validate answers
        $isValid = $this->validateAnswers($nationalId, $answers);

        if (!$isValid) {
            return jsonResponse(false, 400, 'فشل التحقق من الهوية - إجابات غير صحيحة');
        }

        // Update verification status
        $citizen->update([
            'verification_status' => CitizenVerificationStatus::NATIONAL_ID_VERIFIED,
        ]);



        return jsonResponse(true, 200, 'تم التحقق من الأسئلة الأمنية بنجاح. يمكنك الآن إكمال التسجيل.', [
            'citizen' => $this->seperateFullName($citizen->full_name),
        ]);
    }

    // ============================================
    // PRIVATE HELPER METHODS
    // ============================================

    /**
     * Fetch a civil registry record by national ID with all relations eager-loaded.
     * Results are cached to avoid repeated DB hits for the same person.
     *
     * @param string $nationalId
     * @return CivilRegistry|null
     */
    private function getCivilRegistryPerson(string $nationalId): ?CivilRegistry
    {
        $cacheKey = "civil_registry.nid.{$nationalId}";

        return Cache::remember($cacheKey, now()->addHours(self::CACHE_TTL_HOURS), function () use ($nationalId) {
            return CivilRegistry::forVerification()
                ->where('national_id', $nationalId)
                ->with([
                    // Eager load all relations we might need — avoids N+1 queries
                    'father:id,national_id,first_name,birth_date,gender,relationship',
                    'mother:id,national_id,first_name,birth_date,gender,relationship',
                    'children:id,national_id,first_name,birth_date,gender,relationship,father_national_id',
                    'childrenAsMother:id,national_id,first_name,birth_date,gender,relationship,mother_national_id',
                ])
                ->first();
        });
    }

    /**
     * Upsert citizen to NATIONAL_ID_VERIFIED status.
     * Uses firstOrCreate for atomic, race-condition-safe operation.
     *
     * @param string $nationalId
     * @return array [Citizen|JsonResponse, string]
     */
    private function upsertCitizenToNationalVerified($person): array
    {
        // Check if citizen already exists and is fully verified first
        $existing = Citizen::where('national_id', $person->national_id)->first();

        if ($existing) {
            if ($existing->verification_status === CitizenVerificationStatus::QUESTIONS_VERIFIED && $existing->password) {
                return [
                    jsonResponse(false, 403, 'تم التحقق من الرقم الوطني مسبقاً توجه لصفحة الدخول'),
                    '',
                ];
            }

            return [$existing, 'تم التحقق من الرقم الوطني للمواطن الموجود'];
        }
        Log::info($person);
        // firstOrCreate is atomic — handles race conditions without try/catch
        [$citizen, $created] = [
            Citizen::firstOrCreate(
                ['national_id' => $person->national_id],
                [
                    'full_name' => "{$person->first_name} {$person->father_name} {$person->grandfather_name} {$person->last_name}",
                    'verification_status' => CitizenVerificationStatus::NATIONAL_ID_VERIFIED
                ]
            ),
            true,
        ];

        return [
            $citizen,
            $created
                ? 'تم إنشاء المواطن والتحقق من الرقم الوطني'
                : 'تم التحقق من الرقم الوطني للمواطن الموجود',
        ];
    }

    /**
     * Build verification questions from civil registry data.
     * Uses eager-loaded relationships — zero extra DB queries.
     *
     * @param CivilRegistry $person
     * @return array
     */
    private function buildVerificationQuestions(CivilRegistry $person): array
    {
        $questions = [];

        // Combine children from both father/mother relationships
        $allChildren = $person->children->merge($person->childrenAsMother);

        $hasChildren = $allChildren->isNotEmpty();

        if ($hasChildren) {
            // This person is a parent — ask about their children and spouse
            $this->addChildrenQuestions($questions, $person, $allChildren);
            $this->addSpouseQuestions($questions, $person);
        } else {
            // This person has no children — ask about their parents and siblings
            $this->addParentQuestions($questions, $person);
            // $this->addSiblingsQuestions($questions, $person);
        }

        // Always add personal birth date question
        if ($person->birth_date) {
            $questions[] = [
                'key'         => "personal_{$person->id}_bd",
                'question'    => 'ما هو تاريخ ميلادك؟ (يوم/شهر/سنة)',
                'en_question' => 'What is your birth date? (DD/MM/YYYY)',
            ];
        }

        return $questions;
    }

    /**
     * Add questions about the person's children.
     * Receives the already-loaded children collection — no extra queries.
     *
     * @param array &$questions
     * @param CivilRegistry $person
     * @param \Illuminate\Support\Collection $allChildren
     * @return void
     */
    private function addChildrenQuestions(array &$questions, CivilRegistry $person, $allChildren): void
    {
        if ($allChildren->isEmpty()) {
            return;
        }

        $sons      = $allChildren->where('gender', 'ذكر')->values();
        $daughters = $allChildren->where('gender', 'أنثى')->values();

        // Son questions
        foreach ($sons as $index => $son) {
            if ($son->first_name) {
                $questions[] = [
                    'key'         => "son_{$index}_{$son->id}_nid",
                    'question'    => "ما هو الرقم الوطني لابنك {$son->first_name}؟",
                    'en_question' => "What is the national ID of your son ({$son->first_name})?",
                ];

                if ($son->birth_date) {
                    $questions[] = [
                        'key'         => "son_{$index}_{$son->id}_bd",
                        'question'    => "ما هو تاريخ ميلاد ابنك {$son->first_name}؟ (يوم/شهر/سنة)",
                        'en_question' => "What is the birth date of your son ({$son->first_name})? (DD/MM/YYYY)",
                    ];
                }
            }
        }

        // Daughter questions
        foreach ($daughters as $index => $daughter) {
            if ($daughter->first_name) {
                $questions[] = [
                    'key'         => "daughter_{$index}_{$daughter->id}_nid",
                    'question'    => "ما هو الرقم الوطني لابنتك {$daughter->first_name}؟",
                    'en_question' => "What is the national ID of your daughter ({$daughter->first_name})?",
                ];

                if ($daughter->birth_date) {
                    $questions[] = [
                        'key'         => "daughter_{$index}_{$daughter->id}_bd",
                        'question'    => "ما هو تاريخ ميلاد ابنتك {$daughter->first_name}؟ (يوم/شهر/سنة)",
                        'en_question' => "What is the birth date of your daughter ({$daughter->first_name})? (DD/MM/YYYY)",
                    ];
                }
            }
        }
    }

    /**
     * Add questions about the person's spouse.
     * Spouse lookup is lightweight (1 query, uses indexed head_of_family_id).
     *
     * @param array &$questions
     * @param CivilRegistry $person
     * @return void
     */
    private function addSpouseQuestions(array &$questions, CivilRegistry $person): void
    {
        $headOfFamilyId = $person->head_of_family_id ?? $person->national_id;

        $spouse = CivilRegistry::forVerification()
            ->where('head_of_family_id', $headOfFamilyId)
            ->where('relationship', 'زوج')
            ->where('national_id', '!=', $person->national_id)
            ->first();

        if (!$spouse) {
            return;
        }

        $questions[] = [
            'key'         => "spouse_{$spouse->id}_nid",
            'question'    => 'ما هو الرقم الوطني لزوجك/زوجتك؟',
            'en_question' => "What is the national ID of your spouse ({$spouse->first_name})?",
        ];

        if ($spouse->birth_date) {
            $questions[] = [
                'key'         => "spouse_{$spouse->id}_bd",
                'question'    => 'ما هو تاريخ ميلاد زوجك/زوجتك؟ (يوم/شهر/سنة)',
                'en_question' => "What is the birth date of your spouse ({$spouse->first_name})? (DD/MM/YYYY)",
            ];
        }
    }

    /**
     * Add questions about the person's parents.
     * Uses eager-loaded father/mother relations — zero extra DB queries.
     *
     * @param array &$questions
     * @param CivilRegistry $person
     * @return void
     */
    private function addParentQuestions(array &$questions, CivilRegistry $person): void
    {
        // Father — already eager loaded
        $father = $person->father;
        if ($father) {
            $questions[] = [
                'key'         => "father_{$father->id}_nid",
                'question'    => 'ما هو الرقم الوطني لوالدك؟',
                'en_question' => "What is the national ID of your father ({$father->first_name})?",
            ];

            if ($father->birth_date) {
                $questions[] = [
                    'key'         => "father_{$father->id}_bd",
                    'question'    => 'ما هو تاريخ ميلاد والدك؟ (يوم/شهر/سنة)',
                    'en_question' => "What is the birth date of your father ({$father->first_name})? (DD/MM/YYYY)",
                ];
            }
        }

        // Mother — already eager loaded
        $mother = $person->mother;
        if ($mother) {
            $questions[] = [
                'key'         => "mother_{$mother->id}_nid",
                'question'    => 'ما هو الرقم الوطني لوالدتك؟',
                'en_question' => "What is the national ID of your mother ({$mother->first_name})?",
            ];

            if ($mother->birth_date) {
                $questions[] = [
                    'key'         => "mother_{$mother->id}_bd",
                    'question'    => 'ما هو تاريخ ميلاد والدتك؟ (يوم/شهر/سنة)',
                    'en_question' => "What is the birth date of your mother ({$mother->first_name})? (DD/MM/YYYY)",
                ];
            }
        }
    }

    /**
     * Add questions about the person's siblings.
     * Uses indexed head_of_family_id + relationship composite index.
     *
     * @param array &$questions
     * @param CivilRegistry $person
     * @return void
     */
    private function addSiblingsQuestions(array &$questions, CivilRegistry $person): void
    {
        $headOfFamilyId = $person->head_of_family_id;

        if (!$headOfFamilyId) {
            return;
        }

        $siblings = CivilRegistry::forVerification()
            ->where('head_of_family_id', $headOfFamilyId)
            ->where('relationship', 'ابن')
            ->where('national_id', '!=', $person->national_id)
            ->limit(2)
            ->get();

        if ($siblings->isEmpty()) {
            return;
        }

        foreach ($siblings as $index => $sibling) {
            if ($sibling->first_name) {
                $siblingType   = $sibling->gender === 'ذكر' ? 'brother' : 'sister';
                $siblingArabic = $sibling->gender === 'ذكر' ? 'أخيك' : 'أختك';

                $questions[] = [
                    'key'         => "sibling_{$index}_{$sibling->id}_nid",
                    'question'    => "ما هو الرقم الوطني ل{$siblingArabic} {$sibling->first_name}؟",
                    'en_question' => "What is the national ID of your {$siblingType} ({$sibling->first_name})?",
                ];

                if ($sibling->birth_date) {
                    $questions[] = [
                        'key'         => "sibling_{$index}_{$sibling->id}_bd",
                        'question'    => "ما هو تاريخ ميلاد {$siblingArabic} {$sibling->first_name}؟ (يوم/شهر/سنة)",
                        'en_question' => "What is the birth date of your {$siblingType} ({$sibling->first_name})? (DD/MM/YYYY)",
                    ];
                }
            }
        }
    }

    /**
     * Validate user answers against civil registry data.
     * Fetches all referenced persons in a single whereIn query.
     *
     * @param string $nationalId
     * @param array $answers
     * @return bool
     */
    private function validateAnswers(string $nationalId, array $answers): bool
    {
        $personIds       = [];
        $questionMetadata = [];

        foreach (array_keys($answers) as $key) {
            $personId = null;
            $field    = null;

            if (str_starts_with($key, 'son_') || str_starts_with($key, 'daughter_') || str_starts_with($key, 'sibling_')) {
                $parts    = explode('_', $key);
                $personId = (int) $parts[2];
                $field    = $parts[3];
            } elseif (str_starts_with($key, 'spouse_')) {
                $parts    = explode('_', $key);
                $personId = (int) $parts[1];
                $field    = $parts[2];
            } elseif (str_starts_with($key, 'personal_')) {
                $parts    = explode('_', $key);
                $personId = (int) $parts[1];
                $field    = $parts[2];
            } elseif (str_starts_with($key, 'father_')) {
                $parts    = explode('_', $key);
                $personId = (int) $parts[1];
                $field    = $parts[2];
            } elseif (str_starts_with($key, 'mother_')) {
                $parts    = explode('_', $key);
                $personId = (int) $parts[1];
                $field    = $parts[2];
            } else {
                return false;
            }

            if (!$personId || $personId <= 0) {
                return false;
            }

            $personIds[]       = $personId;
            $questionMetadata[] = [
                'key'       => $key,
                'person_id' => $personId,
                'field'     => $field,
            ];
        }

        // Single batch query for all referenced persons
        $persons = CivilRegistry::forVerification()->whereIn('id', $personIds)->get();

        // Map by ID for O(1) lookups
        $personMap = $persons->keyBy('id');

        foreach ($questionMetadata as $meta) {
            $userAnswer = trim($answers[$meta['key']] ?? '');

            if (empty($userAnswer)) {
                return false;
            }

            /** @var CivilRegistry|null $person */
            $person = $personMap->get($meta['person_id']);

            if (!$person) {
                return false;
            }

            if ($meta['field'] === 'nid') {
                if ((string) $person->national_id !== $userAnswer) {
                    return false;
                }
            } elseif ($meta['field'] === 'bd') {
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
     * Compare two dates regardless of format.
     * Handles various date formats and normalizes them for comparison.
     *
     * @param \Carbon\Carbon|string|null $dbDate Date from database
     * @param string|null $userDate Date from user input
     * @return bool
     */
    private function compareDates($dbDate, ?string $userDate): bool
    {
        if (empty($dbDate) || empty($userDate)) {
            return false;
        }

        try {
            $dbDateObj = \Carbon\Carbon::parse($dbDate);

            $userDateObj = null;

            $formats = [
                'd/m/Y',  // 14/06/1999
                'd-m-Y',  // 14-06-1999
                'd.m.Y',  // 14.06.1999
                'Y-m-d',  // 1999-06-14
                'Y/m/d',  // 1999/06/14
                'm/d/Y',  // 06/14/1999 (US format)
                'd/m/y',  // 14/06/99
                'd-m-y',  // 14-06-99
            ];

            foreach ($formats as $format) {
                try {
                    $parsed = \Carbon\Carbon::createFromFormat($format, trim($userDate));
                    if ($parsed && $parsed->year >= 1900 && $parsed->year <= 2100) {
                        $userDateObj = $parsed;
                        break;
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }

            // Fallback to Carbon's automatic parsing
            if (!$userDateObj) {
                try {
                    $userDateObj = \Carbon\Carbon::parse($userDate);
                } catch (\Exception $e) {
                    return false;
                }
            }

            return $dbDateObj->isSameDay($userDateObj);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Select random questions from the pool.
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


    private function seperateFullName(?string $fullName): array
    {
        if (!$fullName) {
            return [];
        }
        $names = explode(' ', $fullName);
        return [
            'first_name' => $names[0] ?? '',
            'father_name' => $names[1] ?? '',
            'grandfather_name' => $names[2] ?? '',
            'last_name' => $names[3] ?? '',
        ];
    }
}
