 <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
  <div class="container">
    <a class="navbar-brand" href="/">WPU blog</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link {{ ($active === "home") ? 'active' : '' }}" href="/">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ ($active === "about") ? 'active' : '' }}" href="/about">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ ($active === "posts") ? 'active' : '' }}" href="/posts">Posts</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ ($active === "kategories") ? 'active' : '' }}" href="/kategories">Kategories</a>
        </li>
      </ul>
      
      
      @auth
      <li class="nav-item dropdown ms-auto list-style-none">
          <a class="nav-link dropdown-toggle text-light" href="#" id="navbarScrollingDropdown" role="button" data-bs-toggle="dropdown">
            Welcome back, {{ auth()->user()->name }}
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarScrollingDropdown">
            <li><a class="dropdown-item" href="/dashboard">My dashboard</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form action="logout" method="post">
                @csrf
                <button type="submit" class="dropdown-item">logout</button>
              </form>
              {{-- <a class="dropdown-item" href="logout">logout</a></li> --}}
          </ul>
        </li>
          @else
          <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a href="/login" class="nav-link {{ ($active === "login") ? 'active' : '' }} "> <i class="bi bi-box-arrow-in-right"></i> login</a>
        </li>
        </ul>
        @endauth
    </div>
  </div>
</nav>
