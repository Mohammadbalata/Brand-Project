<?php

namespace App\Filament\Resources\DamageReports\Pages;

use App\Filament\Actions\ChangeStatusToNeedCompletionAction;
use App\Filament\Actions\MoveDamageReportToNextStageAction;
use App\Filament\Actions\RecommendPreapprovalAction;
use App\Filament\Actions\RecommendRejectionAction;
use App\Filament\Actions\RecommendFeildTaskActivationAction;
use App\Filament\Actions\RejectDamageReportAction;
use App\Filament\Resources\DamageReports\DamageReportResource;
use App\Models\DamageReportReview;
use Filament\Actions\ActionGroup;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Radio;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\View;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;

class ViewDamageReport extends EditRecord
{
    protected static string $resource = DamageReportResource::class;

    protected function authorizeAccess(): void {}

    public function getTitle(): string|Htmlable
    {
        return __('app.review_damage_report');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->columns(1)
            ->disabled(!checkPermission('Review:DamageReport'))
            ->components([
                View::make('status_stepper')
                    ->view('components.status-stepper')
                    ->viewData([
                        'currentStatus' => $this->record->report_process_stage,
                    ]),
                Section::make(__('app.report_details'))
                    ->schema([
                        $this->createVerificationRow('report_code', 'report_code', false),
                        $this->createVerificationRow('status', 'status', false),
                        $this->createVerificationRow('citizen.full_name', 'full_name'),
                        $this->createVerificationRow('citizen.national_id', 'national_id'),
                        $this->createVerificationRow('citizen.phone_number', 'phone_number'),
                        $this->createVerificationRow('citizen.family_members_number', 'family_members_number'),
                        $this->createVerificationRow('neighborhood.name', 'neighborhood'),
                        // $this->createVerificationRow('latitude', 'latitude'),
                        // $this->createVerificationRow('longitude', 'longitude'),
                        $this->createVerificationRow('address', 'address'),
                        $this->createVerificationRow('landmark', 'landmark'),
                        $this->createVerificationRow('initial_damage_level', 'initial_damage_level'),
                        $this->createVerificationRow('description', 'description'),
                    ]),
                View::make('map')
                    ->view('components.map-view')
                    ->viewData([
                        'latitude' => $this->record->latitude,
                        'longitude' => $this->record->longitude,
                        'zoom' => 15,
                    ]),

                Section::make(__('app.damage_details'))
                    ->schema(function (Model $record) {
                        $components = [];
                        $details = $record->damage_details ?? [];

                        // Handle empty details
                        if (empty($details)) {
                            return [TextEntry::make('no_details')->state(__('app.no_details'))];
                        }

                        foreach ($details as $key => $value) {
                            $label = __('app.' . $key);

                            if (is_string($value) || is_numeric($value)) {
                                $components[] = $this->createDynamicVerificationOk($key, $label, $value);
                            } elseif (is_array($value)) {
                                foreach ($value as $subKey => $subValue) {
                                    $subLabel = __('app.' . $subKey);
                                    // Combine keys for unique field name
                                    $combinedKey = $key . '_' . $subKey; // Sanitize logic moved here
                                    $components[] = $this->createDynamicVerificationOk($combinedKey, "$label - $subLabel", $subValue);
                                }
                            }
                        }
                        return $components;
                    }),

                Section::make(__('app.damage_attachments'))
                    ->schema(function (Model $record) {
                        $attachments = $record->damageAttachments ?? [];
                        return collect($attachments)->map(function ($attachment, $index) {
                            $isImage = $attachment['file_url'] && preg_match('/\.(jpg|jpeg|png|gif)$/i', $attachment['file_url']);
                            $category = $attachment['category'] ?? 'General';
                            $key = 'attachment_' . $attachment['id'];

                            return Group::make()
                                ->schema([
                                    Grid::make(12)
                                        ->schema([
                                            // Label
                                            TextEntry::make('lbl_' . $key)
                                                ->hiddenLabel()
                                                ->state(__('app.' . $category))
                                                ->extraAttributes(['class' => 'font-bold'])
                                                ->columnSpan(2),

                                            // content
                                            TextEntry::make('display_' . $key)
                                                ->hiddenLabel()
                                                ->state(
                                                    $isImage
                                                        ? new HtmlString("<img src='{$attachment['file_url']}' style='max-height: 100px; border-radius: 6px;' />")
                                                        : new HtmlString("<a href='{$attachment['file_url']}' target='_blank' class='text-primary-600 underline'>Download File</a>")
                                                )
                                                ->columnSpan(3),

                                            // Radio
                                            Radio::make("reviews.{$key}.is_checked")
                                                ->hiddenLabel()
                                                ->inline()
                                                ->boolean()
                                                ->options([
                                                    true => __('app.recommend_approve'),
                                                    false => __('app.pass'),
                                                ])
                                                ->disabled(fn($record) => $record->reviews->where('field_name', $key)->where('reviewed_by', \Illuminate\Support\Facades\Auth::id())->isNotEmpty())
                                                ->columnSpan(3),

                                            // Note
                                            TextInput::make("reviews.{$key}.note")
                                                ->hiddenLabel()
                                                ->placeholder(__('app.note'))
                                                ->disabled(fn($record) => $record->reviews->where('field_name', $key)->where('reviewed_by', \Illuminate\Support\Facades\Auth::id())->isNotEmpty())
                                                ->columnSpan(4),
                                        ])->extraAttributes(['class' => 'items-center']),

                                    // Other Reviews Summary
                                    TextEntry::make('summary_' . $key)
                                        ->hiddenLabel()
                                        ->state(fn() => new HtmlString($this->getOthersReviewsHtml($key)))
                                        ->visible(fn() => !empty($this->getOthersReviewsHtml($key))),
                                ])->extraAttributes(['class' => 'border-b pb-4 mb-4']);
                        })->toArray();
                    }),
            ]);
    }

