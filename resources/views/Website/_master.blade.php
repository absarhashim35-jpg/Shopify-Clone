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
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="current-user-id" content="{{ Auth::id() }}"> 
</head>

<body class="kk-player-open">
    <div class="kk-app-scroll" id="kkAppScroll">
        <header class="kk-navbar" id="kkNavbar">
            <div class="kk-navbar-inner">

                <a href="{{ route('home') }}" class="kk-brand">
                    <span class="kk-brand-icon">
                        <i class="fa-solid fa-wave-square"></i>
                    </span>

                    <span class="kk-brand-text">
                        Kalakar
                        <small>Feel Every Beat</small>
                    </span>
                </a>

                <form method="GET" action="{{ route('filter_data') }}" class="kk-search">
                    <input type="text" name="filter" class="kk-search-input"
                        placeholder="Search for songs, artists, albums, videos..." aria-label="Search" />

                    <button type="submit" class="kk-search-btn">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>

                <button class="kk-search-toggle" id="kkSearchToggle" aria-label="Toggle search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>

                @guest

                    <div class="kk-auth-buttons">

                        <a href="{{ route('website_login') }}" class="kk-login-btn">
                            Login
                        </a>

                        <a href="{{ route('signup') }}" class="kk-signup-btn">
                            Sign Up
                        </a>

                    </div>

                @endguest


                @auth

                    <div class="dropdown kk-user">

                        <button class="kk-user-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">

                            <div class="kk-avatar kk-avatar-text">
                                {{ strtoupper(substr(Auth::user()->fullname, 0, 1)) }}
                            </div>

                        </button>

                        <ul class="dropdown-menu dropdown-menu-end kk-dropdown">

                            <li>
                                <a class="dropdown-item" href="{{ route('profile') }}">
                                    <i class="fa-solid fa-user"></i>
                                    Your Profile
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>

                                <form action="{{ route('website.logout') }}" method="POST">
                                    @csrf

                                    <button type="submit" class="dropdown-item">
                                        <i class="fa-solid fa-right-from-bracket"></i>
                                        Log Out
                                    </button>

                                </form>

                            </li>

                        </ul>

                    </div>

                @endauth

            </div>

             <form method="GET" action="{{ route('filter_data') }}" class="kk-search kk-search-mobile" id="kkSearchMobile">
                    <input type="text" name="filter" class="kk-search-input"
                        placeholder="Search for songs, artists, albums, videos..." aria-label="Search" />

                    <button type="submit" class="kk-search-btn">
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
                            <input type="email" placeholder="Enter your email" required
                                aria-label="Email address" />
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
    </div>

    <script src="Assets/bootstrap/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/plyr/3.8.4/plyr.min.js"></script>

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
                <button id="kkPrevBtn" aria-label="Previous">
                    <i class="fa-solid fa-backward-step"></i>
                </button>
                <button class="kk-player-play" aria-label="Play or pause">
                    <i class="fa-solid fa-play"></i>
                </button>
                <button id="kkNextBtn" aria-label="Next">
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
            <audio id="kkAudio" src="" preload="metadata">
            </audio>
        </div>

        <div class="kk-player-right">

            <button id="comment" aria-label="Toggle now playing panel">
                <i class="fa-regular fa-comment"></i>
            </button>
            <button id="queue" aria-label="Toggle now playing panel">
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



    <aside class="kk-nowplaying-panel" id="kk_Now_Playing_Panel">
        <div class="kk-nowplaying-head">
            <h4>Now Playing</h4>
            <button id="Close" class="kk-nowplaying-close" aria-label="Close now playing">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="kk-nowplaying-art" id="kkNowPlayingArt"
            style="background-image: url('{{ asset('Website_Assets/Images/1_album.png') }}');"></div>

        <video class="kk-nowplaying-video" id="kkNowPlayingVideo" playsinline></video>

        <h3 class="kk-nowplaying-title" id="kkNowPlayingTitle">Kesariya</h3>
        <p class="kk-nowplaying-artist" id="kkNowPlayingArtist">Arijit Singh</p>
        <hr class="kk-nowplaying-divider" />

        <div class="kk-about-artist">
            <p class="kk-nowplaying-sub">About the artist</p>
            <a href="#" class="artist_id">
                <div class="kk-about-artist-avatar"
                    style="background-image: url('{{ asset('Website_Assets/Images/arjit_singh.webp') }}');"></div>
            </a>
            <h5 class="kk-about-artist-name">
                Arijit Singh
                <i class="fa-solid fa-circle-check kk-verified-badge"></i>
            </h5>
            <p class="kk-about-artist-bio">
                Arijit is an Artist who is making music because of his love towards
                the Art &amp; he writes raw reality in the most crude, impactful and
                real way possible. He has many...
            </p>
        </div>
    </aside>

    <aside class="music-queue">

        <div class="music-queue-header">
            <h3>Queue</h3>

            <button class="music-queue-close" type="button">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="music-queue-section">

            <h4>Now playing</h4>

            <div class="music-queue-current">

                <img src="{{ asset('Website_Assets/Images/1_album.png') }}" id="currunt_music_image"
                    alt="Now Playing">

                <div class="music-queue-info">

                    <strong class="currunt_song_title" id="currunt_queue_title">
                        No song playing
                    </strong>

                    <span id="currunt_artist_name">
                        Unknown Artist
                    </span>

                </div>

            </div>

        </div>


        <div class="music-queue-section">

            <h4>
                Next from:
                <span class="currunt_song_title"></span>
                song
            </h4>

            <div class="music-queue-list" id="songQueue">

                @foreach ($musics ?? [] as $music)
                    <div class="music-queue-item" data-media-type="song" data-album-id="{{ $music->album_id }}"
                        data-song-src="{{ route('music.stream', ['filename' => $music->music_file]) }}"
                        data-song-title="{{ $music->title }}" data-song-id="{{ $music->music_id }}"
                        data-song-artist="{{ $music->artist->artist_name ?? 'Unknown Artist' }}"
                        data-song-artistbio="{{ $music->artist->biography ?? '' }}"
                        data-song-image="{{ asset('Dashboard_Assets/music_thumbnails/' . $music->thumbnail) }}"
                        data-song-artistimg="{{ asset('Dashboard_Assets/artist_images/' . ($music->artist->artist_image ?? '')) }}">

                        <img src="{{ asset('Dashboard_Assets/music_thumbnails/' . $music->thumbnail) }}"
                            alt="{{ $music->title }}">

                        <div>
                            <strong>{{ $music->title }}</strong>
                            <span>{{ $music->artist->artist_name ?? 'Unknown Artist' }}</span>
                        </div>

                    </div>
                @endforeach

            </div>

            <div class="music-queue-list" id="videoQueue">

                @foreach ($videosall ?? [] as $video)
                    <div class="music-queue-item" data-media-type="video" data-album-id="{{ $video->album_id }}"
                        data-video-src="{{ route('video.stream', ['filename' => $video->video_file]) }}"
                        data-video-title="{{ $video->title }}" data-video-id="{{ $video->video_id }}"
                        data-video-artist="{{ $video->artist->artist_name ?? 'Unknown Artist' }}"
                        data-video-artistbio="{{ $video->artist->biography ?? '' }}"
                        data-video-image="{{ asset('Dashboard_Assets/video_thumbnails/' . $video->thumnail_video) }}"
                        data-video-artistimg="{{ asset('Dashboard_Assets/artist_images/' . ($video->artist->artist_image ?? '')) }}">

                        <img src="{{ asset('Dashboard_Assets/video_thumbnails/' . $video->thumnail_video) }}"
                            alt="{{ $video->title }}">

                        <div>
                            <strong>{{ $video->title }}</strong>
                            <span>{{ $video->artist->artist_name ?? 'Unknown Artist' }}</span>
                        </div>

                    </div>
                @endforeach

            </div>
        </div>

    </aside>

    <aside class="music-comments-sidebar" id="musicCommentsSidebar">

        <div class="music-comments-sidebar-header">

            <div>
                <h3>Comments & Rating</h3>

                <span id="commentsSongTitle">
                    No song selected
                </span>
            </div>

            <button type="button" class="music-comments-close" id="musicCommentsClose">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <div class="music-rating-section">

            <div class="music-rating-title">
                <span>Your Rating</span>
            </div>

            <div class="music-rating-stars" id="musicRatingStars">

                <button type="button" class="rating-star" data-rating="1">
                    <i class="fa-regular fa-star"></i>
                </button>

                <button type="button" class="rating-star" data-rating="2">
                    <i class="fa-regular fa-star"></i>
                </button>

                <button type="button" class="rating-star" data-rating="3">
                    <i class="fa-regular fa-star"></i>
                </button>

                <button type="button" class="rating-star" data-rating="4">
                    <i class="fa-regular fa-star"></i>
                </button>

                <button type="button" class="rating-star" data-rating="5">
                    <i class="fa-regular fa-star"></i>
                </button>

            </div>

            <span class="music-rating-text" id="musicRatingText">
                Select a rating
            </span>

        </div>


        <div class="music-comments-list" id="musicCommentsList">

            <div class="music-comments-empty">

                <i class="fa-regular fa-comment-dots"></i>

                <p>No comments yet</p>

                <span>Be the first to comment.</span>

            </div>

        </div>



        <form data-comment-url="{{ route('music.comment.add') }}"
            data-video-comment-url="{{ route('video.comment.add') }}"
            data-comment-update-url="{{ route('comment.update') }}"
            data-music-rating-save-url="{{ route('music.rating.save') }}"
            data-video-rating-save-url="{{ route('video.rating.save') }}" method="POST" class="music-comment-form"
            id="musicCommentForm">

            @csrf

            <div class="music-comment-input-box">

                <textarea name="comment" id="musicCommentInput" rows="1" maxlength="500" placeholder="Write a comment..."
                    required></textarea>

                <button type="submit" class="music-comment-send">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>

            </div>

            <div class="music-comment-counter">

                <span id="musicCommentCharacters">
                    0 / 500
                </span>

            </div>

            <input type="hidden" id="commentMusicId" name="music_id">

            <input type="hidden" id="commentVideoId" name="video_id">

        </form>

    </aside>

    <aside class="kk-now-playing-panel" id="kkVideoNowPlaying">

        <button class="kk-panel-close" id="kkVideoPanelClose" aria-label="Close video player">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="kk-video-preview" id="kkVideoPreviewWrap">

            <div class="kk-video-overlay" id="kkVideoOverlay">
                <button id="kkVideoOverlayPlay" aria-label="Play video">
                    <i class="fa-solid fa-play"></i>
                </button>
            </div>
        </div>

        <div class="kk-now-playing-info">
            <span class="kk-media-label">Now Playing · Video</span>
            <h2 id="kkVideoTitle">—</h2>
            <p id="kkVideoArtist">—</p>
        </div>

        <div class="kk-video-controls">
            <button id="kkVideoPrev" aria-label="Previous">
                <i class="fa-solid fa-backward-step"></i>
            </button>
            <button class="kk-video-main-play" id="kkVideoMainPlay" aria-label="Play or pause">
                <i class="fa-solid fa-play"></i>
            </button>
            <button id="kkVideoNext" aria-label="Next">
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

    </aside>

    <div class="kk-npf-overlay" id="kk_NowPlaying_Full">
        <div class="kk-npf-topbar">
            <h4 class="kk-npf-topbar-title" id="kkNpfTitle">Kesariya</h4>
            <div class="kk-npf-topbar-actions">
                <button aria-label="Minimize" id="kkNpfMinimize">
                    <i class="fa-solid fa-down-left-and-up-right-to-center"></i>
                </button>
            </div>
        </div>

        <div class="kk-npf-scroll">
            <div class="kk-npf-hero">
                <div class="kk-npf-art" id="kkNpfArtWrap">
                    <img class="kk-npf-art-img" id="kkNpfArt" src="" alt="">

                    <button class="kk-npf-fullscreen-btn" id="kkNpfFullscreenBtn" aria-label="Fullscreen"
                        style="display: none;">
                        <i class="fa-solid fa-expand"></i>
                    </button>
                </div>
            </div>
            <div class="kk-npf-panels">
                <div class="kk-npf-panel kk-npf-about">
                    <h5>About the artist</h5>
                    <a href="" class="artist_id">
                        <div class="kk-about-artist-avatar" id="kkNpfArtistAvatar"
                            style="background-image: url('{{ asset('Website_Assets/Images/arjit_singh.webp') }}');">
                        </div>
                    </a>
                    <h6 class="kk-about-artist-name" id="kkNpfArtistName">
                        Arijit Singh
                        <i class="fa-solid fa-circle-check kk-verified-badge"></i>
                    </h6>
                    <p class="kk-about-artist-bio" id="kkNpfBio">
                        Arijit is an Artist who is making music because of his love
                        towards the Art &amp; he writes raw reality in the most crude,
                        impactful and real way possible. He has many...
                    </p>
                </div>

                <div class="kk-npf-col">

                    <div class="kk-npf-panel kk-npf-queue">
                        <div class="kk-npf-panel-head">
                            <h5>Next in queue</h5>
                            <a href="#">Open queue</a>
                        </div>
                        <div class="kk-npf-queue-item" id="kkNpfNextQueueItem">
                            <div class="kk-npf-queue-thumb" id="kkNpfNextThumb"></div>
                            <div>
                                <strong id="kkNpfNextTitle">—</strong>
                                <span id="kkNpfNextArtist">—</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="kk-mini-player" id="kkMiniPlayer">

        <div class="kk-mini-left">
            <img src="{{ asset('Website_Assets/Images/albums/animal.jpg') }}" alt="Album"
                class="kk-mini-thumbnail">

            <div class="kk-mini-info">
                <div class="kk-mini-title">Papa Meri Jaan</div>
                <div class="kk-mini-artist">Animal</div>
            </div>
        </div>

        <div class="kk-mini-controls">

            <button type="button" class="kk-mini-btn" id="miniPrevBtn" aria-label="Previous">
                <i class="fa-solid fa-backward-step"></i>
            </button>

            <button type="button" class="kk-mini-btn kk-mini-play" id="miniPlayBtn" aria-label="Play">
                <i class="fa-solid fa-play"></i>
            </button>

            <button type="button" class="kk-mini-btn" id="miniNextBtn" aria-label="Next">
                <i class="fa-solid fa-forward-step"></i>
            </button>

            <button type="button" class="kk-mini-btn kk-mini-full" id="miniFullBtn" aria-label="Open player">
                <i class="fa-solid fa-up-right-and-down-left-from-center"></i>
            </button>

        </div>

    </div>
