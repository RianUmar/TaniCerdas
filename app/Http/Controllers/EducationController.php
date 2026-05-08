<?php

namespace App\Http\Controllers;

use App\Models\EducationArticle;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index(Request $request)
    {
        $query = EducationArticle::latest();
        if ($request->category) {
            $query->where('category', $request->category);
        }
        $articles = $query->get();
        $categories = EducationArticle::distinct()->pluck('category');
        return view('education.index', compact('articles', 'categories'));
    }

    public function show(EducationArticle $article)
    {
        return view('education.show', compact('article'));
    }
}
