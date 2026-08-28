<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up - Kalakar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="{{ asset('Website_Assets/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Website_Assets/css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>


<style>
    .progress-fill {
        width: 99.66%;
    }
</style>

<body>

    <div class="step-wrapper d-flex flex-column align-items-center">

        <div class="brand-mark">
            <span class="kk-brand-icon">
                <i class="fa-solid fa-wave-square"></i>
            </span>
        </div>

        <div class="progress-track w-100">
            <div class="progress-fill"></div>
        </div>

        <div class="step-body w-100">

            <a href="{{ route('signup.profile') }}" class="back-link">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--text-secondary)"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </a>

            <p class="step-label">Step 3 of 3</p>

            <h1 class="step-title">Terms &amp; Conditions</h1>

            <form action="{{ route('signup.register') }}" method="POST" class="step-form">

                @csrf

                <label class="option-card">
                    <input class="form-check-input" type="checkbox" name="marketing_messages" value="1">

                    <span>
                        I would prefer not to receive marketing messages from Spotify
                    </span>
                </label>

                <label class="option-card">
                    <input class="form-check-input" type="checkbox" name="marketing_data" value="1">

                    <span>
                        Share my registration data with Spotify's content providers for marketing purposes.
                    </span>
                </label>

                <p class="legal-line strong">
                    Spotify is a personalised service.
                </p>

                <p class="legal-line">
                    By clicking on sign-up, you agree to Spotify's
                    <a href="{{ route('terms') }}">
                        Terms and Conditions of Use
                    </a>.
                </p>

                <p class="legal-line">
                    By clicking on sign-up, you confirm that you have read how we process your personal data in our
                    <a href="{{ route('privacy.policy') }}">
                        Privacy Policy
                    </a>.
                </p>

                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" name="terms" id="terms" value="1"
                        required>

                    <label class="form-check-label" for="terms">
                        I agree to the Terms and Conditions and Privacy Policy.
                    </label>
                </div>

                @error('terms')
                    <div class="text-danger mt-2">
                        {{ $message }}
                    </div>
                @enderror

                <button type="submit" class="btn continue-btn w-100 mt-4">
                    Sign up
                </button>

            </form>

            <p class="legal-text py-3">
                This site is protected by reCAPTCHA and the Google
                <a href="{{ route('privacy.policy') }}">
                    Privacy Policy
                </a>
                and
                <a href="{{ route('terms') }}">
                    Terms of Service
                </a>
                apply.
            </p>

        </div>

    </div>

</body>

</html>
