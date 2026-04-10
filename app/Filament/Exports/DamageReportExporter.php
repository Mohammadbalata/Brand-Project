<?php

namespace App\Filament\Exports;

use App\Models\DamageReport;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class DamageReportExporter extends Exporter
{
    protected static ?string $model = DamageReport::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id'),
            ExportColumn::make('report_code'),
            ExportColumn::make('latitude'),
            ExportColumn::make('longitude'),
            ExportColumn::make('citizen.full_name'),
            ExportColumn::make('citizen.national_id'),
            ExportColumn::make('municipality.name'),
            ExportColumn::make('governorate.name'),
            ExportColumn::make('neighborhood.name'),
            ExportColumn::make('landmark.name'),
            ExportColumn::make('landmark'),
            ExportColumn::make('initial_damage_level'),
            ExportColumn::make('created_at'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your damage report export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
