<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramKerja;
use App\Http\Requests\ProgramKerjaRequest;

class ProgramKerjaController extends Controller
{
    public function index()
    {
        $programs = ProgramKerja::latest()->get();
        return view('program_kerja.index', compact('programs'));
    }

    public function create()
    {
        return view('program_kerja.create');
    }

    public function store(ProgramKerjaRequest $request)
    {
        ProgramKerja::create($request->validated());
        return redirect()->route('program-kerja.index')->with('success', 'Program kerja berhasil ditambahkan.');
    }

    public function edit(ProgramKerja $programKerja)
    {
        return view('program_kerja.edit', compact('programKerja'));
    }

    public function update(ProgramKerjaRequest $request, ProgramKerja $programKerja)
    {
        $programKerja->update($request->validated());
        return redirect()->route('program-kerja.index')->with('success', 'Program kerja diperbarui.');
    }

    public function destroy(ProgramKerja $programKerja)
    {
        $programKerja->delete();
        return redirect()->route('program-kerja.index')->with('success', 'Program kerja dihapus.');
    }
}
