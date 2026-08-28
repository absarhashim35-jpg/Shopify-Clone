@extends('Website._master')

@section('body')

<main class="kk-search-page">

    <section class="kk-search-hero">
        <div class="kk-search-container">
            <span class="kk-search-label">
                <i class="fa-solid fa-magnifying-glass"></i>
                Search Results
            </span>
            <h1>
                Results for
                <span>"{{ request('filter') }}"</span>
            </h1>
        </div>
    </section>

    <div class="kk-search-container">

        @if(count($artists) > 0)
            <section class="kk-section">
                <div class="kk-section-head">
                    <h2>Artists</h2>
                </div>
                <div class="kk-row-scroll d-flex flex-nowrap" id="artistsRow">
                    @foreach ($artists as $artist)
                        <a href="{{ route('artist', $artist->artist_id) }}" class="kk-artist-card">
                            <div class="kk-artist-photo">
                                <img src="{{ asset('Dashboard_Assets/artist_images/' . $artist->artist_image) }}"
                                    alt="{{ $artist->artist_name }}" loading="lazy" />
                            </div>
                            <h3 class="kk-card-title">{{ $artist->artist_name }}</h3>
                            <p class="kk-card-meta">Artist</p>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        @if(count($albums) > 0)
            <section class="kk-section">
                <div class="kk-section-head">
                    <h2>Albums</h2>
                </div>
                <div class="kk-row-scroll d-flex flex-nowrap" id="albumsRow">
                    @foreach ($albums as $album)
                        <article class="kk-album-card">
                            <div class="kk-album-art"
                                style="background-image: url('{{ asset('Dashboard_Assets/album_images/' . $album->cover_image) }}');">
                                <button class="kk-play-overlay"
                                    data-album-id="{{ $album->album_id }}"
                                    data-album-name="{{ $album->album_name }}"
                                    aria-label="Play {{ $album->album_name }}">
                                    <i class="fa-solid fa-play"></i>
                                </button>
                            </div>
                            <h3 class="kk-card-title">{{ $album->album_name }}</h3>
                            <p class="kk-card-sub">{{ $album->artist_name }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        @if(count($songs) > 0)
            <section class="kk-section">
                <div class="kk-section-head">
                    <h2>Songs</h2>
                </div>
                <div class="kk-row-scroll d-flex flex-nowrap" id="songsRow">
                    @foreach ($songs as $song)
                        <article class="kk-song-card">
                            <div class="kk-thumb">
                                <img src="{{ asset('Dashboard_Assets/music_thumbnails/' . $song->thumbnail) }}"
                                    alt="{{ $song->song_title }}" loading="lazy" />

                                <button class="kk-play-overlay"
                                    data-song-src="{{ route('music.stream', ['filename' => $song->music_file]) }}"
                                    data-artist-id="{{ $song->artist_id }}"
                                    data-song-id="{{ $song->music_id }}"
                                    data-song-title="{{ $song->song_title }}"
                                    data-song-artist="{{ $song->artist_name }}"
                                    data-song-artistbio="{{ $song->biography }}"
                                    aria-label="Play {{ $song->song_title }}"
                                    data-song-image="{{ asset('Dashboard_Assets/music_thumbnails/' . $song->thumbnail) }}"
                                    data-song-artistimg="{{ asset('Dashboard_Assets/artist_images/' . $song->artist_image) }}">
                                    <i class="fa-solid fa-play"></i>
                                </button>
                            </div>

                            <div class="kk-card-info">
                                <div>
                                    <h3 class="kk-card-title">
                                        {{ $song->song_title }}
                                    </h3>
                                    <p class="kk-card-sub">
                                        {{ $song->artist_name }}
                                    </p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        @if(count($videos) > 0)
            <section class="kk-section">
                <div class="kk-section-head">
                    <h2>Videos</h2>
                </div>
                <div class="kk-row-scroll d-flex flex-nowrap" id="videosRow">
                    @foreach ($videos as $video)
                        <article class="kk-video-card">
                            <div class="kk-thumb">
                                <img src="{{ asset('Dashboard_Assets/video_thumbnails/' . $video->thumnail_video) }}"
                                    alt="{{ $video->video_title }}" loading="lazy" />

                                <button class="kk-play-video"
                                    data-video-src="{{ route('video.stream', ['filename' => $video->video_file]) }}"
                                    data-video-title="{{ $video->video_title }}"
                                    data-video-id="{{ $video->video_id }}"
                                    data-artist-id="{{ $video->artist_id }}"
                                    data-video-artist="{{ $video->artist_name }}"
                                    data-video-artistbio="{{ $video->biography }}"
                                    data-video-image="{{ asset('Dashboard_Assets/video_thumbnails/' . $video->thumnail_video) }}"
                                    data-video-artistimg="{{ asset('Dashboard_Assets/artist_images/' . $video->artist_image) }}"
                                    aria-label="Play {{ $video->video_title }}">
                                    <i class="fa-solid fa-play"></i>
                                </button>
                            </div>

                            <div class="kk-card-info">
                                <div>
                                    <h3 class="kk-card-title">
                                        {{ $video->video_title }}
                                    </h3>
                                    <p class="kk-card-sub">
                                        {{ $video->artist_name }}
                                    </p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        @if(count($artists) == 0 && count($albums) == 0 && count($songs) == 0 && count($videos) == 0)
            <section class="kk-no-result">
                <div class="kk-no-result-icon">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <h2>No Results Found</h2>
                <p>
                    We couldn't find anything matching
                    <strong>"{{ request('filter') }}"</strong>
                </p>
                <a href="{{ url('/') }}" class="kk-search-home">
                    <i class="fa-solid fa-house"></i>
                    Back to Home
                </a>
            </section>
        @endif

    </div>

</main>

@endsection