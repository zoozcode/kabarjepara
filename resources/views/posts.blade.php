@extends('layout.main')
@section('content')
<h2 class="mb-3 text-center">{{ $title }}</h2>

<div class="mb-3 row justify-content-center">
  <div class="col-md-6">
    <form action="/posts">
      @if (request('kategori'))
          <input type="hidden" name="kategori" value="{{ request('kategori') }}">
      @endif
      @if (request('author'))
          <input type="hidden" name="author" value="{{ request('author') }}">
      @endif
      <div class="input-group mb-3">
        <input type="text" class="form-control" placeholder="search" name="search" value="{{ request('search') }}">
        <button type="submit" class="btn btn-danger">search</button>
      </div>
    </form>
  </div>
</div>

@if ($posts->count())

<div class="card mb-3">
  <div style="max-height: 400px; overflow:hidden;">

               <img src="{{ asset('storage/' . $posts[0]->image) }}" class="card-img-top mt-3" alt="..." class="img-fluid mt-3">
       </div>
  <div class="card-body text-center">
    <h3 class="card-title">
      <a href="/posts/{{ $posts[0]->slug }}" class="text-decoration-none text-dark">
        {{ $posts[0]->title }}
      </a>
    </h3>

    <p>
      <small class="text-muted">
        By.
        <a href="/posts?author={{ $posts[0]->author?->name }}"
           class="text-decoration-none">
           {{ $posts[0]->author?->name ?? 'Unknown Author' }}
        </a>
        in
        <a href="/posts?kategori={{ $posts[0]->kategori?->slug }}"
           class="text-decoration-none">
           {{ $posts[0]->kategori?->name ?? 'Uncategorized' }}
        </a>
        {{ $posts[0]->created_at->diffForHumans() }}
      </small>
    </p>

    <p class="card-text">{{ $posts[0]->excert }}</p>
    <a href="/posts/{{ $posts[0]->slug }}" class="text-decoration-none btn btn-primary">
      Read more...
    </a>
  </div>
</div>

<div class="container">
  <div class="row">
    @foreach ($posts->skip(1) as $post)
    <div class="col-md-4 mb-3">
      <div class="card" style="width: 18rem;">
        <div class="position-absolute bg-dark px-3 py-2 text-white">
          <a class="text-white text-decoration-none"
             href="/posts?kategori={{ $post->kategori?->slug }}">
             {{ $post->kategori?->name ?? 'Uncategorized' }}
          </a>
        </div>

         <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top mt-3" alt="..." class="img-fluid mt-3">
        <div class="card-body">
          <h5 class="card-title">{{ $post->title }}</h5>

          <p>
            <small class="text-muted">
              By.
              <a href="/posts?author={{ $post->author?->name }}"
                 class="text-decoration-none">
                 {{ $post->author?->name ?? 'Unknown Author' }}
              </a>
              {{ $post->created_at->diffForHumans() }}
            </small>
          </p>

          <p class="card-text">{{ $post->excert }}</p>
          <a href="/posts/{{ $post->slug }}" class="text-decoration-none btn btn-primary">
            Read more...
          </a>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>

@else
  <p class="text-center fs-4">No post found</p>
@endif

<div class="d-flex justify-content-end">
  {{ $posts->links() }}
</div>
@endsection
