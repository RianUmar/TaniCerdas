<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EducationArticle;
use Illuminate\Http\Request;

class EducationArticleController extends Controller
{
    public function index()
    {
        $articles = EducationArticle::latest()->get();
        return view('admin.education.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.education.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required',
            'category' => 'required',
            'summary'  => 'required',
            'content'  => 'required',
        ]);
        EducationArticle::create($request->all());
        return redirect()->route('admin.education.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(EducationArticle $education)
    {
        return view('admin.education.edit', compact('education'));
    }

    public function update(Request $request, EducationArticle $education)
    {
        $request->validate([
            'title'    => 'required',
            'category' => 'required',
            'summary'  => 'required',
            'content'  => 'required',
        ]);
        $education->update($request->all());
        return redirect()->route('admin.education.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(EducationArticle $education)
    {
        $education->delete();
        return redirect()->route('admin.education.index')->with('success', 'Artikel berhasil dihapus.');
    }
}
