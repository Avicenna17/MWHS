<?php

namespace App\Http\Controllers;

use App\Imports\FaskesImport;
use App\Exports\FaskesTemplateExport;
use App\Exports\FaskesExport;
use App\Models\FasilitasKesehatan;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class FasilitasKesehatanController extends Controller
{
    public function downloadTemplate()
    {
        return Excel::download(new FaskesTemplateExport, 'template_fasilitas_kesehatan.xlsx');
    }

    public function exportData()
    {
        $fasilitas = FasilitasKesehatan::all();

        return Excel::download(new FaskesExport($fasilitas), 'export_fasilitas_kesehatan.xlsx');
    }

    public function importData(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        Excel::import(new FaskesImport, $request->file('file'));

        return back()->with('success', 'Data fasilitas kesehatan berhasil diimpor!');
    }
}
