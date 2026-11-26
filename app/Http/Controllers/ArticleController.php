<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use App\Models\Tag;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::with('user')->latest()->get();

        return view('articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tags = Tag::all();

        return view('articles.create', compact('tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ArticleRequest $request)
    {
        $article = Article::create([
            'title' => $request->title,
            'category' => $request->category,
            'content' => $request->content,
            'img' => $request->file('img') ? $request->file('img')->store('articles', 'public') : Article::DEFAULT_IMAGE,
            'user_id' => Auth::id(),
        ]);

        $article->tags()->attach($request->input('tags', []));

        return redirect(route('articles_index'))->with('status', 'Il tuo articolo è stato caricato correttamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        $this->ensureIsAuthor($article);

        $tags = Tag::all();

        return view('articles.edit', compact('article', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ArticleRequest $request, Article $article)
    {
        $this->ensureIsAuthor($article);

        $img = $article->img;

        if ($request->hasFile('img')) {
            $img = $request->file('img')->store('articles', 'public');
            $article->deleteImage();
        }

        $article->update([
            'title' => $request->title,
            'category' => $request->category,
            'content' => $request->content,
            'img' => $img,
        ]);

        $article->tags()->sync($request->input('tags', []));

        return redirect(route('articles_index'))->with('status', 'Il tuo articolo è stato modificato correttamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        $this->ensureIsAuthor($article);

        $article->tags()->detach();
        $article->deleteImage();
        $article->delete();

        return redirect(route('articles_index'))->with('delete_message', 'Il tuo articolo è stato eliminato correttamente');
    }

    /**
     * Solo l'autore può modificare o eliminare il proprio articolo.
     */
    private function ensureIsAuthor(Article $article): void
    {
        abort_unless($article->user_id === Auth::id(), 403, 'Puoi modificare solo i tuoi articoli.');
    }
}
