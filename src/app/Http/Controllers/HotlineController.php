<?php

namespace App\Http\Controllers;

use App\Exports\HotlineExport;
use App\Exports\HotlineTemplateExport;
use App\Imports\HotlineImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class HotlineController extends Controller
{
    public function downloadTemplate()
    {
        return Excel::download(new HotlineTemplateExport, 'template_hotline.xlsx');
    }

    public function exportData()
    {
        return Excel::download(new HotlineExport, 'data_hotline.xlsx');
    }

    public function importData(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        Excel::import(new HotlineImport, $request->file('file')->getRealPath());
        return back()->with('success', 'Data Hotline berhasil diimpor.');
    }
}
