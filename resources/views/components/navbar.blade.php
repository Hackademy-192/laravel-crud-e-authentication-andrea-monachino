<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="{{ route('homepage') }}">Il <span class="brand-accent">Taccuino</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Apri il menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" aria-current="page" href="{{ route('homepage') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('articles_index') }}">Tutti gli articoli</a></li>
        @auth
          <li class="nav-item"><a class="nav-link" href="{{ route('article_create') }}">Crea il tuo articolo</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('user_profile') }}">Profilo utente</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Benvenuto {{ Auth::user()->name }}
            </a>
            <ul class="dropdown-menu">
              <li>
                <form action="{{ route('logout') }}" method="POST">
                  @csrf
                  <button type="submit" class="dropdown-item">Esci</button>
                </form>
              </li>
            </ul>
          </li>
        @else
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Benvenuto ospite
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('register') }}">Registrati</a></li>
              <li><a class="dropdown-item" href="{{ route('login') }}">Accedi</a></li>
            </ul>
          </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>
