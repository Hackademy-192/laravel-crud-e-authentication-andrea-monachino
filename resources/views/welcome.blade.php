<x-layout title="Home">

    <header class="container-fluid hero d-flex align-items-center">
        <div class="row w-100 justify-content-center">
            <div class="col-12 col-md-8 text-center bg-white bg-opacity-75 rounded p-4">
                <h1 class="display-3 fw-bold">Il <span class="brand-accent">Taccuino</span></h1>
                <p class="fs-5 mb-0">Notizie scritte da chi le vive: registrati e pubblica il tuo articolo.</p>
            </div>
        </div>
    </header>

    <main class="container my-5">
        @if (session('status'))
            <div class="alert alert-info">
                {{ session('status') }}
            </div>
        @endif

        <h2 class="mb-4">Ultimi articoli</h2>
        <section class="row g-4">
            @forelse ($articles as $article)
                <article class="col-12 col-md-4">
                    <x-article-card :article="$article" />
                </article>
            @empty
                <article class="col-12 text-center">
                    <p class="fs-5">Non ci sono ancora articoli.</p>
                    <a href="{{ route('article_create') }}" class="btn btn-dark">Scrivi il primo</a>
                </article>
            @endforelse
        </section>
    </main>

</x-layout>