@php
    $heroSlidesData = $slides->map(function ($s) {
        return [
            'badge' => $s->badge,
            'title' => $s->title,
            'artist' => $s->artist,
            'description' => $s->description,

            'image' => asset(
                'Dashboard_Assets/slider_images/' . $s->image
            ),

            'video' => $s->video ? [
                'src' => route('video.stream', [
                    'filename' => $s->video->video_file
                ]),

                'title' => $s->video->title,
                'id' => $s->video->video_id,

                'artist_id' => $s->video->artist->artist_id,
                'album_id' => $s->video->album_id,

                'artist' => $s->video->artist->artist_name,
                'artistbio' => $s->video->artist->biography,

                'image' => asset(
                    'Dashboard_Assets/video_thumbnails/' .
                    $s->video->thumnail_video
                ),

                'artistimg' => asset(
                    'Dashboard_Assets/artist_images/' .
                    ($s->video->artist->artist_image ?? '')
                ),
            ] : null,
        ];
    });
@endphp

<script>
    window.kkHeroSlides = @json($heroSlidesData);
</script>

    <script src="{{ asset('Website_Assets/js/player.js') }}"></script>
    <script src="{{ asset('Website_Assets/js/video-player.js') }}"></script>

    <script src="{{ asset('Website_Assets/js/main.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
