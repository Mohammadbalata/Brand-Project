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
        return Section::make(__('app.damage_attachments'))
            ->icon('heroicon-o-camera')
            ->schema(function (Model $record) {
                $attachments = collect($record->damageAttachments ?? []);
                if ($attachments->isEmpty()) {
                    return [TextEntry::make(__('app.attachments'))->state(__('app.no_attachments'))];
                }
                return $attachments->map(function ($attachment) {
                    $isImage = $attachment->file_url && preg_match('/\.(jpg|jpeg|png|gif)$/i', $attachment->file_url);
                    $category = $attachment->category ?? 'General';
                    $key = 'attachment_' . $attachment->id;
                    return Group::make()
                        ->schema([
                            Grid::make(12)
                                ->schema([
                                    // block 1: info
                                    Group::make()
                                        ->schema([
                                            TextEntry::make('lbl_' . $key)
                                                ->hiddenLabel()
                                                ->state(__('app.' . strtolower($category)))
                                                ->extraAttributes(['style' => 'font-size: 11px; font-weight: 600; text-transform: uppercase; color: #9ca3af; letter-spacing: 0.025em; margin-bottom: 4px;']),
                                            TextEntry::make('display_' . $key)
                                                ->hiddenLabel()
                                                ->state(
                                                    $isImage
                                                        ? new HtmlString("<img src='{$attachment->file_url}' style='max-height: 120px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);' />")
                                                        : new HtmlString("<a href='{$attachment->file_url}' target='_blank' style='display: inline-flex; align-items: center; gap: 6px; color: #3b82f6; font-weight: 500; text-decoration: none;'><span style='font-size: 20px;'>📁</span> " . __('app.download_file') . "</a>")
                                                ),
                                        ])
                                        ->columnSpan(4),
                                    // block 2: choice
                                    Group::make()
                                        ->schema([
                                            Radio::make("reviews.{$key}.is_checked")
                                                ->hiddenLabel()
                                                ->inline()
                                                ->boolean()
                                                ->options([
                                                    true => __('app.recommend_approve'),
                                                    false => __('app.pass'),
                                                ])
                                                ->disabled(fn($record) => $record->reviews->where('field_name', $key)->where('reviewed_by', Auth::id())->isNotEmpty())
                                                ->extraAttributes(['style' => 'margin: 0 auto;']),
                                        ])
                                        ->columnSpan(4)
                                        ->extraAttributes(['style' => 'background: #f8fafc; border-left: 1px solid #e2e8f0; border-right: 1px solid #e2e8f0; padding: 12px; align-items: center; display: flex; justify-content: center; min-height: 80px;']),
                                    // block 3: note
                                    Group::make()
                                        ->schema([
                                            TextInput::make("reviews.{$key}.note")
                                                ->hiddenLabel()
                                                ->placeholder(__('app.note'))
                                                ->disabled(fn($record) => $record->reviews->where('field_name', $key)->where('reviewed_by', Auth::id())->isNotEmpty())
                                                ->extraAttributes(['style' => 'border: none; background: transparent; padding: 0 8px; border-bottom: 2px solid #e2e8f0; border-radius: 0; box-shadow: none; font-size: 14px;']),
                                        ])
                                        ->columnSpan(4)
                                        ->extraAttributes(['style' => 'padding: 12px;']),
                                ])->extraAttributes(['class' => 'items-center']),
                            // Results context
                            TextEntry::make('summary_' . $key)
                                ->hiddenLabel()
                                ->state(fn() => new HtmlString($this->getOthersReviewsHtml($key)))
                                ->visible(fn() => !empty($this->getOthersReviewsHtml($key)))
                                ->extraAttributes(['style' => 'margin-top: 12px; border-top: 1px dashed #e2e8f0; padding-top: 8px;']),
                        ])
                        ->extraAttributes(['style' => 'background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 16px; margin-bottom: 16px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); transition: all 0.2s ease-in-out;']);
                })->toArray();
            });
    }
}