<?php

namespace App\Filament\Resources\FieldTasks\Schemas;

use App\Enums\FieldTaskPriority;
use App\Enums\FieldTaskStatus;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class FieldTaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('damage_report_id')
                    ->label(__('app.damage_report'))
                    ->options(\App\Models\DamageReport::pluck('report_code', 'id'))
                    ->required()
                    ->searchable()
                    ->reactive(), // مهم لتحديث الحقول المعتمدة على هذا الاختيار

                Select::make('assigned_team_id')
                    ->label(__('app.field_team'))
                    ->required()
                    ->searchable()
                    ->options(function (Get $get) {
                        $damageReportId = $get('damage_report_id');
                        if (!$damageReportId) {
                            return [];
                        }
                        $neighborhoodId = \App\Models\DamageReport::find($damageReportId)->neighborhood_id ?? null;
                        if (!$neighborhoodId) {
                            return [];
                        }
                        return \App\Models\FieldTeam::where('neighborhood_id', $neighborhoodId)
                            ->pluck('name', 'id');
                    }),
                Select::make('priority')
                    ->label(__('app.priority'))
                    ->options(FieldTaskPriority::options())
                    ->required()
                    ->default(FieldTaskPriority::MEDIUM),
                Textarea::make('activation_reason')
                    ->label(__('app.activation_reason'))
                    ->required(),
                // Hidden fields
                Hidden::make('activated_by')
                    ->default(fn() => Auth::id()),

                Hidden::make('status')
                    ->default(FieldTaskStatus::PENDING),

                Hidden::make('sla_hours')
                    ->default(fn(Get  $get) => self::calculateSlaHours($get('priority'))),
            ]);
    }


    public static function calculateSlaHours(string $priority): int
    {
        return match ($priority) {
            FieldTaskPriority::HIGH => 24,
            FieldTaskPriority::MEDIUM => 48,
            FieldTaskPriority::LOW => 72,
            default => 48,
        };
    }
}
