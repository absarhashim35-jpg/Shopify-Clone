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

<section class="kw-hero">
  <div class="container">
 <div class="mb-3">
       <h5 class="kw-breadcrumb-title">
           <a href="{{ route('home') }}">Home</a>
           <span class="kw-breadcrumb-sep">></span>
           <span class="kw-breadcrumb-current">Privacy Policy</span>
       </h5>
    </div>
    <h1 class="kw-title">Frequently Asked <span class="accent">Questions</span></h1>
    <p class="kw-subtitle">Everything you need to know about Kalakar. Can't find the answer you're looking for? Reach out to our support team.</p>
    <div class="kw-search kw-search-light">
      <i class="fa-solid fa-magnifying-glass"></i>
      <input type="text" placeholder="Search FAQ...">
    </div>
  </div>
</section>

<section class="container pb-5">
  <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
    <button class="kw-filter-pill active" type="button">All</button>
    <button class="kw-filter-pill" type="button">Account</button>
    <button class="kw-filter-pill" type="button">Music</button>
    <button class="kw-filter-pill" type="button">Videos</button>
    <button class="kw-filter-pill" type="button">Playlists</button>
    <button class="kw-filter-pill" type="button">Technical</button>
  </div>

  <div class="accordion kw-accordion mx-auto"  id="faqAccordion">

    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
          How do I create a Kalakar account?
        </button>
      </h2>
      <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Tap the profile icon in the top right corner and select Sign Up. Enter your email address, choose a password, and follow the on-screen steps to finish setting up your account.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
          How do I play a song?
        </button>
      </h2>
      <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Browse to any track from the Music tab and tap the play button on the cover art, or select a track from a playlist to start playback instantly.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
          How do I create a playlist?
        </button>
      </h2>
      <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Go to your Library, tap New Playlist, give it a name, and start adding songs from your favorite artists or albums.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
          How do I add songs to my playlist?
        </button>
      </h2>
      <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Open the song's menu and choose Add to Playlist, then pick the playlist you want it saved to. You can also drag tracks directly from the queue.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
          Can I control the volume?
        </button>
      </h2>
      <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Yes. Use the volume slider in the playback bar at the bottom of the screen, or your device's physical volume controls.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
          How does repeat work?
        </button>
      </h2>
      <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Tap the repeat icon once to loop your whole queue, and tap it again to repeat only the current track.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
          How does the next song feature work?
        </button>
      </h2>
      <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Kalakar automatically queues a related track once your current song ends, based on the artist, genre, and your listening history.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq8">
          How do I report a problem?
        </button>
      </h2>
      <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Visit the Report Problem page from the footer, describe the issue, and attach a screenshot if you have one. Our team will follow up by email.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq9">
          How do I change my profile?
        </button>
      </h2>
      <div id="faq9" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Open your profile icon, select Settings, then Edit Profile to update your name, photo, and bio.
        </div>
      </div>
    </div>

    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq10">
          Is Kalakar available on mobile?
        </button>
      </h2>
      <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Yes, Kalakar is available for iOS and Android, with the same library, playlists, and account synced across every device.
        </div>
      </div>
    </div>

  </div>

  <div class="kw-cta-card d-flex flex-wrap align-items-center justify-content-between gap-3 mx-auto mt-5" >
    <div>
      <h4>Still need help?</h4>
      <p>Our support team is available 24/7 to assist you.</p>
    </div>
    <a href="{{route('report.problem')}}" class="kw-btn-primary"><i class="fa-regular fa-envelope"></i> Contact Support</a>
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
