@extends('dashboard.layout.main')
@section('content')
    <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom"
          >
            {{-- <h1 class="h2">Welcome back, {{ auth()->user()->name }}</h1> --}}
            <h1 class="h2">My posts</h1>
          </div>

          @if (session()->has('success'))
              
          <div class="alert alert-success">
              {{ session('success') }}
            </div>
            @endif

          <div class="table-responsive small">
            <a href="/dashboard/posts/create" class="btn btn-primary mb-3">Tambah data</a>
            <table class="table table-striped table-sm">
              <thead>
                <tr>
                  <th scope="col">#</th>
                  <th scope="col">Title</th>
                  <th scope="col">Kategori</th>
                  <th scope="col">Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($posts as $post)
                    
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $post->title }}</td>
                    <td>{{ $post->kategori->name }}</td>
                    <td> <a class="btn btn-success" href="/dashboard/posts/{{ $post->id }}">show</a></td>
                    <td> <a class="btn btn-primary" href="/dashboard/posts/{{ $post->slug }}/edit">edit</a>
                    
                    </td>
                    <td>
                        <form action="/dashboard/posts/{{ $post->slug }}" method="post">
                    @method('delete')
                    @csrf
                    <button class="btn btn-danger" onclick="return confirm('kamu yakin hapus?')">hapus</button>
                    </form>
                    </td>
                    {{-- <td> <a class="btn btn-danger" href="">hapus</a></td> --}}
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
@endsection