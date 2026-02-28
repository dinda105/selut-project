<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function dashboard()
    {
        $totalKaryawan = Employee::count();
        $rataUmur = Employee::avg('umur');
        $umurTertua = Employee::max('umur');

        // Mengambil distribusi umur untuk Chart.js (contoh pengelompokan per 5/10 tahun bisa juga, 
        // tapi untuk simple kita ambil raw atau range sederhana)
        $ranges = [
            '< 20' => Employee::where('umur', '<', 20)->count(),
            '20 - 25' => Employee::whereBetween('umur', [20, 25])->count(),
            '26 - 30' => Employee::whereBetween('umur', [26, 30])->count(),
            '31 - 40' => Employee::whereBetween('umur', [31, 40])->count(),
            '> 40' => Employee::where('umur', '>', 40)->count(),
        ];

        // Membersihkan range yang valuenya 0 agar chart lebih rapi (Opsional)
        $distribusiUmur = array_filter($ranges, function ($value) {
            return $value > 0;
        });

        // Jika data kosong semua, pastikan chart tetap punya kerangka default
        if (empty($distribusiUmur)) {
            $distribusiUmur = $ranges;
        }

        return view('dashboard', compact('totalKaryawan', 'rataUmur', 'umurTertua', 'distribusiUmur'));
    }

    public function index()
    {
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|min:5|max:20',
            'umur' => 'required|numeric|gt:20',
            'alamat' => 'required|min:10|max:40',
            'no_telp' => ['required', 'regex:/^08[0-9]{7,10}$/'],
        ], [
            'nama.min' => 'Nama minimal 5 karakter.',
            'nama.max' => 'Nama maksimal 20 karakter.',
            'umur.gt' => 'Umur harus lebih besar dari 20 tahun.',
            'umur.numeric' => 'Umur harus berupa angka.',
            'alamat.min' => 'Alamat minimal 10 karakter.',
            'alamat.max' => 'Alamat maksimal 40 karakter.',
            'no_telp.regex' => 'No. telepon harus diawali 08 dan terdiri dari 9-12 angka.',
        ]);

        Employee::create($request->all());

        return redirect('/employees')->with('success', 'Karyawan berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|min:5|max:20',
            'umur' => 'required|numeric|gt:20',
            'alamat' => 'required|min:10|max:40',
            'no_telp' => ['required', 'regex:/^08[0-9]{7,10}$/'],
        ], [
            'nama.min' => 'Nama minimal 5 karakter.',
            'nama.max' => 'Nama maksimal 20 karakter.',
            'umur.gt' => 'Umur harus lebih besar dari 20 tahun.',
            'umur.numeric' => 'Umur harus berupa angka.',
            'alamat.min' => 'Alamat minimal 10 karakter.',
            'alamat.max' => 'Alamat maksimal 40 karakter.',
            'no_telp.regex' => 'No. telepon harus diawali 08 dan terdiri dari 9-12 angka.',
        ]);

        $employee = Employee::findOrFail($id);
        $employee->update($request->all());

        return redirect('/employees')->with('success', 'Data karyawan berhasil diperbarui');
    }

    public function destroy($id)
    {
        Employee::findOrFail($id)->delete();

        return redirect('/employees')->with('success', 'Karyawan berhasil dihapus');
    }
}