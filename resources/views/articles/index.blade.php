<x-layout title="Tutti gli articoli">

    <main class="container">
        <section class="row g-4">
            <article class="col-12 text-center mt-4">
                <h1 class="display-1">Tutti gli articoli</h1>
                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif
                @if (session('delete_message'))
                    <div class="alert alert-danger">
                        {{ session('delete_message') }}
                    </div>
                @endif
            </article>

            @forelse ($articles as $article)
                <article class="col-12 col-md-3">
                    <x-article-card :article="$article" />
                </article>
            @empty
                <article class="col-12 text-center">
                    <h2>Nessun articolo caricato</h2>
                </article>
            @endforelse
        </section>
    </main>

</x-layout>