    // Helper to create a row with Display + Verification controls
    protected function createVerificationRow(string $attribute, string $labelKey, bool $isVisible = true)
    {
        if (authPanelUser()->hasRole('field_team_member')) {
            if (!authPanelUser()->fieldTasks()->where('damage_report_id', $this->record->id)->exists()) {
                $isVisible = false;
            }
        } else {
            $isVisible = $isVisible ? checkPermission('Review:DamageReport') : false;
        }
        $fieldName = str_replace('.', '_', $attribute);

        return Group::make()
            ->schema([
                Grid::make(12)
                    ->schema([
                        // Label
                        TextEntry::make('label_' . $fieldName)
                            ->hiddenLabel()
                            ->state(__('app.' . $labelKey))
                            ->extraAttributes(['class' => 'font-bold'])
                            ->columnSpan(2),

                        // Value
                        TextEntry::make('value_' . $fieldName)
                            ->hiddenLabel()
                            ->state(fn($record) => is_array($val = data_get($record, $attribute)) ? json_encode($val, JSON_UNESCAPED_UNICODE) : $val)
                            ->columnSpan(3),

                        // Radio
                        Radio::make("reviews.{$fieldName}.is_checked")
                            ->visible($isVisible)
                            ->hiddenLabel()
                            ->inline()
                            ->boolean()
                            ->options([
                                true => __('app.recommend_approve'),
                                false => __('app.pass'),
                            ])
                            ->disabled(fn($record) => $record->reviews->where('field_name', $fieldName)->where('reviewed_by', \Illuminate\Support\Facades\Auth::id())->isNotEmpty())
                            ->columnSpan(3),

                        // Note
                        TextInput::make("reviews.{$fieldName}.note")
                            ->visible($isVisible)
                            ->hiddenLabel()
                            ->placeholder(__('app.note'))
                            ->disabled(fn($record) => $record->reviews->where('field_name', $fieldName)->where('reviewed_by', \Illuminate\Support\Facades\Auth::id())->isNotEmpty())
                            ->columnSpan(4),
                    ])->extraAttributes(['class' => 'items-center']),

                // Other Reviews Summary
                TextEntry::make('summary_' . $fieldName)
                    ->hiddenLabel()
                    ->state(fn() => new HtmlString($this->getOthersReviewsHtml($fieldName)))
                    ->visible(fn() => !empty($this->getOthersReviewsHtml($fieldName))),
            ])
            ->extraAttributes(['class' => 'border-b pb-2 mb-2']);
    }

