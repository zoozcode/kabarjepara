@extends('layout.main')
@section('content')

<div class="container">
        <div class="row justify-content-center mb-5">
                <div class="col-md-8">
                        <h2 class="mb-3">{{ $post->title }}</h2>

        <p>By. <a href="/posts?author={{ $post->author->name }}" class="text-decoration-none">{{ $post->author->name }}</a> in <a href="/post?kategori={{ $post->kategori->slug }}" class="text-decoration-none">{{ $post->kategori->name }}</a></p>
       
      <div style="max-height: 350px; overflow:hidden;">

               <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top mt-3" alt="..." class="img-fluid mt-3">
       </div>
        <article class="my-3">

                {!! $post->body !!}
        </article>


        <a href="/posts" class="d-block mt-3">Back to posts</a>
                </div>
        </div>
</div>

    
@endsection