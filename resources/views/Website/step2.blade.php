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
<style>


.step-wrapper {
  max-width: 440px;
  margin: 0 auto;
  padding: 56px 24px 48px;
}

.brand-mark {
  display: flex;
  justify-content: center;
  margin-bottom: 28px;
}

.progress-track {
  height: 2px;
  background: var(--border);
  border-radius: var(--radius-pill);
  margin-bottom: 32px;
  overflow: hidden;
}

.progress-fill {
  width: 66.66%;
  height: 100%;
  background: var(--primary);
}

.step-body {
  text-align: left;
}

.back-link {
  display: inline-flex;
  align-items: center;
  margin-bottom: 20px;
  text-decoration: none;
}

.step-label {
  color: var(--text-secondary);
  font-size: 0.9rem;
  margin-bottom: 4px;
}

.step-title {
  font-weight: 700;
  font-size: 1.6rem;
  margin-bottom: 28px;
}

.field-label {
  font-weight: 600;
  font-size: 0.85rem;
  color: var(--text);
  margin-bottom: 4px;
}

.field-hint {
  color: var(--text-secondary);
  font-size: 0.82rem;
  margin-bottom: 10px;
  line-height: 1.4;
}

.field-hint a {
  color: var(--text-secondary);
  text-decoration: underline;
}

.section-spacing {
  margin-top: 28px;
}

.text-input,
.month-select {
  background: var(--bg);
  border: 1px solid var(--text-secondary);
  border-radius: var(--radius-sm);
  color: var(--text);
  padding: 14px 16px;
  font-size: 0.95rem;
  width: 100%;
  transition: border-color 0.2s var(--ease);
}

.text-input:focus,
.month-select:focus {
  background: var(--bg);
  border-color: var(--text);
  color: var(--text);
  box-shadow: none;
  outline: none;
}

.text-input::placeholder {
  color: var(--text-muted);
}

.dob-row {
  display: flex;
  gap: 12px;
}

.dob-input {
  flex: 0 0 25%;
  text-align: left;
}

.month-select {
  flex: 1;
  font-weight: 600;
  appearance: none;
  background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23bdbdbd' viewBox='0 0 16 16'><path d='M4 6l4 4 4-4'/></svg>");
  background-repeat: no-repeat;
  background-position: right 14px center;
  padding-right: 36px;
}

.gender-row {
  display: flex;
  gap: 32px;
  margin-bottom: 6px;
}

.form-check {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 10px;
}

.form-check-input {
  width: 18px;
  height: 18px;
  background-color: var(--bg);
  border: 1px solid var(--text-secondary);
  margin-top: 0;
}

.form-check-input:checked {
  background-color: var(--primary);
  border-color: var(--primary);
}

.form-check-input:focus {
  box-shadow: none;
  border-color: var(--text);
}

.form-check-label {
  font-weight: 600;
  font-size: 0.92rem;
  color: var(--text);
}

.next-btn {
  background: var(--primary);
  color: #060606;
  font-weight: 700;
  font-size: 1rem;
  border: none;
  border-radius: var(--radius-pill);
  padding: 14px 0;
  margin-top: 28px;
  margin-bottom: 20px;
  transition: transform 0.15s var(--ease), background 0.2s var(--ease), box-shadow 0.2s var(--ease);
}

.next-btn:hover {
  background: var(--primary-dim);
  transform: scale(1.02);
  box-shadow: 0 8px 24px var(--primary-glow);
  color: #060606;
}

.legal-text {
  text-align: center;
  color: var(--text-muted);
  font-size: 0.78rem;
  line-height: 1.5;
}

.legal-text a {
  color: var(--text-muted);
  text-decoration: underline;
}

@media (max-width: 480px) {
  .step-title {
    font-size: 1.4rem;
  }

  .step-wrapper {
    padding: 44px 20px 40px;
  }

  .dob-row {
    gap: 8px;
  }

  .gender-row {
    gap: 20px;
  }
}
</style>
<div class="step-wrapper d-flex flex-column align-items-center">

 <div class="brand-mark">
    <span class="kk-brand-icon"
            ><i class="fa-solid fa-wave-square"></i
          ></span>
  </div>

  <div class="progress-track w-100">
    <div class="progress-fill"></div>
  </div>

  <div class="step-body w-100">
    <a href="step1.html" class="back-link">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--text-secondary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
    </a>

    <p class="step-label">Step 2 of 3</p>
    <h1 class="step-title">Tell us about yourself</h1>

    <form class="step-form">

      <label for="name" class="form-label field-label">Name</label>
      <p class="field-hint">This name will appear on your profile</p>
      <input type="text" class="form-control text-input" id="name">

      <label class="form-label field-label section-spacing">Date of birth</label>
      <p class="field-hint">Why do we need your date of birth? <a href="#">Learn more</a>.</p>
      <div class="dob-row">
        <input type="text" class="form-control text-input dob-input" placeholder="dd" maxlength="2">
        <select class="form-select month-select">
          <option selected disabled>Month</option>
          <option>January</option>
          <option>February</option>
          <option>March</option>
          <option>April</option>
          <option>May</option>
          <option>June</option>
          <option>July</option>
          <option>August</option>
          <option>September</option>
          <option>October</option>
          <option>November</option>
          <option>December</option>
        </select>
        <input type="text" class="form-control text-input dob-input" placeholder="yyyy" maxlength="4">
      </div>

      <label class="form-label field-label section-spacing">Gender</label>
      <p class="field-hint">We use your gender to help personalize our content recommendations and ads for you.</p>

      <div class="gender-row">
        <div class="form-check">
          <input class="form-check-input" type="radio" name="gender" id="man">
          <label class="form-check-label" for="man">Man</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="gender" id="woman">
          <label class="form-check-label" for="woman">Woman</label>
        </div>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="gender" id="prefer">
        <label class="form-check-label" for="prefer">Prefer not to say</label>
      </div>

      <a href="{{ route('step3') }}" class="btn next-btn w-100">Next</a>

      <p class="legal-text">
        This site is protected by reCAPTCHA and the Google
        <a href="#">Privacy Policy</a> and <a href="#">Terms of Service</a> apply.
      </p>
    </form>
  </div>

</div>

</body>
</html>