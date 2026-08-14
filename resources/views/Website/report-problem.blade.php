<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Report a Problem - Kalakar</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link href="{{ asset('Website_Assets/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Website_Assets/css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body>

<section class="container py-5">
  <div class="kw-report-card mx-auto" style="max-width: 640px;">
    <h1 class="kw-title text-start mb-2" style="font-size: 1.9rem;">Report a Problem</h1>
    <p class="kw-subtitle text-start mx-0 mb-4">Something isn't working? Let us know and we'll help.</p>

    <form>
      <div class="mb-3">
        <label class="kw-form-label">Problem Type</label>
        <select class="kw-form-control">
          <option selected disabled>Select an issue...</option>
          <option>Playback issue</option>
          <option>Account &amp; billing</option>
          <option>Playlist issue</option>
          <option>App crash or bug</option>
          <option>Other</option>
        </select>
      </div>

      <div class="row mb-3">
        <div class="col-12 col-md-6 mb-3 mb-md-0">
          <label class="kw-form-label">Name</label>
          <input type="text" class="kw-form-control" placeholder="Your Name">
        </div>
        <div class="col-12 col-md-6">
          <label class="kw-form-label">Email</label>
          <input type="email" class="kw-form-control" placeholder="your@email.com">
        </div>
      </div>

      <div class="mb-3">
        <label class="kw-form-label">Problem Description</label>
        <textarea class="kw-form-control" rows="5" placeholder="Please describe the issue in detail..."></textarea>
      </div>

      <div class="mb-4">
        <label class="kw-form-label">Attach Screenshot</label>
        <div class="kw-dropzone">
          <i class="fa-regular fa-image"></i>
          <div>Drag and drop or click to upload</div>
          <div class="kw-drop-sub">JPG, PNG up to 5MB</div>
          <input type="file" class="d-none">
        </div>
      </div>

      <button type="submit" class="kw-btn-primary w-100 justify-content-center">
        Submit Report <i class="fa-solid fa-paper-plane"></i>
      </button>

      <p class="text-center text-white-50 small mt-4 mb-0">
        Need urgent help? Visit our <a href="help-center.html" style="color: var(--primary);">Help Center</a> or <a href="support.html" style="color: var(--primary);">contact support</a>.
      </p>
    </form>
  </div>
</section>

</body>
</html>
