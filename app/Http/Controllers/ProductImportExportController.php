<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\ProductImport;
use App\Exports\ProductExport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class ProductImportExportController extends Controller
{
    /**
     * Import Products from Excel or CSV
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,txt|max:10240',
        ]);

        try {
            Excel::import(new ProductImport, $request->file('file'));

            return redirect()->back()->with(
                'success',
                'Products imported successfully!'
            );

        } catch (ValidationException $e) {

            $failures = $e->failures();
            $errors = [];

            foreach ($failures as $failure) {
                $errors[] = 'Row '.$failure->row().': '
                    .implode(', ', $failure->errors());
            }

            return redirect()->back()
                ->withErrors($errors)
                ->withInput();

        } catch (\Throwable $e) {

            return redirect()->back()->with(
                'error',
                'Import failed: '.$e->getMessage()
            );
        }
    }

    /**
     * Export Products to Excel
     */
    public function exportExcel()
    {
        return Excel::download(
            new ProductExport,
            'products.xlsx'
        );
    }

    /**
     * Export Products to CSV
     */
    public function exportCsv()
    {
        return Excel::download(
            new ProductExport,
            'products.csv',
            \Maatwebsite\Excel\Excel::CSV
        );
    }
    public function index()
{
    return view('products.import-export');
}
public function downloadTemplate()
{
    return Excel::download(
        new \App\Exports\ProductTemplateExport,
        'product_import_template.xlsx'
    );
}
}
