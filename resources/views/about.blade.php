@extends('layout.main')
@section('content')
    <h1>Halaman About</h1>
    <h3>{{ $name }}</h3>
    <p>{{ $email }}</p>
    <img src="img/{{ $image }}" alt="" class="img-thumbnail rounded-circle" width="200">
    
    @endsection