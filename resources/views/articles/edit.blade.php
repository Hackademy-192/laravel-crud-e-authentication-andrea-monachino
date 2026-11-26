<x-layout title="Modifica articolo">

    <main class="container">
        <section class="mt-4 row justify-content-center">
            <article class="col-12 text-center">
                <h1>Modifica articolo</h1>
            </article>
            <article class="col-12 col-md-6">
                <form action="{{ route('article_update', compact('article')) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo</label>
                        <input name="title" type="text" class="form-control @error('title') is-invalid @enderror" id="title" value="{{ old('title', $article->title) }}">
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Categoria</label>
                        <input name="category" type="text" class="form-control @error('category') is-invalid @enderror" id="category" value="{{ old('category', $article->category) }}">
                        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Seleziona i tag</label>
                        <div class="row">
                            @foreach ($tags as $tag)
                                <div class="col-6 col-md-4 mb-2">
                                    <div class="form-check">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="tags[]"
                                            value="{{ $tag->id }}"
                                            id="tag-{{ $tag->id }}"
                                            @checked(in_array($tag->id, old('tags', $article->tags->pluck('id')->all())))
                                        >
                                        <label class="form-check-label" for="tag-{{ $tag->id }}">
                                            {{ $tag->name }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="content" class="form-label">Contenuto</label>
                        <textarea class="form-control @error('content') is-invalid @enderror" name="content" id="content" cols="30" rows="10">{{ old('content', $article->content) }}</textarea>
                        @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="img" class="form-label">Nuova immagine (facoltativa)</label>
                        <input type="file" accept="image/*" class="form-control @error('img') is-invalid @enderror" id="img" name="img">
                        @error('img') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <img class="img-fluid update-img mt-3" src="{{ $article->imageUrl() }}" alt="{{ $article->title }}">
                    </div>
                    <button type="submit" class="mb-4 btn btn-primary">Salva le modifiche</button>
                </form>
            </article>
        </section>
    </main>

</x-layout>
