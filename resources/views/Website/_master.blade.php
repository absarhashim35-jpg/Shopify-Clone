<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kalakar — Feel Every Beat | Music & Video Streaming</title>
    <meta name="description"
        content="Kalakar is a premium music and video streaming platform. Discover trending songs, videos, albums and artists, and feel every beat." />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet" />
    <link href="{{ asset('Website_Assets/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Website_Assets/css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/plyr/3.8.4/plyr.css" />
</head>

<body class="kk-player-open">
    {{-- <header class="kk-navbar" id="kkNavbar">
        <div class="kk-navbar-inner">
            <a href="#" class="kk-brand">
                <span class="kk-brand-icon"><i class="fa-solid fa-wave-square"></i></span>
                <span class="kk-brand-text">Kalakar<small>Feel Every Beat</small></span>
            </a>

            <form class="kk-search" role="search" id="kkSearchForm">
                <input type="search" class="kk-search-input" placeholder="Search for songs, artists, albums, videos..."
                    aria-label="Search" />
                <button type="submit" class="kk-search-btn" aria-label="Search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>

            <button class="kk-search-toggle" id="kkSearchToggle" aria-label="Toggle search">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>

            <div class="dropdown kk-user">
                <button class="kk-user-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="https://images.pexels.com/photos/15259642/pexels-photo-15259642.jpeg?auto=compress&cs=tinysrgb&w=120&h=120&fit=crop&dpr=2"
                        alt="User avatar" class="kk-avatar" />
                </button>
                <ul class="dropdown-menu dropdown-menu-end kk-dropdown">
                    <li>
                        <a class="dropdown-item" href="#"><i class="fa-solid fa-user"></i>Your Profile</a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#"><i class="fa-solid fa-heart"></i>Liked Songs</a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#"><i class="fa-solid fa-clock-rotate-left"></i>Recently
                            Played</a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#"><i class="fa-solid fa-gear"></i>Settings</a>
                    </li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li>
                        <a class="dropdown-item" href="#"><i class="fa-solid fa-right-from-bracket"></i>Log
                            Out</a>
                    </li>
                </ul>
            </div>
        </div>
        <form class="kk-search kk-search-mobile" id="kkSearchMobile">
            <input type="search" class="kk-search-input" placeholder="Search for songs, artists, albums, videos..."
                aria-label="Search" />
            <button type="submit" class="kk-search-btn" aria-label="Search">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>
    </header> --}}
    <header class="kk-navbar" id="kkNavbar">
        <div class="kk-navbar-inner">
            <a href="#" class="kk-brand">
                <span class="kk-brand-icon"><i class="fa-solid fa-wave-square"></i></span>
                <span class="kk-brand-text">Kalakar<small>Feel Every Beat</small></span>
            </a>

            <form class="kk-search" role="search" id="kkSearchForm">
                <input type="search" class="kk-search-input" placeholder="Search for songs, artists, albums, videos..."
                    aria-label="Search" />
                <button type="submit" class="kk-search-btn" aria-label="Search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>

            <button class="kk-search-toggle" id="kkSearchToggle" aria-label="Toggle search">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>

            <div class="kk-auth-buttons">
                <a href="{{ route('login') }}" class="kk-login-btn">
                    Login
                </a>

                <a href="{{ route('signup') }}" class="kk-signup-btn">
                    Sign Up
                </a>
            </div>
        </div>
        <form class="kk-search kk-search-mobile" id="kkSearchMobile">
            <input type="search" class="kk-search-input" placeholder="Search for songs, artists, albums, videos..."
                aria-label="Search" />
            <button type="submit" class="kk-search-btn" aria-label="Search">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>
    </header>
    @yield('body')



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

    <script src="Assets/bootstrap/bootstrap.min.js"></script>

    <div class="kk-player-bar" id="kk_Player_Bar">
        <div class="kk-player-progress-track" id="kkBarProgressTrack">
            <div class="kk-player-progress-fill" id="kkBarProgressFill"></div>
        </div>

        <div class="kk-player-track">
            <div class="kk-player-thumb"
                style="background-image: url('{{ asset('Website_Assets/Images/1_album.png') }}');"></div>
            <div class="kk-player-track-info">
                <p class="kk-player-title">Kesariya</p>
                <p class="kk-player-artist">Arijit Singh · Song</p>
            </div>
        </div>

        <div class="kk-player-center">
            <div class="kk-player-controls">
                <button aria-label="Shuffle">
                    <i class="fa-solid fa-shuffle"></i>
                </button>
                <button aria-label="Previous">
                    <i class="fa-solid fa-backward-step"></i>
                </button>
                <button class="kk-player-play" aria-label="Play or pause">
                    <i class="fa-solid fa-play"></i>
                </button>
                <button aria-label="Next">
                    <i class="fa-solid fa-forward-step"></i>
                </button>
                <button class="kk-player-repeat" aria-label="Repeat">
                    <i class="fa-solid fa-repeat"></i>
                </button>
            </div>
            <div class="kk-player-timeline">
                <span class="kk-player-time" id="currentTime">0:00</span>

                <div class="kk-player-seek" id="kkSeek">
                    <div class="kk-player-seek-fill" id="kkSeekFill"></div>
                </div>

                <span class="kk-player-time" id="duration">0:00</span>
            </div>
            <audio id="kkAudio" src="{{ asset('Dashboard_Assets/music/Saari_Duniya_Jalaa_Denge_1786602383.mp3') }}" preload="metadata">
            </audio>
        </div>

        <div class="kk-player-right">
            <button aria-label="Toggle now playing panel">
                <i class="fa-solid fa-list"></i>
            </button>
            <div class="kk-player-volume">
                <i id="volumeIcon" class="fa-solid fa-volume-high"></i>
                <div class="kk-player-volume-track" id="volumeTrack">
                    <div class="kk-player-volume-fill" id="volumeFill"></div>
                </div>
            </div>
            <button aria-label="Expand" id="kkExpandBtn">
                <i class="fa-solid fa-up-right-and-down-left-from-center"></i>
            </button>
        </div>
    </div>

