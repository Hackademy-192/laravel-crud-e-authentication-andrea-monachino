<x-layout title="Profilo utente">

    <main class="container my-5">
        <section class="row g-4">
            <article class="col-12 col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ Auth::user()->name }}</h5>
                        <p class="card-text">{{ Auth::user()->email }}</p>
                        <p class="card-text">
                            <span class="fw-bold">Articoli pubblicati:</span>
                            {{ Auth::user()->articles->count() }}
                        </p>
                        <form action="{{ route('user_delete') }}" method="POST" onsubmit="return confirm('Vuoi davvero eliminare il tuo account? I tuoi articoli resteranno pubblicati senza autore.')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger">
                                <i class="bi bi-trash3 me-1"></i> Elimina account
                            </button>
                        </form>
                    </div>
                </div>
            </article>
            <article class="col-12 col-md-8">
                <h2 class="fs-4">I tuoi articoli</h2>
                <ul class="list-group">
                    @forelse (Auth::user()->articles()->latest()->get() as $article)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="{{ route('article_show', compact('article')) }}">{{ $article->title }}</a>
                            <a href="{{ route('article_edit', compact('article')) }}" class="btn btn-sm btn-outline-warning">Modifica</a>
                        </li>
                    @empty
                        <li class="list-group-item">Non hai ancora pubblicato articoli.</li>
                    @endforelse
                </ul>
            </article>
        </section>
    </main>

</x-layout>
