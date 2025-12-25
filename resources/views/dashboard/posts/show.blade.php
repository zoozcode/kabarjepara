@extends('dashboard.layout.main')
@section('content')
 <div class="container">
        <div class="row my-5">
                <div class="col-lg-8">
                        <h2 class="mb-3">{{ $post->title }}</h2>

        <a href="/dashboard/posts" class="btn btn-success">Back to my posts</a>
        <a href="/dashboard/posts/{{ $post->slug }}/edit" class="btn btn-primary">edit</a>
        {{-- <a href="" class="btn btn-danger">hapus</a> --}}
         <form action="/dashboard/posts/{{ $post->slug }}" method="post">
                    @method('delete')
                    @csrf
                    <button class="btn btn-danger mt-2" onclick="return confirm('kamu yakin hapus?')">hapus</button>
                    </form>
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