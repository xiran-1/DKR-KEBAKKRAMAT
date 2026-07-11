<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keuangan;
use App\Http\Requests\KeuanganRequest;

class KeuanganController extends Controller
{
    public function index()
    {
        $keuangans = Keuangan::latest()->get();
        return view('keuangan.index', compact('keuangans'));
    }

    public function create()
    {
        return view('keuangan.create');
    }

    public function store(KeuanganRequest $request)
    {
        Keuangan::create($request->validated());
        return redirect()->route('keuangan.index')->with('success', 'Transaksi ditambahkan.');
    }

    public function edit(Keuangan $keuangan)
    {
        return view('keuangan.edit', compact('keuangan'));
    }

    public function update(KeuanganRequest $request, Keuangan $keuangan)
    {
        $keuangan->update($request->validated());
        return redirect()->route('keuangan.index')->with('success', 'Transaksi diperbarui.');
    }

    public function destroy(Keuangan $keuangan)
    {
        $keuangan->delete();
        return redirect()->route('keuangan.index')->with('success', 'Transaksi dihapus.');
    }
}
