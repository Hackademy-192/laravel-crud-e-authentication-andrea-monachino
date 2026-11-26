<x-layout :title="$article->title">

    <main class="container">
        <section class="row g-4">
            <article class="col-12 text-center mt-4">
                <h1 class="display-1">
                    {{ $article->title }}
                </h1>
            </article>
            <article class="col-12 col-md-6">
                <img src="{{ $article->imageUrl() }}" class="img-fluid w-100 rounded" alt="{{ $article->title }}">
            </article>
            <article class="col-12 col-md-6 d-flex flex-column justify-content-center">
                <p>
                    <span class="fw-bold">Articolo creato da: </span> {{ $article->user?->name ?? 'utente eliminato' }}
                </p>
                <p>
                    <span class="fw-bold">Categoria: </span> {{ $article->category }}
                </p>
                <p>
                    <span class="fw-bold">Tag: </span>
                    @forelse ($article->tags as $tag)
                        #{{ $tag->name }}
                    @empty
                        Nessun tag inserito
                    @endforelse
                </p>
                <p>
                    {{ $article->content }}
                </p>

                @if (Auth::id() === $article->user_id)
                    <div class="d-flex justify-content-around">
                        <a href="{{ route('article_edit', compact('article')) }}" class="btn btn-outline-warning" title="Modifica">
                            <i class="bi bi-pencil-square fs-3"></i>
                        </a>
                        <form action="{{ route('article_destroy', compact('article')) }}" method="POST" onsubmit="return confirm('Vuoi davvero eliminare questo articolo?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger" title="Elimina">
                                <i class="bi bi-trash3 fs-3"></i>
                            </button>
                        </form>
                    </div>
                @endif
            </article>
        </section>
    </main>

</x-layout>
