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
            width: 50%;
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

            <a href="{{ route('signup.password') }}" class="back-link">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--text-secondary)"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </a>

            <p class="step-label">Step 2 of 3</p>

            <h1 class="step-title">Tell us about yourself</h1>

            <form action="{{ route('signup.profile.store') }}" method="POST" class="step-form">

                @csrf

                <label for="name" class="form-label field-label">
                    Name
                </label>

                <p class="field-hint">
                    This name will appear on your profile
                </p>

                <input type="text" name="fullname"
                    class="form-control text-input @error('fullname') is-invalid @enderror" id="name"
                    value="{{ old('fullname') }}" required>

                @error('fullname')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror

                <label class="form-label field-label section-spacing">
                    Date of birth
                </label>

                <p class="field-hint">
                    Why do we need your date of birth?
                    <a href="#">Learn more</a>.
                </p>

                <div class="dob-row">

                    <input name="day" type="text"
                        class="form-control text-input dob-input @error('day') is-invalid @enderror" placeholder="dd"
                        maxlength="2" value="{{ old('day') }}" required>

                    <select name="month" class="form-select month-select @error('month') is-invalid @enderror"
                        required>
                        <option value="" disabled {{ old('month') ? '' : 'selected' }}>
                            Month
                        </option>
                        <option value="01" {{ old('month') == '01' ? 'selected' : '' }}>January</option>
                        <option value="02" {{ old('month') == '02' ? 'selected' : '' }}>February</option>
                        <option value="03" {{ old('month') == '03' ? 'selected' : '' }}>March</option>
                        <option value="04" {{ old('month') == '04' ? 'selected' : '' }}>April</option>
                        <option value="05" {{ old('month') == '05' ? 'selected' : '' }}>May</option>
                        <option value="06" {{ old('month') == '06' ? 'selected' : '' }}>June</option>
                        <option value="07" {{ old('month') == '07' ? 'selected' : '' }}>July</option>
                        <option value="08" {{ old('month') == '08' ? 'selected' : '' }}>August</option>
                        <option value="09" {{ old('month') == '09' ? 'selected' : '' }}>September</option>
                        <option value="10" {{ old('month') == '10' ? 'selected' : '' }}>October</option>
                        <option value="11" {{ old('month') == '11' ? 'selected' : '' }}>November</option>
                        <option value="12" {{ old('month') == '12' ? 'selected' : '' }}>December</option>
                    </select>

                    <input name="year" type="text"
                        class="form-control text-input dob-input @error('year') is-invalid @enderror" placeholder="yyyy"
                        maxlength="4" value="{{ old('year') }}" required>

                </div>

                @error('day')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror

                @error('month')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror

                @error('year')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror

                <label class="form-label field-label section-spacing">
                    Gender
                </label>

                <p class="field-hint">
                    We use your gender to help personalize our content recommendations and ads for you.
                </p>

                <div class="gender-row">

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" id="man" value="Man"
                            {{ old('gender') == 'Man' ? 'checked' : '' }} required>

                        <label class="form-check-label" for="man">
                            Man
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" id="woman" value="Woman"
                            {{ old('gender') == 'Woman' ? 'checked' : '' }}>

                        <label class="form-check-label" for="woman">
                            Woman
                        </label>
                    </div>

                </div>

                <div class="form-check">

                    <input class="form-check-input" type="radio" name="gender" id="prefer"
                        value="Prefer not to say" {{ old('gender') == 'Prefer not to say' ? 'checked' : '' }}>

                    <label class="form-check-label" for="prefer">
                        Prefer not to say
                    </label>

                </div>

                @error('gender')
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
