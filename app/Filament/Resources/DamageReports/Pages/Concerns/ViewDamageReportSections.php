<?php

namespace App\Filament\Resources\DamageReports\Pages\Concerns;

use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

trait ViewDamageReportSections
{
    // ─────────────────────────────────────────────
    // Tab Container
    // ─────────────────────────────────────────────

    /**
     * Build the tab-based interface for the damage report view.
     */
    protected function mainContentTabs(): Tabs
    {
        return Tabs::make('DamageReportContent')
            ->tabs([
                // Tab 1: General Info & Location
                Tab::make(__('app.report_details'))
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        $this->statusStepperSection(),
                        $this->reportDetailsSection(),
                    ]),

                // Tab 2: Dynamic Damage Details Analysis
                Tab::make(__('app.damage_details'))
                    ->icon('heroicon-o-magnifying-glass-circle')
                    ->schema([
                        $this->damageDetailsSection(),
                    ]),

                // Tab 3: Submitting Documents & Media
                Tab::make(__('app.damage_attachments'))
                    ->icon('heroicon-o-paper-clip')
                    ->schema([
                        $this->damageAttachmentsSection(),
                    ]),
            ])
            ->persistTabInQueryString()
            ->columnSpanFull();
    }

    // ─────────────────────────────────────────────
    // Status Stepper
    // ─────────────────────────────────────────────

    /**
     * Status stepper component — wrapped with extra spacing.
     */
    protected function statusStepperSection(): Group
    {
        return Group::make()
            ->schema([
                View::make('status_stepper')
                    ->view('components.status-stepper')
                    ->viewData([
                        'currentStatus' => $this->record->report_process_stage,
                        'currentReport' => $this->record,
                    ]),
            ])
            ->extraAttributes(['style' => 'margin-bottom: 2rem; margin-top: 1rem;']);
    }

    // ─────────────────────────────────────────────
    // Report Details Section
    // ─────────────────────────────────────────────

    /**
     * Report details section — refined grid layout with progress badge.
     */
    protected function reportDetailsSection(): Section
    {
        $reviewedCount  = $this->record->reviews()
            ->where('reviewed_by', Auth::id())
            ->count();

        $descriptionHtml = new HtmlString(
            "<span style='font-size:12px;color:#6b7280;font-weight:400;'>"
                . __('app.your_reviews_so_far', ['count' => $reviewedCount])
                . "</span>"
        );

        return Section::make(__('app.report_details'))
            ->icon('heroicon-o-document-text')
            ->description($descriptionHtml)
            ->schema([
                $this->createVerificationRow('report_code', 'report_code', false),
                $this->createVerificationRow('status', 'status', false),
                $this->createVerificationRow('citizen.full_name', 'full_name'),
                $this->createVerificationRow('citizen.family_members_number', 'family_members_number'),
                $this->createVerificationRow('neighborhood.name', 'neighborhood'),
                $this->createVerificationRow('landmark.name', 'landmark'),
            ]);
    }

    // ─────────────────────────────────────────────
    // Map Section
    // ─────────────────────────────────────────────

    /**
     * Map view section with polished wrapper.
     */
    protected function mapSection(): View
    {
        return View::make('map')
            ->view('components.map-view')
            ->viewData([
                'latitude'  => $this->record->latitude,
                'longitude' => $this->record->longitude,
                'zoom'      => 15,
            ]);
    }

    // ─────────────────────────────────────────────
    // Damage Details Section (recursive JSON)
    // ─────────────────────────────────────────────

    /**
     * Recursively generate verification rows for any nested JSON data structure.
     */
    protected function generateRecursiveComponents(array $data, string $prefixKey = '', string $prefixLabel = ''): array
    {
        $components = [];

        foreach ($data as $key => $value) {
            // Skip empty values (empty strings, empty arrays, or null) to keep the UI clean
            if ($value === '' || $value === [] || $value === null) {
                continue;
            }

            $currentKey = $prefixKey ? "{$prefixKey}_{$key}" : (string)$key;

            // Build translated label
            $snakeKey      = is_numeric($key) ? $key : Str::snake($key);
            $translatedKey = is_numeric($key) ? '#' . ($key + 1) : __('app.' . $snakeKey);
            $currentLabel  = $prefixLabel ? "{$prefixLabel} › {$translatedKey}" : $translatedKey;

            if (is_array($value) && !empty($value)) {
                $isAssociative  = count(array_filter(array_keys($value), 'is_string')) > 0;
                $hasNestedArrays = count(array_filter($value, 'is_array')) > 0;

                if ($isAssociative || $hasNestedArrays) {
                    // Recurse deeper
                    $components = array_merge(
                        $components,
                        $this->generateRecursiveComponents($value, $currentKey, $currentLabel)
                    );
                } else {
                    // Sequential list → comma-separated localised string
                    $translatedValues = collect($value)
                        ->map(fn($item) => $this->translateDetailValue($item))
                        ->implode(', ');

                    $components[] = $this->createDynamicVerificationOk($currentKey, $currentLabel, $translatedValues);
                }
            } else {
                // Leaf value (string, null, numeric, bool)
                $components[] = $this->createDynamicVerificationOk(
                    $currentKey,
                    $currentLabel,
                    $this->translateDetailValue($value)
                );
            }
        }

        return $components;
    }

    /**
     * Translates a detail value if a matching key exists in app.php.
     */
    protected function translateDetailValue($value)
    {
        if (is_bool($value)) {
            return $value ? __('app.yes') : __('app.no');
        }

        if (is_string($value)) {
            $snakeValue     = Str::snake($value);
            $translationKey = "app.{$snakeValue}";

            if (Lang::has($translationKey)) {
                return __($translationKey);
            }

            // Handle Arabic yes/no stored in DB
            if ($value === 'نعم') return __('app.yes');
            if ($value === 'لا')  return __('app.no');
        }

        return $value;
    }

    /**
     * Damage details section — recursively processes nested JSON details.
     */
    protected function damageDetailsSection(): Section
    {
        return Section::make(__('app.damage_details'))
            ->icon('heroicon-o-magnifying-glass-circle')
            ->schema(function (Model $record) {
                $details = $record->damage_details ?? [];

                if (empty($details)) {
                    return [
                        TextEntry::make('no_details')
                            ->hiddenLabel()
                            ->state(__('app.no_details'))
                            ->extraAttributes([
                                'style' => 'color:#6b7280;font-style:italic;text-align:center;padding:16px 0;',
                            ]),
                    ];
                }

                return $this->generateRecursiveComponents($details);
            });
    }

    // ─────────────────────────────────────────────
    // Attachments Section
    // ─────────────────────────────────────────────

    /**
     * Attachment category → accent colour mapping for visual variety.
     */
    protected function getCategoryAccent(string $category): array
    {
        return match (strtolower($category)) {
            'front'        => ['bg' => '#eff6ff', 'border' => '#bfdbfe', 'text' => '#1d4ed8'],
            'back'         => ['bg' => '#f5f3ff', 'border' => '#ddd6fe', 'text' => '#6d28d9'],
            'inside'       => ['bg' => '#fdf4ff', 'border' => '#f5d0fe', 'text' => '#86198f'],
            'damage'       => ['bg' => '#fff7ed', 'border' => '#fed7aa', 'text' => '#c2410c'],
            'document'     => ['bg' => '#f0fdf4', 'border' => '#bbf7d0', 'text' => '#15803d'],
            default        => ['bg' => '#f8fafc', 'border' => '#e2e8f0', 'text' => '#475569'],
        };
    }

    /**
     * Damage attachments section — media gallery with richer card layout.
     */
    protected function damageAttachmentsSection(): Section
    {
        return Section::make(__('app.damage_attachments'))
            ->icon('heroicon-o-photo')
            ->schema(function (Model $record) {
                $attachments = $record->damageAttachments ?? [];

                if (empty($attachments)) {
                    return [
                        TextEntry::make('no_attachments')
                            ->hiddenLabel()
                            ->state(__('app.no_attachments') ?? __('app.no_details'))
                            ->extraAttributes([
                                'style' => 'color:#6b7280;font-style:italic;text-align:center;padding:16px 0;',
                            ]),
                    ];
                }

                return collect($attachments)->map(function ($attachment) {
                    $fileUrl  = $attachment['file_url'] ?? '';
                    $isImage  = $fileUrl && preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $fileUrl);
                    $category = $attachment['category'] ?? 'general';
                    $key      = 'attachment_' . $attachment['id'];
                    $accent   = $this->getCategoryAccent($category);

                    // Category badge HTML
                    $categoryBadge = "<span style='display:inline-flex;align-items:center;padding:2px 9px;"
                        . "border-radius:9999px;"
                        . "background:{$accent['bg']};border:1px solid {$accent['border']};"
                        . "font-size:11px;font-weight:600;color:{$accent['text']};'>"
                        . e(__('app.' . $category))
                        . "</span>";

                    // Media content
                    $mediaContent = $isImage
                        ? "<div style='margin-top:6px;border-radius:8px;overflow:hidden;max-width:220px;box-shadow:0 2px 8px rgba(0,0,0,.1);'>"
                        . "<img src='{$fileUrl}' style='width:100%;max-height:140px;object-fit:cover;display:block;'"
                        . " loading='lazy' onerror=\"this.style.display='none'\" />"
                        . "</div>"
                        : "<a href='{$fileUrl}' target='_blank'"
                        . " style='display:inline-flex;align-items:center;gap:6px;margin-top:6px;"
                        . "padding:6px 12px;border-radius:8px;border:1px solid #e2e8f0;"
                        . "font-size:13px;color:#2563eb;font-weight:500;text-decoration:none;"
                        . "background:#eff6ff;transition:background .2s;'"
                        . " onmouseover=\"this.style.background='#dbeafe'\""
                        . " onmouseout=\"this.style.background='#eff6ff'\">"
                        . "⬇ " . __('app.download_file', [], null) . "</a>";

                    return Group::make()
                        ->schema([
                            Grid::make(12)
                                ->schema([
                                    // Category label + media preview
                                    TextEntry::make('lbl_' . $key)
                                        ->hiddenLabel()
                                        ->state(new HtmlString($categoryBadge . $mediaContent))
                                        ->columnSpan(4),

                                    // My current review badge
                                    TextEntry::make('my_review_att_badge_' . $key)
                                        ->hiddenLabel()
                                        ->state(fn() => $this->buildMyReviewStatusBadge($this->getCurrentUserReviewForField($key)))
                                        ->columnSpan(2),

                                    // Radio
                                    Radio::make("reviews.{$key}.is_checked")
                                        ->hiddenLabel()
                                        ->inline()
                                        ->boolean()
                                        ->options([
                                            true  => __('app.recommend_approve'),
                                            false => __('app.pass'),
                                        ])
                                        ->disabled(fn($record) => $record->reviews->where('field_name', $key)->where('reviewed_by', Auth::id())->isNotEmpty())
                                        ->columnSpan(3),

                                    // Note
                                    TextInput::make("reviews.{$key}.note")
                                        ->hiddenLabel()
                                        ->placeholder(__('app.note'))
                                        ->disabled(fn($record) => $record->reviews->where('field_name', $key)->where('reviewed_by', Auth::id())->isNotEmpty())
                                        ->columnSpan(3),
                                ])->extraAttributes(['style' => 'align-items: center;']),

                            // Other reviewers' feedback
                            TextEntry::make('summary_' . $key)
                                ->hiddenLabel()
                                ->state(fn() => new HtmlString($this->getOthersReviewsHtml($key)))
                                ->visible(fn() => !empty($this->getOthersReviewsHtml($key))),
                        ])
                        ->extraAttributes([
                            'style' => 'border-bottom:1px solid var(--gray-100,#f3f4f6);'
                                . 'padding-bottom:16px;margin-bottom:16px;',
                        ]);
                })->toArray();
            });
    }
}
