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
use Illuminate\Support\HtmlString;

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
                $this->createVerificationRow('landmark', 'landmark'),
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
     * Damage details section — verification rows only.
     */
    protected function damageDetailsSection(): Section
    {
        return Section::make(__('app.damage_details'))
            ->schema(function (Model $record) {
                $details = $record->damage_details ?? [];
                if (empty($details)) {
                    return [TextEntry::make('no_details')->state(__('app.no_details'))];
                }
                $components = [];
                foreach ($details as $key => $value) {
                    $label = __('app.' . $key);
                    if (is_string($value) || is_numeric($value) || is_bool($value)) {
                        $components[] = $this->createDynamicVerificationOk($key, $label, $value);
                    } elseif (is_array($value)) {
                        foreach ($value as $subKey => $subValue) {
                            $subLabel = __('app.' . $subKey);
                            $combinedKey = $key . '_' . $subKey;
                            if (is_array($subValue)) {
                                foreach ($subValue as $deepKey => $deepValue) {
                                    $deepLabel = __('app.' . $deepKey);
                                    $deepCombinedKey = $combinedKey . '_' . $deepKey;
                                    $components[] = $this->createDynamicVerificationOk(
                                        $deepCombinedKey,
                                        "$label › $subLabel › $deepLabel",
                                        is_array($deepValue) ? json_encode($deepValue, JSON_UNESCAPED_UNICODE) : $deepValue
                                    );
                                }
                            } else {
                                $components[] = $this->createDynamicVerificationOk(
                                    $combinedKey,
                                    "$label › $subLabel",
                                    $subValue
                                );
                            }
                        }
                    }
                }
                return $components;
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
