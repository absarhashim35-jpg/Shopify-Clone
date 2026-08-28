<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report a Problem - Kalakar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet" />
    <link href="{{ asset('Website_Assets/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Website_Assets/css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>

<body>
    <div class="container pt-4">
        <h5 class="kw-breadcrumb-title">
            <a href="{{ route('home') }}">Home</a>
            <span class="kw-breadcrumb-sep">></span>
            <span class="kw-breadcrumb-current">Report a Problem</span>
        </h5>
    </div>
    <section class="container py-5">
        <div class="kw-report-card mx-auto">
            <h1 class="kw-title text-start mb-2" style="font-size: 1.9rem;">Report a Problem</h1>
            <p class="kw-subtitle text-start mx-0 mb-4">Something isn't working? Let us know and we'll help.</p>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('report.problem.submit') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="kw-form-label">Problem Type</label>
                    <select name="problem_type" class="kw-form-control" required>
                        <option selected disabled value="">Select an issue...</option>
                        <option value="Playback issue">Playback issue</option>
                        <option value="Account & billing">Account &amp; billing</option>
                        <option value="Playlist issue">Playlist issue</option>
                        <option value="App crash or bug">App crash or bug</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="row mb-3">
                    <div class="col-12 col-md-6 mb-3 mb-md-0">
                        <label class="kw-form-label">Name</label>
                        <input type="text" name="name" class="kw-form-control" placeholder="Your Name"
                            value="{{ old('name', Auth::check() ? Auth::user()->fullname : '') }}" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="kw-form-label">Email</label>
                        <input type="email" name="email" class="kw-form-control" placeholder="your@email.com"
                            value="{{ old('email', Auth::check() ? Auth::user()->email : '') }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="kw-form-label">Problem Description</label>
                    <textarea name="description" class="kw-form-control" rows="5" placeholder="Please describe the issue in detail..."
                        required>{{ old('description') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="kw-form-label">Attach Screenshot</label>
                    <div class="kw-dropzone" id="kwDropzone">
                        <i class="fa-regular fa-image"></i>
                        <div>Drag and drop or click to upload</div>
                        <div class="kw-drop-sub" id="kwFileName">JPG, PNG up to 5MB</div>
                        <input type="file" name="screenshot" id="kwFileInput" class="d-none"
                            accept="image/jpeg,image/png">
                    </div>
                </div>

                <button type="submit" class="kw-btn-primary w-100 justify-content-center">
                    Submit Report <i class="fa-solid fa-paper-plane"></i>
                </button>

                <p class="text-center text-white-50 small mt-4 mb-0">
                    Need urgent help? Visit our <a href="{{ route('help.center') }}" style="color: var(--primary);">Help
                        Center</a> or <a href="{{ route('support') }}" style="color: var(--primary);">contact
                        support</a>.
                </p>
            </form>
        </div>
    </section>

    <script>
        const kwDropzone = document.getElementById('kwDropzone');
        const kwFileInput = document.getElementById('kwFileInput');
        const kwFileName = document.getElementById('kwFileName');

        kwDropzone.addEventListener('click', () => kwFileInput.click());

        kwFileInput.addEventListener('change', () => {
            if (kwFileInput.files.length > 0) {
                kwFileName.textContent = kwFileInput.files[0].name;
            }
        });

        kwDropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            kwDropzone.classList.add('dragover');
        });

        kwDropzone.addEventListener('dragleave', () => {
            kwDropzone.classList.remove('dragover');
        });

        kwDropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            kwDropzone.classList.remove('dragover');
            if (e.dataTransfer.files.length > 0) {
                kwFileInput.files = e.dataTransfer.files;
                kwFileName.textContent = e.dataTransfer.files[0].name;
            }
        });
    </script>

    <footer class="kk-footer">
        <div class="container-fluid kk-footer-top">
            <div class="row gy-4">
                <div class="col-12 col-lg-3 kk-footer-brand">
                    <a href="#" class="kk-brand">
                        <span class="kk-brand-icon"><i class="fa-solid fa-wave-square"></i></span>
                        <span class="kk-brand-text">Kalakar<small>Feel Every Beat</small></span>
                    </a>
                    <p>
                        Your ultimate destination for music and videos. Discover, play and
                        feel every beat.
                    </p>
                    <div class="kk-social">
                        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3 kk-footer-col">
                    <h4>Support</h4>
                    <ul>
                        <li>
                            <a href="{{ route('help.center') }}">Help Center</a>
                        </li>

                        <li>
                            <a href="{{ route('terms') }}">Terms &amp; Conditions</a>
                        </li>

                        <li>
                            <a href="{{ route('privacy.policy') }}">Privacy Policy</a>
                        </li>

                        <li>
                            <a href="{{ route('faq') }}">FAQ</a>
                        </li>

                        <li>
                            <a href="{{ route('report.problem') }}">Report a Problem</a>
                        </li>
                    </ul>
                </div>

                <div class="col-12 col-sm-6 col-lg-3 kk-footer-col">
                    <h4>Let's Connect</h4>
                    <ul class="kk-contact">
                        <li><i class="fa-solid fa-envelope"></i>support@kalakar.com</li>
                        <li><i class="fa-solid fa-phone"></i>+1 234 567 8900</li>
                        <li><i class="fa-solid fa-location-dot"></i>New York, USA</li>
                    </ul>
                </div>
                <div class="col-12 col-sm-6 col-lg-3 col-xl-3 kk-footer-col">
                    <h4>Subscribe to our newsletter</h4>
                    <p>
                        Get the latest updates, new releases and exclusive content
                        delivered to your inbox.
                    </p>
                    <form class="kk-newsletter" id="newsletterForm">
                        <input type="email" placeholder="Enter your email" required aria-label="Email address" />
                        <button type="submit">Subscribe</button>
                    </form>
                    <p class="kk-newsletter-msg" id="newsletterMsg"></p>
                </div>
            </div>
        </div>

        <div class="kk-footer-bottom">
            <p>&copy; 2026 Kalakar. All Rights Reserved.</p>
            <p>Made with for music lovers</p>
        </div>
    </footer>

</body>

</html>
