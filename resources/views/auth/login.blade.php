<x-layout title="Accedi">

    <main class="container">
        <section class="row vh-100 justify-content-center align-items-center">
            <article class="col-12 col-md-6">
                <h1 class="mb-4">Accedi</h1>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" autocomplete="email">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" autocomplete="current-password">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ricordami</label>
                    </div>
                    <p>
                        Non sei registrato? Iscriviti <a href="{{ route('register') }}">qui</a>
                    </p>
                    <button type="submit" class="btn btn-primary">Accedi</button>
                </form>
            </article>
        </section>
    </main>

</x-layout>
