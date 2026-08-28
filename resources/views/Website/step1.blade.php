<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sign up - Kalakar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet" />
    <link href="{{ asset('Website_Assets/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Website_Assets/css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
  <style>
        .progress-fill {
            width: 25%;
        }
    </style>
<body>
    <div class="step-wrapper d-flex flex-column align-items-center">
        <div class="brand-mark">
            <span class="kk-brand-icon"><i class="fa-solid fa-wave-square"></i></span>
        </div>

        <div class="progress-track w-100">
            <div class="progress-fill"></div>
        </div>

        <div class="step-body w-100">
            <a href="{{route('signup')}}" class="back-link">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--text-secondary)"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </a>

            <p class="step-label">Step 1 of 3</p>
            <h1 class="step-title">Create a password</h1>

            <form action="{{ route('signup.password.store') }}" method="POST" class="step-form">
                @csrf
                <label for="password" class="form-label password-label">Password</label>
                <div class="password-field">
                    <input type="password" name="password" class="form-control password-input" id="password"
                        placeholder="" />

                    <button type="button" class="toggle-password" id="togglePassword" aria-label="Show password">
                        <svg id="eyeIcon" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="var(--text-secondary)" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path
                                d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.62 21.62 0 0 1 5.06-6.06M9.9 4.24A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8a21.62 21.62 0 0 1-3.22 4.44">
                            </path>
                            <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <div class="text-danger">
                        {{ $message }}
                    </div>
                @enderror
                <p class="rules-title">Your password must contain at least</p>
                <ul class="rules-list">
                    <li id="ruleLetter"><span class="rule-dot"></span>1 letter</li>
                    <li id="ruleSpecial">
                        <span class="rule-dot"></span>1 number or special character
                        (example: # ? ! &amp;)
                    </li>
                    <li id="ruleLength"><span class="rule-dot"></span>8 characters</li>
                </ul>
                <button type="submit" class="btn continue-btn w-100 mt-3">Next</button>
                <p class="legal-text py-3">
                    This site is protected by reCAPTCHA and the Google
                    <a href="{{ route('privacy.policy') }}">Privacy Policy</a> and
                    <a href="{{ route('terms') }}">Terms of Service</a> apply.
                </p>

            </form>
        </div>
    </div>

    <script>
        const password = document.getElementById("password");
        const toggleBtn = document.getElementById("togglePassword");
        const eyeIcon = document.getElementById("eyeIcon");
        const ruleLetter = document.getElementById("ruleLetter");
        const ruleSpecial = document.getElementById("ruleSpecial");
        const ruleLength = document.getElementById("ruleLength");

        toggleBtn.addEventListener("click", function() {
            const isHidden = password.type === "password";
            password.type = isHidden ? "text" : "password";
            eyeIcon.innerHTML = isHidden ?
                '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>' :
                '<path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.62 21.62 0 0 1 5.06-6.06M9.9 4.24A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8a21.62 21.62 0 0 1-3.22 4.44"></path><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
        });

        password.addEventListener("input", function() {
            const val = password.value;
            ruleLetter.classList.toggle("valid", /[a-zA-Z]/.test(val));
            ruleSpecial.classList.toggle("valid", /[0-9!@#$%^&*?]/.test(val));
            ruleLength.classList.toggle("valid", val.length >= 8);
        });
    </script>
</body>

</html>
