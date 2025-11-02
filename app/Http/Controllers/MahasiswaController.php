<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MahasiswaExport;

class MahasiswaController extends Controller
{
    // === TAMPIL DATA + FITUR SEARCH + PAGINATION ===
    public function index(Request $request)
    {
        $keyword = $request->input('search');

        // Query dengan pencarian dan urutan terbaru
        $mahasiswa = Mahasiswa::when($keyword, function ($query, $keyword) {
                $query->where('nama', 'like', "%{$keyword}%")
                      ->orWhere('nim', 'like', "%{$keyword}%")
                      ->orWhere('email', 'like', "%{$keyword}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(5) // tampilkan 5 data per halaman
            ->appends(['search' => $keyword]); // agar keyword tetap muncul di halaman berikutnya

        return view('mahasiswa.index', compact('mahasiswa', 'keyword'));
    }

    // === FORM TAMBAH DATA ===
    public function create()
    {
        return view('mahasiswa.create');
    }

    // === SIMPAN DATA BARU ===
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:mahasiswas',
            'email' => 'required|email|unique:mahasiswas',
        ]);

        Mahasiswa::create($request->all());
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil ditambahkan!');
    }

    // === FORM EDIT DATA ===
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    // === UPDATE DATA ===
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:mahasiswas,nim,' . $mahasiswa->id,
            'email' => 'required|email|unique:mahasiswas,email,' . $mahasiswa->id,
        ]);

        $mahasiswa->update($request->all());
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil diperbarui!');
    }

    // === HAPUS DATA ===
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil dihapus!');
    }

    // === CETAK PDF ===
    public function cetakPdf()
    {
        $mahasiswa = Mahasiswa::all();
        $pdf = Pdf::loadView('mahasiswa.cetak_pdf', compact('mahasiswa'));
        return $pdf->download('data_mahasiswa.pdf');
    }

    // === EKSPOR EXCEL ===
    public function exportExcel()
    {
        return Excel::download(new MahasiswaExport, 'data_mahasiswa.xlsx');
    }
}