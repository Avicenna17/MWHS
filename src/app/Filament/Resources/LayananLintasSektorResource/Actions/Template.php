<?php

namespace App\Filament\Resources\LayananLintasSektorResource\Actions;

use App\Exports\LintasTemplateExport;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelWriter;

class Template
{
     public static function make(): Action
    {
        return Action::make('downloadTemplate')
            ->label('Unduh Template')
            ->icon('heroicon-o-document-arrow-down')
            ->color('gray')

            ->modalHeading('Unduh Template')
            ->modalDescription('Pilih format file yang ingin diunduh.')

            ->modalSubmitAction(
                fn ($action) => $action
                    ->label('Unduh')
                    ->color('success')
            )

            ->form([
                Select::make('format')
                    ->label('Format File')
                    ->options([
                        'xlsx' => 'Excel (.xlsx)',
                        'csv'  => 'CSV (.csv)',
                    ])
                    ->default('xlsx')
                    ->required()
                    ->native(false),
            ])

            ->action(function (array $data) {
                $format = $data['format'] ?? 'xlsx';

                $export = new LintasTemplateExport();

                return match ($format) {
                    'csv' => Excel::download(
                        $export,
                        'template_layanan_lintas_sektor.csv',
                        ExcelWriter::CSV
                    ),
                    default => Excel::download(
                        $export,
                        'template_layanan_lintas_sektor.xlsx',
                        ExcelWriter::XLSX
                    ),
                };
            });
    }
}
