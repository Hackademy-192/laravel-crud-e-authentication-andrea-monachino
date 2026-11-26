<x-layout title="Scrivi un articolo">

    <main class="container">
        <section class="mt-4 row justify-content-center">
            <article class="col-12 text-center">
                <h1>Scrivi il tuo articolo</h1>
            </article>
            <article class="col-12 col-md-6">
                <form action="{{ route('article_store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo</label>
                        <input name="title" type="text" class="form-control @error('title') is-invalid @enderror" id="title" value="{{ old('title') }}">
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Categoria</label>
                        <input name="category" type="text" class="form-control @error('category') is-invalid @enderror" id="category" value="{{ old('category') }}">
                        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="content" class="form-label">Contenuto</label>
                        <textarea class="form-control @error('content') is-invalid @enderror" name="content" id="content" cols="30" rows="10">{{ old('content') }}</textarea>
                        @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="tags" class="form-label">Seleziona i tag</label>
                        <select name="tags[]" id="tags" class="form-select" multiple>
                            @foreach ($tags as $tag)
                                <option value="{{ $tag->id }}" @selected(in_array($tag->id, old('tags', [])))>
                                    {{ $tag->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">
                            Puoi selezionare più tag tenendo premuto CTRL (Cmd su Mac)
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="img" class="form-label">Immagine (facoltativa)</label>
                        <input type="file" accept="image/*" class="form-control @error('img') is-invalid @enderror" id="img" name="img">
                        @error('img') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="mb-4 btn btn-primary">Invia il tuo articolo</button>
                </form>
            </article>
        </section>
    </main>

</x-layout>
