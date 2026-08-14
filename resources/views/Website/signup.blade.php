<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign up - Spotify</title>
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

  <form class="login-form w-100">
    <label for="email" class="form-label email-label">Email address</label>
    <input type="email" class="form-control email-input" id="email" placeholder="name@domain.com">

    <a href="{{ route('step1') }}" class="btn continue-btn w-100">Next</a>

    <div class="divider-row">
      <span>or</span>
    </div>

    <button type="button" class="btn social-btn w-100">
      <span class="social-icon">
        <svg width="18" height="18" viewBox="0 0 18 18">
          <path fill="#4285F4" d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844a4.14 4.14 0 0 1-1.796 2.716v2.259h2.908c1.702-1.567 2.684-3.875 2.684-6.615z"/>
          <path fill="#34A853" d="M9 18c2.43 0 4.467-.806 5.956-2.184l-2.908-2.259c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332A8.997 8.997 0 0 0 9 18z"/>
          <path fill="#FBBC05" d="M3.964 10.706A5.41 5.41 0 0 1 3.682 9c0-.593.102-1.17.282-1.706V4.962H.957A8.996 8.996 0 0 0 0 9c0 1.452.348 2.827.957 4.038l3.007-2.332z"/>
          <path fill="#EA4335" d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0A8.997 8.997 0 0 0 .957 4.962L3.964 7.294C4.672 5.167 6.656 3.58 9 3.58z"/>
        </svg>
      </span>
      <span class="social-text">Sign up with Google</span>
    </button>
  </form>


  <div class="signup-row">
    <span>Already have an account?</span>
  </div>

  <a href="login.html" class="signup-link">Log in</a>
     <p class="legal-text py-3">
            This site is protected by reCAPTCHA and the Google
            <a href="privacy-policy.html">Privacy Policy</a> and
            <a href="terms.html">Terms of Service</a> apply.
          </p>

</div>

</body>
</html>