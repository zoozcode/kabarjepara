@extends('layout.main')
@section('content')
<h1 class="mb-5">Post kategories</h1>

  <div class="container">
    <div class="row">
      @foreach ($kategories as $kategori)
          
      
      <div class="col-md-4">
        <a href="/posts?kategori={{ $kategori->slug }}">
        <div class="card bg-dark text-white">
  <img src="/img/boy.jpg" class="card-img" alt="...">
  <div class="card-img-overlay d-flex p-0 align-items-center">
    <h5 class="card-title text-center flex-fill p-4 fs-3">{{ $kategori->name }}</h5>
  </div>
</div>
</a>
      </div>
      @endforeach
    </div>
  </div>
@endsection