<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign up - Kalakar</title>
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

  <h1 class="welcome-title">Sign up to<br>start listening</h1>

  <form action="{{ route('signup.email.store')}}" method="POST" class="login-form w-100">
    @csrf
    <label for="email" class="form-label email-label">Email address</label>
    <input type="email" class="form-control email-input"    value="{{ old('email') }}" name="email" id="email" placeholder="name@domain.com">

<button type="submit" class="btn continue-btn w-100 mt-3">Next</button>
</form>
  <div class="signup-row">
    <span>Already have an account?</span>
  </div>

  <a href="{{route('website_login')}}" class="signup-link">Log in</a>
     <p class="legal-text py-3">
            This site is protected by reCAPTCHA and the Google
            <a href="{{route('privacy.policy')}}">Privacy Policy</a> and
            <a href="{{route('terms')}}">Terms of Service</a> apply.
          </p>

</div>

</body>
</html>