    protected function createDynamicVerificationOk(string $key, string $label, $value)
    {
        $safeKey = str_replace('.', '_', $key);

        return Group::make()
            ->schema([
                Grid::make(12)
                    ->schema([
                        // Label
                        TextEntry::make('dyn_label_' . $safeKey)
                            ->hiddenLabel()
                            ->state($label)
                            ->extraAttributes(['class' => 'font-bold'])
                            ->columnSpan(2),

                        // Value
                        TextEntry::make('dyn_val_' . $safeKey)
                            ->hiddenLabel()
                            ->state(is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value)
                            ->columnSpan(3),

                        // Radio
                        Radio::make("reviews.{$safeKey}.is_checked")
                            ->hiddenLabel()
                            ->inline()
                            ->boolean()
                            ->options([
                                true => __('app.recommend_approve'),
                                false => __('app.pass'),
                            ])
                            ->disabled(fn($record) => $record->reviews->where('field_name', $safeKey)->where('reviewed_by', \Illuminate\Support\Facades\Auth::id())->isNotEmpty())
                            ->columnSpan(3),

                        // Note
                        TextInput::make("reviews.{$safeKey}.note")
                            ->hiddenLabel()
                            ->placeholder(__('app.note'))
                            ->disabled(fn($record) => $record->reviews->where('field_name', $safeKey)->where('reviewed_by', \Illuminate\Support\Facades\Auth::id())->isNotEmpty())
                            ->columnSpan(4),
                    ])->extraAttributes(['class' => 'items-center']),

                // Other Reviews Summary
                TextEntry::make('dyn_summary_' . $safeKey)
                    ->hiddenLabel()
                    ->state(fn() => new HtmlString($this->getOthersReviewsHtml($safeKey)))
                    ->visible(fn() => !empty($this->getOthersReviewsHtml($safeKey))),
            ])
            ->extraAttributes(['class' => 'border-b pb-2 mb-2']);
    }

    protected function getOthersReviewsHtml(string $fieldName): string
    {
        if (!$this->record || !$this->record->exists) return '';

        $reviews = $this->record->reviews()
            ->where('field_name', $fieldName)
            ->where('reviewed_by', '!=', Auth::id())
            ->with('reviewer')
            ->get();

        if ($reviews->isEmpty()) return '';

        return $reviews->map(function ($review) {
            $reviewerName = $review->reviewer->name ?? 'Unknown User';

            if ($review->is_checked) {
                // Approved
                return "<div class='text-sm text-green-600 font-medium'>✓ Approved by {$reviewerName}</div>";
            } else {
                // Passed - only show if there is a note
                if (!empty($review->note)) {
                    return "<div class='text-sm text-amber-600'>Cannot Verify by {$reviewerName}: \"{$review->note}\"</div>";
                }
                return "";
            }
        })->filter()->implode('');
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load existing reviews for the current user
        if ($this->record && $this->record->exists) {
            $reviews = $this->record->reviews()
                ->where('reviewed_by', Auth::id())
                ->get();

            foreach ($reviews as $review) {
                // Ensure key is safe
                $safeKey = str_replace('.', '_', $review->field_name);
                $data['reviews'][$safeKey]['is_checked'] = (bool) $review->is_checked;
                $data['reviews'][$safeKey]['note'] = $review->note;
            }
        }

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $reviewsData = $data['reviews'] ?? [];

        // Save reviews
        foreach ($reviewsData as $fieldName => $reviewData) {
            // Skip if no decision made
            if (!isset($reviewData['is_checked'])) {
                continue;
            }

            DamageReportReview::updateOrCreate(
                [
                    'damage_report_id' => $record->id,
                    'field_name' => $fieldName,
                    'reviewed_by' => Auth::id(),
                ],
                [
                    'is_checked' => $reviewData['is_checked'],
                    'note' => $reviewData['note'] ?? null,
                    'reviewed_at' => now(),
                ]
            );
        }

        return $record;
    }

    protected function getHeaderActions(): array
    {
        return [
            MoveDamageReportToNextStageAction::make(),
            ActionGroup::make([
                \App\Filament\Actions\ApproveDamageReportAction::make(),
                \App\Filament\Actions\EscalateDamageReportAction::make(),
                RecommendRejectionAction::make(),
                RecommendPreapprovalAction::make(),
                RecommendFeildTaskActivationAction::make(),
                RejectDamageReportAction::make(),
                ChangeStatusToNeedCompletionAction::make(),
                \App\Filament\Actions\ActivateFieldTaskAction::make(),
                \App\Filament\Actions\SetInitialDamageLevelAction::make(),
            ]),

        ];
    }
}

/*

   
*/
