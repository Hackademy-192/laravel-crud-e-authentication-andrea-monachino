<?php

namespace App\Http\Controllers;

use App\Models\Article;

class PublicController extends Controller
{
    public function homepage()
    {
        $articles = Article::with('user')->latest()->take(3)->get();

        return view('welcome', compact('articles'));
    }
}