<div class="kk-now-playing-panel" id="kk_Now_Playing_Panel">

    <button class="kk-panel-close" id="Close">
        <i class="fa-solid fa-xmark"></i>
    </button>

    <div class="kk-video-preview">

        <video
            id="kkVideoPlayer"
            class="kk-video-element"
            playsinline
            preload="metadata"
        >
            <source id="kkVideoSource" src="{{ asset('Dashboard_Assets/video/Papa_Meri_Jaan_1786605525.mp4')}}" type="video/mp4">
        </video>

        <div class="kk-video-overlay" id="kkVideoOverlay">
            <button id="kkVideoPlayBtn">
                <i class="fa-solid fa-play"></i>
            </button>
        </div>

    </div>

    <div class="kk-now-playing-info">

        <span class="kk-media-label">
            <i class="fa-solid fa-video"></i>
            Now Playing Video
        </span>

        <h2 id="kkVideoTitle">Video Title</h2>

        <p id="kkVideoArtist">Artist Name</p>

    </div>

    <div class="kk-video-controls">

        <button id="kkVideoPrev">
            <i class="fa-solid fa-backward-step"></i>
        </button>

        <button class="kk-video-main-play" id="kkVideoMainPlay">
            <i class="fa-solid fa-play"></i>
        </button>

        <button id="kkVideoNext">
            <i class="fa-solid fa-forward-step"></i>
        </button>

    </div>

    <div class="kk-video-progress">

        <span id="kkVideoCurrentTime">0:00</span>

        <div class="kk-video-seek" id="kkVideoSeek">
            <div id="kkVideoSeekFill"></div>
        </div>

        <span id="kkVideoDuration">0:00</span>

    </div>

