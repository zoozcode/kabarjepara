@extends('dashboard.layout.main')
@section('content')
    <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom"
          >
            {{-- <h1 class="h2">Welcome back, {{ auth()->user()->name }}</h1> --}}
            <h1 class="h2">Post Kategories</h1>
          </div>

          @if (session()->has('success'))
              
          <div class="alert alert-success">
              {{ session('success') }}
            </div>
            @endif

          <div class="table-responsive col-lg-6">
            <a href="/dashboard/kategories/create" class="btn btn-primary mb-3">Tambah data</a>
            <table class="table table-striped table-sm">
              <thead>
                <tr>
                  <th scope="col">#</th>
                  <th scope="col">Kategori name</th>
                  <th scope="col">Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($kategories as $kat)
                    
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $kat->name }}</td>
                    <td> <a class="btn btn-success" href="/dashboard/kategories/{{ $kat->id }}">show</a></td>
                    <td> <a class="btn btn-primary" href="/dashboard/kategories/{{ $kat->slug }}/edit">edit</a>
                    
                    </td>
                    <td>
                        <form action="/dashboard/kategories/{{ $kat->slug }}" method="post">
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