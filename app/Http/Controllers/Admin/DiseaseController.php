<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Disease;
use Illuminate\Http\Request;

class DiseaseController extends Controller
{
    public function index()
    {
        $diseases = Disease::latest()->get();
        return view('admin.diseases.index', compact('diseases'));
    }

    public function create()
    {
        return view('admin.diseases.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'plant_type' => 'required',
            'description' => 'required',
            'solution' => 'required',
        ]);

        Disease::create($request->all());
        return redirect()->route('admin.diseases.index')->with('success', 'Data Penyakit berhasil ditambahkan.');
    }

    public function edit(Disease $disease)
    {
        return view('admin.diseases.edit', compact('disease'));
    }

    public function update(Request $request, Disease $disease)
    {
        $request->validate([
            'name' => 'required',
            'plant_type' => 'required',
            'description' => 'required',
            'solution' => 'required',
        ]);

        $disease->update($request->all());
        return redirect()->route('admin.diseases.index')->with('success', 'Data Penyakit berhasil diperbarui.');
    }

    public function destroy(Disease $disease)
    {
        $disease->delete();
        return redirect()->route('admin.diseases.index')->with('success', 'Data Penyakit berhasil dihapus.');
    }
}