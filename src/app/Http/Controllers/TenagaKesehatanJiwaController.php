<?php

namespace App\Http\Controllers;

use App\Models\TenagaKesehatanJiwa;
use App\Exports\TenkesExport;
use App\Exports\TenkesTemplateExport;
use App\Imports\TenkesImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class TenagaKesehatanJiwaController extends Controller
{
    /**
     * Download template Excel
     */
    public function downloadTemplate()
    {
        return Excel::download(new TenkesTemplateExport, 'template_tenaga_kesehatan_jiwa.xlsx');
    }

    /**
     * Export seluruh data ke Excel
     */
    public function exportData()
    {
        $data = TenagaKesehatanJiwa::all();
        return Excel::download(new TenkesExport($data), 'data_tenaga_kesehatan_jiwa.xlsx');
    }

    /**
     * Import data dari file Excel
     */
    public function importData(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        Excel::import(new TenkesImport, $request->file('file'));

        return back()->with('success', 'Data berhasil diimpor!');
    }
}
