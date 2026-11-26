<div class="card h-100">
    <img src="{{ $article->imageUrl() }}" class="card-img-top" alt="{{ $article->title }}">
    <div class="card-body d-flex flex-column">
        <p class="text-uppercase small text-secondary mb-1">{{ $article->category }}</p>
        <h5 class="card-title">{{ $article->title }}</h5>
        <p class="small text-secondary">di {{ $article->user?->name ?? 'utente eliminato' }}</p>
        <a href="{{ route('article_show', compact('article')) }}" class="btn btn-dark mt-auto">Leggi l'articolo</a>
    </div>
</div>
