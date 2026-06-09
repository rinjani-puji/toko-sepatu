<?php

namespace App\Http\Controllers;

use App\Imports\SepatuImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    /**
     * Display the import form.
     */
    public function index()
    {
        return view('import.index');
    }

    /**
     * Store imported shoe data.
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:5120',
        ], [
            'file.required' => 'File wajib dipilih.',
            'file.mimes'    => 'File harus berformat CSV atau Excel.',
            'file.max'      => 'Ukuran file maksimal 5MB.',
        ]);

        try {
            Excel::import(new SepatuImport, $request->file('file'));

            return redirect()->route('sepatu.index')
                ->with('success', 'Data sepatu berhasil diimport!');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errors   = [];
            foreach ($failures as $failure) {
                $errors[] = 'Baris ' . $failure->row() . ': ' . implode(', ', $failure->errors());
            }
            return redirect()->route('sepatu.index')
                ->with('error', implode('<br>', $errors));
        } catch (\Exception $e) {
            return redirect()->route('sepatu.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
