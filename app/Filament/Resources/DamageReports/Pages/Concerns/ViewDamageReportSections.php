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
    /**
     * Status stepper component.
     */
    protected function statusStepperSection(): Group
    {
        return Group::make()
            ->schema([
                View::make('status_stepper')
                    ->view('components.status-stepper')
                    ->viewData([
                        'currentStatus' => $this->record->report_process_stage,
                    ]),
            ])
            ->extraAttributes(['style' => 'margin-bottom: 2rem; margin-top: 1rem;']);
    }
    /**
     * Report details section — refined grid layout.
     */
    protected function reportDetailsSection(): Section
    {
        return Section::make(__('app.report_details'))
            ->icon('heroicon-o-document-text')
            ->schema([
                $this->createVerificationRow('report_code', 'report_code', false),
                $this->createVerificationRow('status', 'status', false),
                $this->createVerificationRow('citizen.full_name', 'full_name'),
                $this->createVerificationRow('citizen.family_members_number', 'family_members_number'),
                $this->createVerificationRow('neighborhood.name', 'neighborhood'),
                $this->createVerificationRow('landmark.name', 'landmark'),
            ]);
    }
    /**
     * Map view section.
     */
    protected function mapSection(): View
    {
        return View::make('map')
            ->view('components.map-view')
            ->viewData([
                'latitude' => $this->record->latitude,
                'longitude' => $this->record->longitude,
                'zoom' => 15,
            ]);
    }


    /**
     * Recursively generate verification rows for any nested JSON data structure.
     */
    protected function generateRecursiveComponents(array $data, string $prefixKey = '', string $prefixLabel = ''): array
    {
        $components = [];

        foreach ($data as $key => $value) {
            $currentKey = $prefixKey ? "{$prefixKey}_{$key}" : (string)$key;
            // 1. Process Label: Convert camelCase to snake_case to match app.php keys
            $snakeKey = is_numeric($key) ? $key : Str::snake($key);
            $translatedKey = is_numeric($key) ? "#" . ($key + 1) : __('app.' . $snakeKey);
            $currentLabel = $prefixLabel ? "{$prefixLabel} › {$translatedKey}" : $translatedKey;

            if (is_array($value) && !empty($value)) {
                // Determine if we should go deeper or treat this array as a single value
                $isAssociative = count(array_filter(array_keys($value), 'is_string')) > 0;
                $hasNestedArrays = count(array_filter($value, 'is_array')) > 0;

                if ($isAssociative || $hasNestedArrays) {
                    $components = array_merge($components, $this->generateRecursiveComponents($value, $currentKey, $currentLabel));
                } else {
                    // Sequential list (array of simple values) - display as a localized comma-separated string
                    $translatedValues = collect($value)
                        ->map(fn($item) => $this->translateDetailValue($item))
                        ->implode(', ');

                    $components[] = $this->createDynamicVerificationOk($currentKey, $currentLabel, $translatedValues);
                }
            } else {
                // Leaf value (string, null, numeric, bool)
                $components[] = $this->createDynamicVerificationOk($currentKey, $currentLabel, $this->translateDetailValue($value));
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
            // 1. Try to find a translation for the value as a snake_case key
            $snakeValue = Str::snake($value);
            $translationKey = "app.{$snakeValue}";
            if (Lang::has($translationKey)) {
                return __($translationKey);
            }

            // 2. Handle cases where the DB might store literal Arabic "نعم" or "لا"
            if ($value === 'نعم') return __('app.yes');
            if ($value === 'لا') return __('app.no');
        }

        return $value;
    }

    /**
     * Damage details section — recursively processes nested JSON details.
     */
    protected function damageDetailsSection(): Section
    {
        return Section::make(__('app.damage_details'))
            ->schema(function (Model $record) {
                $details = $record->damage_details ?? [];

                if (empty($details)) {
                    return [TextEntry::make('no_details')->state(__('app.no_details'))];
                }

                return $this->generateRecursiveComponents($details);
            });
    }
    /**
     * Damage attachments section — media gallery.
     */
    protected function damageAttachmentsSection(): Section
    {
        return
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
            });
    }
}
