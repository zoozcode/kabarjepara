@extends('layout.main')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-5">
  <main class="form-register w-100 m-auto">
      <h1 class="h3 mb-3 fw-normal text-center">Registation Form</h1>
      <form action="/register" method="post">
        @csrf
        <div class="form-floating">
          <input
          name="name"
            type="name"
            class="form-control rounded-top @error('name') is-invalid @enderror"
            id="name"
            placeholder="name"
            required
            value="{{ old('name') }}"
          />
          <label for="name">Name</label>
          @error('name')
          <div id="validationServerUsernameFeedback" class="invalid-feedback">
       {{$message}}
      </div>
      @enderror
        </div>
        <div class="form-floating">
          <input
          name="username"
            type="username"
            class="form-control"
            id="username"
            placeholder="username"
            required
             value="{{ old('username') }}"
          />
          <label for="username">username</label>
           @error('username')
          <div id="validationServerUsernameFeedback" class="invalid-feedback">
       {{$message}}
      </div>
      @enderror
        </div>
        <div class="form-floating">
          <input
          name="email"
            type="email"
            class="form-control"
            id="floatingInput"
            placeholder="name@example.com"
            required
             value="{{ old('email') }}"
          />
          <label for="floatingInput">Email address</label>
           @error('email')
          <div id="validationServerUsernameFeedback" class="invalid-feedback">
       {{$message}}
      </div>
      @enderror
        </div>
        <div class="form-floating">
          <input
          name="password"
            type="password"
            class="form-control rounded-bottom"
            id="floatingPassword"
            placeholder="Password"
            required
          />
          <label for="floatingPassword">Password</label>
           @error('password')
          <div id="validationServerUsernameFeedback" class="invalid-feedback">
       {{$message}}
      </div>
      @enderror
        </div>
        
        <button class="btn btn-primary w-100 py-2 mt-3" type="submit">
         Register
        </button>
      </form>
      <small class="d-block text-center mt-3">Already registered? <a href="/login">login</a></small>
    </main>
    </div>
</div>
   
@endsection