@extends('layout.main')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">
      @if (session()->has('success'))
          
      <div class="alert alert-success">
        {{ session('success') }}

      </div>
      @endif
      @if (session()->has('login error'))
          
      <div class="alert alert-danger">
        {{ session('login error') }}

      </div>
      @endif
  <main class="form-signin w-100 m-auto">
      <h1 class="h3 mb-3 fw-normal text-center">Please login</h1>
      <form action="/login" method="post">
        @csrf
        <div class="form-floating ">
          <input
          name="email"
            type="email"
            class="form-control  @error('name') is-invalid @enderror"
            id="floatingInput"
            placeholder="name@example.com"
            autofocus
            required
            value="{{ old('email') }}"
          />
          <label for="floatingInput">Email address</label>
          @error('email')
          <div class="invalid-feedback">
            {{ $message }}
          </div>
          @enderror
        </div>
        <div class="form-floating">
          <input
          name="password"
            type="password"
            class="form-control"
            id="floatingPassword"
            placeholder="Password"
            required
          />
          <label for="floatingPassword">Password</label>
        </div>
        
        <button class="btn btn-primary w-100 py-2" type="submit">
         login
        </button>
      </form>
      <small class="d-block text-center mt-3">Not registered? <a href="/register">Register Now!</a></small>
    </main>
    </div>
</div>
   
@endsection