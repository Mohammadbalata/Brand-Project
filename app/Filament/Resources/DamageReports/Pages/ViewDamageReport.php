<?php

namespace App\Filament\Resources\DamageReports\Pages;

use App\Filament\Actions\AddPostalCodeAction;
use App\Filament\Actions\ApproveDamageReportAction;
use App\Filament\Actions\EscalateDamageReportAction;
use App\Filament\Actions\ActivateFieldTaskAction;
use App\Filament\Actions\SetInitialDamageLevelAction;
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

    /**
     * Memoization cache for review HTML to avoid repeated DB queries per render cycle.
     * @var array<string, string>
     */
    protected array $reviewsHtmlCache = [];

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

    // ─────────────────────────────────────────────
    // Verification Row Builders
    // ─────────────────────────────────────────────

    /**
     * Determines if the current user can review this report.
     */
    protected function canCurrentUserReview(): bool
    {
        if (authPanelUser()->hasRole('field_team_member')) {
            return authPanelUser()->fieldTasks()
                ->where('damage_report_id', $this->record->id)
                ->exists();
        }
        return checkPermission('Review:DamageReport');
    }

    /**
     * Returns the current user's existing review for a given field, or null.
     */
    protected function getCurrentUserReviewForField(string $fieldName): ?DamageReportReview
    {
        return $this->record->reviews
            ->where('field_name', $fieldName)
            ->where('reviewed_by', Auth::id())
            ->first();
    }

    /**
     * Builds an inline status-chip HTML showing the current user's review state.
     */
    protected function buildMyReviewStatusBadge(?DamageReportReview $review): HtmlString
    {
        if (!$review) {
            return new HtmlString(
                "<span style='display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:9999px;"
                    . "background:#f1f5f9;border:1px solid #cbd5e1;font-size:11px;color:#64748b;font-weight:500;'>"
                    . "<span style='width:7px;height:7px;border-radius:50%;background:#94a3b8;display:inline-block;'></span>"
                    . __('app.pending_review')
                    . "</span>"
            );
        }

        if ($review->is_checked) {
            return new HtmlString(
                "<span style='display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:9999px;"
                    . "background:#f0fdf4;border:1px solid #bbf7d0;font-size:11px;color:#15803d;font-weight:600;'>"
                    . "<span style='width:7px;height:7px;border-radius:50%;background:#22c55e;display:inline-block;'></span>"
                    . __('app.recommend_approve')
                    . "</span>"
            );
        }

        return new HtmlString(
            "<span style='display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:9999px;"
                . "background:#fffbeb;border:1px solid #fde68a;font-size:11px;color:#92400e;font-weight:600;'>"
                . "<span style='width:7px;height:7px;border-radius:50%;background:#f59e0b;display:inline-block;'></span>"
                . __('app.pass')
                . "</span>"
        );
    }

    /**
     * Helper to create a row with Display + Verification controls.
     */
    protected function createVerificationRow(string $attribute, string $labelKey, bool $isVisible = true)
    {
        $isVisible = $this->resolveVisibility($isVisible);
        $fieldName = str_replace('.', '_', $attribute);

        return Group::make()
            ->schema([
                // Row: label | value | my-badge | [radio] | [note]
                Grid::make(12)
                    ->schema([
                        // Field Label
                        TextEntry::make('label_' . $fieldName)
                            ->hiddenLabel()
                            ->state(__('app.' . $labelKey))
                            ->extraAttributes(['class' => 'text-[13px] font-semibold text-gray-600 dark:text-gray-400'])
                            ->columnSpan(2),

                        // Field Value
                        TextEntry::make('value_' . $fieldName)
                            ->hiddenLabel()
                            ->state(fn($record) => is_array($val = data_get($record, $attribute)) ? json_encode($val, JSON_UNESCAPED_UNICODE) : $val)
                            ->extraAttributes(['class' => 'text-[13px] text-gray-900 dark:text-gray-100'])
                            ->columnSpan(3),

                        // My current review badge
                        TextEntry::make('my_review_badge_' . $fieldName)
                            ->hiddenLabel()
                            ->state(fn() => $this->buildMyReviewStatusBadge($this->getCurrentUserReviewForField($fieldName)))
                            ->visible($isVisible)
                            ->columnSpan(2),

                        // Radio decision
                        Radio::make("reviews.{$fieldName}.is_checked")
                            ->visible($isVisible)
                            ->hiddenLabel()
                            ->inline()
                            ->boolean()
                            ->options([
                                true  => __('app.recommend_approve'),
                                false => __('app.pass'),
                            ])
                            ->disabled(fn($record) => $record->reviews->where('field_name', $fieldName)->where('reviewed_by', Auth::id())->isNotEmpty())
                            ->columnSpan(3),

                        // Note
                        TextInput::make("reviews.{$fieldName}.note")
                            ->visible($isVisible)
                            ->hiddenLabel()
                            ->placeholder(__('app.note'))
                            ->disabled(fn($record) => $record->reviews->where('field_name', $fieldName)->where('reviewed_by', Auth::id())->isNotEmpty())
                            ->columnSpan(2),
                    ])->extraAttributes(['class' => 'items-center']),

                // Other reviewers' feedback — only rendered if there is something to show
                TextEntry::make('summary_' . $fieldName)
                    ->hiddenLabel()
                    ->state(fn() => new HtmlString($this->getOthersReviewsHtml($fieldName)))
                    ->visible(fn() => !empty($this->getOthersReviewsHtml($fieldName))),
            ])
            ->extraAttributes([
                'class' => 'border-b border-gray-100 dark:border-gray-800 pb-3 mb-3 last:border-0',
            ]);
    }

    /**
     * Like createVerificationRow but for dynamic (JSON) keys.
     */
    protected function createDynamicVerificationOk(string $key, string $label, $value, bool $isVisible = true)
    {
        $isVisible = $this->resolveVisibility($isVisible);
        $safeKey = str_replace('.', '_', $key);

        return Group::make()
            ->schema([
                Grid::make(12)
                    ->schema([
                        // Label
                        TextEntry::make('dyn_label_' . $safeKey)
                            ->hiddenLabel()
                            ->state($label)
                            ->extraAttributes(['class' => 'text-[13px] font-semibold text-gray-600 dark:text-gray-400'])
                            ->columnSpan(2),

                        // Value
                        TextEntry::make('dyn_val_' . $safeKey)
                            ->hiddenLabel()
                            ->state(is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value)
                            ->extraAttributes(['class' => 'text-[13px] text-gray-900 dark:text-gray-100'])
                            ->columnSpan(3),

                        // My current review badge
                        TextEntry::make('my_review_dyn_badge_' . $safeKey)
                            ->hiddenLabel()
                            ->state(fn() => $this->buildMyReviewStatusBadge($this->getCurrentUserReviewForField($safeKey)))
                            ->visible($isVisible)
                            ->columnSpan(2),

                        // Radio
                        Radio::make("reviews.{$safeKey}.is_checked")
                            ->visible($isVisible)
                            ->hiddenLabel()
                            ->inline()
                            ->boolean()
                            ->options([
                                true  => __('app.recommend_approve'),
                                false => __('app.pass'),
                            ])
                            ->disabled(fn($record) => $record->reviews->where('field_name', $safeKey)->where('reviewed_by', Auth::id())->isNotEmpty())
                            ->columnSpan(3),

                        // Note
                        TextInput::make("reviews.{$safeKey}.note")
                            ->visible($isVisible)
                            ->hiddenLabel()
                            ->placeholder(__('app.note'))
                            ->disabled(fn($record) => $record->reviews->where('field_name', $safeKey)->where('reviewed_by', Auth::id())->isNotEmpty())
                            ->columnSpan(2),
                    ])->extraAttributes(['class' => 'items-center']),

                // Other Reviews Summary
                TextEntry::make('dyn_summary_' . $safeKey)
                    ->hiddenLabel()
                    ->state(fn() => new HtmlString($this->getOthersReviewsHtml($safeKey)))
                    ->visible(fn() => !empty($this->getOthersReviewsHtml($safeKey))),
            ])
            ->extraAttributes([
                'class' => 'border-b border-gray-100 dark:border-gray-800 pb-3 mb-3 last:border-0',
            ]);
    }

    /**
     * Centralised visibility resolver for both verification row builders.
     */
    protected function resolveVisibility(bool $isVisible): bool
    {
        if (authPanelUser()->hasRole('field_team_member')) {
            return authPanelUser()->fieldTasks()
                ->where('damage_report_id', $this->record->id)
                ->exists();
        }
        return $isVisible ? checkPermission('Review:DamageReport') : false;
    }

    // ─────────────────────────────────────────────
    // Other-Reviewers HTML (memoised)
    // ─────────────────────────────────────────────

    /**
     * Returns HTML summarising other reviewers' feedback for a given field.
     * Results are memoised per request/render cycle to avoid N+1 behaviour.
     */
    protected function getOthersReviewsHtml(string $fieldName): string
    {
        if (isset($this->reviewsHtmlCache[$fieldName])) {
            return $this->reviewsHtmlCache[$fieldName];
        }

        if (!$this->record || !$this->record->exists) {
            return $this->reviewsHtmlCache[$fieldName] = '';
        }

        $reviews = $this->record->reviews()
            ->where('field_name', $fieldName)
            ->where('reviewed_by', '!=', Auth::id())
            ->with('reviewer')
            ->get();

        if ($reviews->isEmpty()) {
            return $this->reviewsHtmlCache[$fieldName] = '';
        }

        $html = "<div style='margin-top:8px;'>";

        foreach ($reviews as $review) {
            $reviewerName   = e($review->reviewer->name ?? __('app.unknown_user'));
            $initials       = $this->getInitials($review->reviewer->name ?? '?');
            $reviewedAt     = $review->reviewed_at
                ? \Carbon\Carbon::parse($review->reviewed_at)->diffForHumans()
                : '';

            if ($review->is_checked) {
                $html .= "
                <div style='display:flex;align-items:flex-start;gap:10px;padding:10px 14px;margin:6px 0;
                            background:linear-gradient(135deg,#f0fdf4,#dcfce7);
                            border:1px solid #86efac;border-radius:10px;box-shadow:0 1px 3px rgba(0,0,0,.04);'>
                    <div style='flex-shrink:0;width:32px;height:32px;border-radius:50%;background:#16a34a;
                                color:#fff;display:flex;align-items:center;justify-content:center;
                                font-size:12px;font-weight:700;letter-spacing:.5px;'>
                        {$initials}
                    </div>
                    <div style='flex:1;min-width:0;'>
                        <div style='display:flex;align-items:center;gap:8px;flex-wrap:wrap;'>
                            <span style='font-size:13px;color:#15803d;font-weight:600;'>{$reviewerName}</span>
                            <span style='display:inline-flex;align-items:center;gap:4px;padding:1px 8px;
                                         border-radius:9999px;background:#bbf7d0;font-size:11px;color:#166534;font-weight:600;'>
                                ✓ " . __('app.approved') . "
                            </span>
                        </div>
                        " . ($reviewedAt ? "<div style='font-size:11px;color:#6b7280;margin-top:2px;'>{$reviewedAt}</div>" : "") . "
                    </div>
                </div>";
            } else {
                $note = !empty($review->note) ? e($review->note) : null;
                $html .= "
                <div style='display:flex;align-items:flex-start;gap:10px;padding:10px 14px;margin:6px 0;
                            background:linear-gradient(135deg,#fffbeb,#fef3c7);
                            border:1px solid #fcd34d;border-radius:10px;box-shadow:0 1px 3px rgba(0,0,0,.04);'>
                    <div style='flex-shrink:0;width:32px;height:32px;border-radius:50%;background:#d97706;
                                color:#fff;display:flex;align-items:center;justify-content:center;
                                font-size:12px;font-weight:700;letter-spacing:.5px;'>
                        {$initials}
                    </div>
                    <div style='flex:1;min-width:0;'>
                        <div style='display:flex;align-items:center;gap:8px;flex-wrap:wrap;'>
                            <span style='font-size:13px;color:#92400e;font-weight:600;'>{$reviewerName}</span>
                            <span style='display:inline-flex;align-items:center;gap:4px;padding:1px 8px;
                                         border-radius:9999px;background:#fde68a;font-size:11px;color:#78350f;font-weight:600;'>
                                ! " . __('app.pass') . "
                            </span>
                        </div>
                        " . ($note
                    ? "<div style='font-size:12px;color:#78350f;margin-top:5px;padding:5px 10px;
                                          background:rgba(255,255,255,.6);border-radius:6px;
                                          border-left:3px solid #f59e0b;font-style:italic;'>
                                   &ldquo;{$note}&rdquo;
                               </div>"
                    : ""
                ) . "
                        " . ($reviewedAt ? "<div style='font-size:11px;color:#6b7280;margin-top:4px;'>{$reviewedAt}</div>" : "") . "
                    </div>
                </div>";
            }
        }

        $html .= "</div>";

        return $this->reviewsHtmlCache[$fieldName] = $html;
    }

    /**
     * Generates 1-2 uppercase initials from a name string.
     */
    protected function getInitials(string $name): string
    {
        $parts = explode(' ', trim($name));
        if (count($parts) >= 2) {
            return mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1));
        }
        return mb_strtoupper(mb_substr($name, 0, 2));
    }

    // ─────────────────────────────────────────────
    // Lifecycle Hooks
    // ─────────────────────────────────────────────

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load existing reviews for the current user
        if ($this->record && $this->record->exists) {
            $reviews = $this->record->reviews()
                ->where('reviewed_by', Auth::id())
                ->get();

            foreach ($reviews as $review) {
                $safeKey = str_replace('.', '_', $review->field_name);
                $data['reviews'][$safeKey]['is_checked'] = (bool) $review->is_checked;
                $data['reviews'][$safeKey]['note']       = $review->note;
            }
        }

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $reviewsData = $data['reviews'] ?? [];

        foreach ($reviewsData as $fieldName => $reviewData) {
            if (!isset($reviewData['is_checked'])) {
                continue;
            }

            DamageReportReview::updateOrCreate(
                [
                    'damage_report_id' => $record->id,
                    'field_name'       => $fieldName,
                    'reviewed_by'      => Auth::id(),
                ],
                [
                    'is_checked'  => $reviewData['is_checked'],
                    'note'        => $reviewData['note'] ?? null,
                    'reviewed_at' => now(),
                ]
            );
        }

        // Bust the memoisation cache so the page re-renders with fresh data
        $this->reviewsHtmlCache = [];

        return $record;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->record]);
    }

    // ─────────────────────────────────────────────
    // Livewire Listeners
    // ─────────────────────────────────────────────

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

            $this->dispatch('refresh');
        }
    }

    // ─────────────────────────────────────────────
    // Header Actions
    // ─────────────────────────────────────────────

    protected function getHeaderActions(): array
    {
        return [
            MoveDamageReportToNextStageAction::make(),
            ActionGroup::make([
                AddPostalCodeAction::make(),
                ApproveDamageReportAction::make(),
                EscalateDamageReportAction::make(),
                RecommendRejectionAction::make(),
                RecommendPreapprovalAction::make(),
                RecommendFeildTaskActivationAction::make(),
                RejectDamageReportAction::make(),
                ChangeStatusToNeedCompletionAction::make(),
                ActivateFieldTaskAction::make(),
                SetInitialDamageLevelAction::make(),
            ]),
        ];
    }
}
