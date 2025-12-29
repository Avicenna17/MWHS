<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LintasExport;
use App\Exports\LintasTemplateExport;
use App\Imports\LintasImport;
use Exception;

class LayananLintasSektorController extends Controller
{
    public function downloadTemplate()
    {
        return Excel::download(new LintasTemplateExport, 'template_layanan_lintas_sektor.xlsx');
    }

    public function importData(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        try {
            Excel::import(new LintasImport, $request->file('file'));
            return back()->with('success', 'Data berhasil diimpor ke database.');
        } catch (Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat import: ' . $e->getMessage());
        }
    }

    public function exportData(Request $request)
    {
        $filters = $request->only(['search', 'lokasi_id', 'tipe_layanan_id']);
        $format = $request->input('format', 'xlsx');
        $filename = 'export_layanan_lintas_sektor.' . $format;

        return Excel::download(new LintasExport($filters), $filename);
    }
}
