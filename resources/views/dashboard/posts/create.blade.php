@extends('dashboard.layout.main')
@section('content')
    <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom"
          >
            {{-- <h1 class="h2">Welcome back, {{ auth()->user()->name }}</h1> --}}
            <h1 class="h2">Tambah My posts</h1>
          </div>
<div class="col-lg-8">
<form action="/dashboard/posts" method="post" enctype="multipart/form-data">
    @csrf
        <div class="mb-3">
            <label for="title" class="form-label">title</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" autofocus value="{{ old('title') }}">
            @error('title')
             <div class="invalid-feedback">
                {{ $message }}
                </div>   
            @enderror
        </div>
        <div class="mb-3">
            <label for="slug" class="form-label">slug</label>
            <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug') }}">
             @error('slug')
             <div class="invalid-feedback">
                {{ $message }}
                </div>   
            @enderror
        </div>
        <div class="mb-3">
        <label for="kategori" class="form-label">kategori</label>
         <select class="form-select " name="kategori_id">
       @foreach ($kategories as $kategori)
            
        <option value="{{ $kategori->id }}">{{ $kategori->name }}</option>
        @endforeach
        </select>
</div>
<div class="mb-3">
    <label for="">gambar</label>
   
    <input type="file" class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image" onchange="previewImage()">
    <div class="my-2">
    <img id="img-preview" class="img-fluid d-none" style="max-width: 300px;">
</div>
    @error('image')
             <div class="invalid-feedback">
                {{ $message }}
                </div>   
            @enderror
</div>
 <div class="mb-3">
            <label for="body" class="form-label">body</label>
            <input type="text" class="form-control @error('body') is-invalid @enderror" id="body" name="body">
             @error('body')
             <div class="invalid-feedback">
                {{ $message }}
                </div>   
            @enderror
        </div>
 
  <button type="submit" class="btn btn-success">Tambah</button>
</form>
</div>
<script>
function previewImage() {
    const input = document.getElementById('image');
    const preview = document.getElementById('img-preview');

    preview.classList.remove('d-none');
    preview.src = URL.createObjectURL(input.files[0]);
}
</script>


@endsection