@extends('layouts.app')

@section('title', 'About')

@section('navbar')
    @include('component.navbar')
@endsection

@section('content')
  @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
  @endif

  @if(session('error'))
      <div class="alert alert-danger">
          {{ session('error') }}
      </div>
  @endif

    <div class="login-container">
      <div class="logo-section">
        <img src="{{ asset("image/hai.png")}}" alt="EuyStore Logo" />
      </div>
      <div class="form-section">
        <h2>Login</h2>
        @if($errors->any())
          <div class="alert alert-danger">
            <ul style="margin-bottom: 0;">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

      
        <form action="{{ route('customer.login') }}" method="POST" class="sign-form">
          @csrf
          <input type="text" name="email" placeholder="Email" required />
          <input type="password" name="password" placeholder="Password" required />
          <div class="actions">
              <button class="sign-button" type="submit">Log In</button>
          </div>
          <div class="links">
              <a class="option-forget" href="#">Forget Password?</a>
              <a class="option-sign-up" href="{{ route('registeruser')}}">Sign Up</a>
          </div>
        </form>

      </div>
    </div>
  </div>
@endsection

@section('fotter')
    @include('component.fotter')
@endsection