</div>

    <aside class="kk-nowplaying-panel" id="kk_Now_Playing_Panel">
        <div class="kk-nowplaying-head">
            <h4>Now Playing</h4>
            <button id="Close" class="kk-nowplaying-close" aria-label="Close now playing">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="kk-nowplaying-art"
            style="background-image: url('{{ asset('Website_Assets/Images/1_album.png') }}');"></div>
        <h3 class="kk-nowplaying-title">Kesariya</h3>
        <p class="kk-nowplaying-artist">Arijit Singh</p>
        <hr class="kk-nowplaying-divider" />

        <div class="kk-about-artist">
            <p class="kk-nowplaying-sub">About the artist</p>
            <div class="kk-about-artist-avatar" style="
            background-image: url('{{ asset('Website_Assets/Images/arjit_singh.webp') }}');
          ">
            </div>
            <h5 class="kk-about-artist-name">
                Arijit Singh
                <i class="fa-solid fa-circle-check kk-verified-badge"></i>
            </h5>
            <p class="kk-about-artist-listeners">767,555 monthly listeners</p>
            <p class="kk-about-artist-bio">
                Arijit is an Artist who is making music because of his love towards
                the Art &amp; he writes raw reality in the most crude, impactful and
                real way possible. He has many...
            </p>
        </div>
    </aside>

    <div class="kk-npf-overlay" id="kk_NowPlaying_Full">
        <div class="kk-npf-topbar">
            <h4 class="kk-npf-topbar-title" id="kkNpfTitle">Kesariya</h4>
            <div class="kk-npf-topbar-actions">
                <button aria-label="Pin">
                    <i class="fa-solid fa-thumbtack"></i>
                </button>
                <button aria-label="Connect to a device">
                    <i class="fa-solid fa-mobile-screen-button"></i>
                </button>
                <button aria-label="More options">
                    <i class="fa-solid fa-ellipsis"></i>
                </button>
                <button aria-label="Minimize" id="kkNpfMinimize">
                    <i class="fa-solid fa-down-left-and-up-right-to-center"></i>
                </button>
            </div>
        </div>

        <div class="kk-npf-scroll">
            <div class="kk-npf-hero">
                <div class="kk-npf-art" id="kkNpfArt"
                    style="background-image: url('{{ asset('Website_Assets/Images/1_album.png') }}');"></div>
            </div>

            <div class="kk-npf-panels">
                <div class="kk-npf-panel kk-npf-about">
                    <h5>About the artist</h5>
                    <div class="kk-about-artist-avatar" id="kkNpfArtistAvatar"
                        style="background-image: url('{{ asset('Website_Assets/Images/arjit_singh.webp') }}');">
                    </div>
                    <h6 class="kk-about-artist-name" id="kkNpfArtistName">
                        Arijit Singh
                        <i class="fa-solid fa-circle-check kk-verified-badge"></i>
                    </h6>
                    <p class="kk-about-artist-listeners" id="kkNpfListeners">
                        767,555 monthly listeners
                    </p>
                    <p class="kk-about-artist-bio" id="kkNpfBio">
                        Arijit is an Artist who is making music because of his love
                        towards the Art &amp; he writes raw reality in the most crude,
                        impactful and real way possible. He has many...
                    </p>
                    <button class="kk-about-artist-follow kk-npf-follow-btn">
                        Follow
                    </button>
                </div>

                <div class="kk-npf-col">
                    <div class="kk-npf-panel kk-npf-credits">
                        <div class="kk-npf-panel-head">
                            <h5>Credits</h5>
                            <a href="#">Show all</a>
                        </div>
                        <div class="kk-npf-credit-row">
                            <div>
                                <strong id="kkNpfCreditMainName">Arijit Singh</strong>
                                <span>Main Artist</span>
                            </div>
                            <button class="kk-about-artist-follow kk-npf-follow-btn">
                                Follow
                            </button>
                        </div>
                        <div class="kk-npf-credit-row">
                            <div>
                                <strong>Studio One</strong>
                                <span>Composer &middot; Lyricist</span>
                            </div>
                            <button class="kk-about-artist-follow kk-npf-follow-btn">
                                Follow
                            </button>
                        </div>
                        <div class="kk-npf-credit-row">
                            <div>
                                <strong>Kalakar Sound</strong>
                                <span>Producer</span>
                            </div>
                            <button class="kk-about-artist-follow kk-npf-follow-btn">
                                Follow
                            </button>
                        </div>
                    </div>

                    <div class="kk-npf-panel kk-npf-queue">
                        <div class="kk-npf-panel-head">
                            <h5>Next in queue</h5>
                            <a href="#">Open queue</a>
                        </div>
                        <div class="kk-npf-queue-item">
                            <div class="kk-npf-queue-thumb" style="
                    background-image: url(&quot;https://images.pexels.com/photos/36061435/pexels-photo-36061435.jpeg?auto=compress&cs=tinysrgb&w=200&h=200&fit=crop&quot;);
                  ">
                            </div>
                            <div>
                                <strong>Tum Hi Ho</strong>
                                <span>Arijit Singh</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<div class="kk-mini-player" id="kkMiniPlayer">

    <div class="kk-mini-left">
        <img
            src="{{ asset('Website_Assets/Images/albums/animal.jpg') }}"
            alt="Album"
            class="kk-mini-thumbnail"
        >

        <div class="kk-mini-info">
            <div class="kk-mini-title">Papa Meri Jaan</div>
            <div class="kk-mini-artist">Animal</div>
        </div>
    </div>

    <div class="kk-mini-controls">

        <button
            type="button"
            class="kk-mini-btn"
            id="miniPrevBtn"
            aria-label="Previous">
            <i class="fa-solid fa-backward-step"></i>
        </button>

        <button
            type="button"
            class="kk-mini-btn kk-mini-play"
            id="miniPlayBtn"
            aria-label="Play">
            <i class="fa-solid fa-play"></i>
        </button>

        <button
            type="button"
            class="kk-mini-btn"
            id="miniNextBtn"
            aria-label="Next">
            <i class="fa-solid fa-forward-step"></i>
        </button>

        <button
            type="button"
            class="kk-mini-btn kk-mini-full"
            id="miniFullBtn"
            aria-label="Open player">
            <i class="fa-solid fa-up-right-and-down-left-from-center"></i>
        </button>

    </div>

</div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/plyr/3.8.4/plyr.min.js"></script>

    <script src="{{ asset('Website_Assets/js/player.js') }}"></script>

    <script src="{{ asset('Website_Assets/js/main.js') }}"></script>

</body>

</html>