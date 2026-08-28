<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Help Center - Kalakar</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link href="{{ asset('Website_Assets/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Website_Assets/css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body>
<div class="container pt-4">
   <h5 class="kw-breadcrumb-title">
       <a href="{{ route('home') }}">Home</a>
       <span class="kw-breadcrumb-sep">></span>
       <span class="kw-breadcrumb-current">Help Center</span>
   </h5>
</div>
<section class="kw-hero">
  <div class="container">
    <h1 class="kw-title">How can we help?</h1>
    <p class="kw-subtitle">Find answers, guides and solutions for your Kalakar experience.</p>
    <div class="kw-search">
      <i class="fa-solid fa-magnifying-glass"></i>
      <input type="text" placeholder="Search the Help Center...">
    </div>
  </div>
</section>

<section class="container pb-4">
  <h2 class="kw-section-title mb-4">Popular Topics</h2>
  <hr class="mb-4" style="border-color: var(--border); opacity: 1;">

  <div class="row g-4 mb-5">
    <div class="col-12 col-md-6 col-lg-4">
      <div class="kw-topic-card">
        <div class="kw-topic-icon"><i class="fa-regular fa-user"></i></div>
        <h3>Account &amp; Profile</h3>
        <p>Manage your details, password, and preferences.</p>
      </div>
    </div>
    <div class="col-12 col-md-6 col-lg-4">
      <div class="kw-topic-card">
        <div class="kw-topic-icon"><i class="fa-solid fa-play"></i></div>
        <h3>Music &amp; Playback</h3>
        <p>Audio quality, offline listening, and player issues.</p>
      </div>
    </div>
    <div class="col-12 col-md-6 col-lg-4">
      <div class="kw-topic-card">
        <div class="kw-topic-icon"><i class="fa-solid fa-list"></i></div>
        <h3>Playlists</h3>
        <p>Creating, sharing, and collaborating on mixes.</p>
      </div>
    </div>
    <div class="col-12 col-md-6 col-lg-4">
      <div class="kw-topic-card">
        <div class="kw-topic-icon"><i class="fa-solid fa-video"></i></div>
        <h3>Videos</h3>
        <p>Exclusive content, immersive viewing, and formats.</p>
      </div>
    </div>
    <div class="col-12 col-md-6 col-lg-4">
      <div class="kw-topic-card">
        <div class="kw-topic-icon"><i class="fa-regular fa-credit-card"></i></div>
        <h3>Subscriptions</h3>
        <p>Billing, upgrades, cancellations, and premium features.</p>
      </div>
    </div>
    <div class="col-12 col-md-6 col-lg-4">
      <div class="kw-topic-card">
        <div class="kw-topic-icon"><i class="fa-solid fa-shield-halved"></i></div>
        <h3>Privacy &amp; Security</h3>
        <p>Data protection, privacy settings, and reporting.</p>
      </div>
    </div>
  </div>

  <h2 class="kw-section-title text-center mb-4">Frequently Asked Questions</h2>

  <div class="accordion kw-accordion kw-faq-preview mx-auto mb-5" style="max-width: 780px;" id="helpAccordion">

    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#h1">
          How do I cancel my Premium subscription?
        </button>
      </h2>
      <div id="h1" class="accordion-collapse collapse show" data-bs-parent="#helpAccordion">
        <div class="accordion-body">
          You can cancel your Premium subscription anytime from your Account settings. Go to Profile &gt; Settings &gt; Subscription and select Cancel Plan.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#h2">
          Why is my music stopping unexpectedly?
        </button>
      </h2>
      <div id="h2" class="accordion-collapse collapse show" data-bs-parent="#helpAccordion">
        <div class="accordion-body">
          This can happen due to network instability or if your account is being used on another device. Ensure you have a stable connection and only one active stream.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#h3">
          How do I download music for offline listening?
        </button>
      </h2>
      <div id="h3" class="accordion-collapse collapse show" data-bs-parent="#helpAccordion">
        <div class="accordion-body">
          Premium users can download songs, albums, or playlists. Simply navigate to the content you want to save and tap the download icon.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#h4">
          Can I recover a deleted playlist?
        </button>
      </h2>
      <div id="h4" class="accordion-collapse collapse show" data-bs-parent="#helpAccordion">
        <div class="accordion-body">
          Yes! Go to your Account page on the web, navigate to the Recover Playlists section on the left menu, find the playlist, and restore it in one tap.
        </div>
      </div>
    </div>

  </div>

  <div class="text-center pb-5">
    <p class="text-white-50 mb-3">Still need help?</p>
    <a href="{{route('report.problem')}}" class="kw-btn-pill">Contact Support</a>
  </div>
</section>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
