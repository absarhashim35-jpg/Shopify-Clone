<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Kalakar</title>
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



 <form class="login-form w-100" action="{{ route('website_login.store') }}" method="POST">
    @csrf

    <label for="email" class="form-label email-label">
        Email
    </label>

    <input
        type="email"
        class="form-control email-input @error('email') is-invalid @enderror"
        id="email"
        name="email"
        value="{{ old('email') }}"
        required
        autofocus
    >

    @error('email')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
    @enderror


    <label for="password" class="form-label email-label mt-3">
        Password
    </label>

   <div class="position-relative">
    <input
        type="password"
        class="form-control email-input @error('password') is-invalid @enderror"
        id="password"
        name="password"
        required
    >

    <button
        type="button"
        id="togglePassword"
        class="password-toggle"
        aria-label="Show password"
    >
      <i class="fa-solid fa-eye-slash"></i>
    </button>
</div>

    @error('password')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
    @enderror


    <div class="form-check mt-2">
        <input
            class="form-check-input"
            type="checkbox"
            id="remember"
            name="remember"
            value="1"
        >

        <label class="form-check-label" for="remember">
            Remember me
        </label>
    </div>

    <button type="submit" class="btn continue-btn w-100 mt-3">
        Continue
    </button>

</form>

  <div class="signup-row">
    <span>Don't have an account?</span>
  </div>
  <a href="{{route('signup')}}" class="signup-link">Sign up</a>

</div>
<script>
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    togglePassword.addEventListener('click', function () {

        const isPassword = password.type === 'password';

        password.type = isPassword ? 'text' : 'password';

        this.innerHTML = isPassword
            ? '<i class="fa-solid fa-eye"></i>'
            : '<i class="fa-solid fa-eye-slash"></i>';

        this.setAttribute(
            'aria-label',
            isPassword ? 'Hide password' : 'Show password'
        );
    });
</script>
</body>
</html>