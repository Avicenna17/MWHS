<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\KomunitasExport;
use App\Exports\KomunitasTemplateExport;
use App\Imports\KomunitasImport;
use Filament\Notifications\Notification;

class KomunitasController extends Controller
{
    public function downloadTemplate(Request $request)
    {
        return Excel::download(new KomunitasTemplateExport, 'template_komunitas.xlsx');
    }

    public function importData(Request $request)
    {
        try {
            $file = $request->file('file');
            Excel::import(new KomunitasImport, $file);

            Notification::make()
                ->title('Import Berhasil')
                ->body('Data komunitas berhasil diimpor.')
                ->success()
                ->send();

            return back();
        } catch (\Throwable $e) {
            Notification::make()
                ->title('Import Gagal')
                ->body('Terjadi kesalahan: ' . $e->getMessage())
                ->danger()
                ->send();

            return back();
        }
    }

    public function exportData(Request $request)
    {
        return Excel::download(new KomunitasExport, 'data_komunitas.xlsx');
    }
}
