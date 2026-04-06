<?php

namespace App\Filament\Resources\DamageReports\Pages;

use App\Filament\Actions\AddPostalCodeAction;
use App\Filament\Actions\ChangeStatusToNeedCompletionAction;
use App\Filament\Actions\MoveDamageReportToNextStageAction;
use App\Filament\Actions\RecommendPreapprovalAction;
use App\Filament\Actions\RecommendRejectionAction;
use App\Filament\Actions\RecommendFeildTaskActivationAction;
use App\Filament\Actions\RejectDamageReportAction;
use App\Filament\Resources\DamageReports\DamageReportResource;
use App\Filament\Resources\DamageReports\Pages\Concerns\ViewDamageReportSections;
use App\Models\DamageReport;
use App\Models\DamageReportReview;
use Filament\Actions\ActionGroup;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Components\Group;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\On;

class ViewDamageReport extends EditRecord
{
    use ViewDamageReportSections;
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
                $this->mainContentTabs(),
                $this->mapSection(),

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

    protected function createDynamicVerificationOk(string $key, string $label, $value, bool $isVisible = true)
    {
        if (authPanelUser()->hasRole('field_team_member')) {
            if (!authPanelUser()->fieldTasks()->where('damage_report_id', $this->record->id)->exists()) {
                $isVisible = false;
            }
        } else {
            $isVisible = $isVisible ? checkPermission('Review:DamageReport') : false;
        }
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
                            ->visible($isVisible)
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
                            ->visible($isVisible)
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
            $reviewerName = e($review->reviewer->name ?? __('app.unknown_user'));
            if ($review->is_checked) {
                return "
                    <div style='display: flex; align-items: center; gap: 8px; padding: 6px 12px; margin: 4px 0; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px;'>
                        <span style='display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; background: #16a34a; color: #fff; border-radius: 50%; font-size: 12px; font-weight: 700;'>✓</span>
                        <span style='font-size: 13px; color: #15803d; font-weight: 500;'>" . __('app.approved_by') . " <strong>{$reviewerName}</strong></span>
                    </div>";
            } else {
                if (!empty($review->note)) {
                    $note = e($review->note);
                    return "
                        <div style='padding: 6px 12px; margin: 4px 0; background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px;'>
                            <div style='display: flex; align-items: center; gap: 8px; margin-bottom: 4px;'>
                                <span style='display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; background: #d97706; color: #fff; border-radius: 50%; font-size: 12px; font-weight: 700;'>!</span>
                                <span style='font-size: 13px; color: #92400e; font-weight: 500;'>" . __('app.cannot_verify_by') . " <strong>{$reviewerName}</strong></span>
                            </div>
                            <div style='font-size: 13px; color: #78350f; padding-left: 30px; font-style: italic;'>\" {$note} \"</div>
                        </div>";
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

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->record]);
    }

    #[On('forceUpdatePostalCode')]
    public function forceUpdatePostalCode(int $recordId, string $postalCode): void
    {
        $record = DamageReport::find($recordId);

        if ($record) {
            $record->update(['postal_code' => $postalCode]);

            Notification::make()
                ->title(__('app.postal_code_added_anyway'))
                ->success()
                ->send();

            // Optional: Refresh the table/page data
            $this->dispatch('refresh');
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            MoveDamageReportToNextStageAction::make(),
            ActionGroup::make([
                AddPostalCodeAction::make(),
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
