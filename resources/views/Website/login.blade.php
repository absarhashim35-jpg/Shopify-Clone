<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Spotify</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link href="{{ asset('Website_Assets/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Website_Assets/css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body>
   

<div class="login-wrapper d-flex flex-column align-items-center">

  <div class="brand-mark">
    <span class="kk-brand-icon"
            ><i class="fa-solid fa-wave-square"></i
          ></span>
  </div>

  <h1 class="welcome-title">Welcome back</h1>

  @if ($errors->any())
    <div class="alert alert-danger w-100" role="alert">
      {{ $errors->first() }}
    </div>
  @endif

  <form class="login-form w-100" action="{{ route('login.attempt') }}" method="POST">
    @csrf

    <label for="email" class="form-label email-label">Email</label>
    <input type="email" class="form-control email-input" id="email" name="email" value="{{ old('email') }}" placeholder="" required autofocus>

    <label for="password" class="form-label email-label mt-3">Password</label>
    <input type="password" class="form-control email-input" id="password" name="password" >

    <div class="form-check mt-2">
      <input class="form-check-input" type="checkbox" id="remember" name="remember">
      <label class="form-check-label" for="remember">Remember me</label>
    </div>

    <button type="submit" class="btn continue-btn w-100 mt-3">Continue</button>

  </form>

  <div class="signup-row">
    <span>Don't have an account?</span>
  </div>
  <a href="signup.html" class="signup-link">Sign up</a>

</div>

</body>
</html>