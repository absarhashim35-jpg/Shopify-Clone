<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up - Kalakar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet" />
    <link href="{{ asset('Website_Assets/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Website_Assets/css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>

<body>

    <style>
        .progress-fill {
            width: 75%;
        }
    </style>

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

            <p class="step-label">Step 3 of 4</p>

            <h1 class="step-title">How can we reach you?</h1>

            <form action="{{ route('signup.contact.store') }}" method="POST" class="step-form">

                @csrf

                <label for="phone" class="form-label field-label">
                    Phone Number
                </label>

                <p class="field-hint">
                    We'll use this to keep your account secure
                </p>

                <input type="text" name="phone"
                    class="form-control text-input @error('phone') is-invalid @enderror" id="phone"
                    value="{{ old('phone') }}" required>

                @error('phone')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror

                <label for="address" class="form-label field-label section-spacing">
                    Address
                </label>

                <p class="field-hint">
                    Your current residential address
                </p>

                <input type="text" name="address"
                    class="form-control text-input @error('address') is-invalid @enderror" id="address"
                    value="{{ old('address') }}" required>

                @error('address')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror

                <button type="submit" class="btn continue-btn w-100 mt-3">
                    Next
                </button>

                <p class="legal-text py-3">
                    This site is protected by reCAPTCHA and the Google
                    <a href="{{ route('privacy.policy') }}">Privacy Policy</a> and
                    <a href="{{ route('terms') }}">Terms of Service</a> apply.
                </p>

            </form>

        </div>

    </div>

</body>

</html>