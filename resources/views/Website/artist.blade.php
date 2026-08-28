@extends('Website._master')
@section('body')
    <main>

        <section class="kk-artist-hero">
            <div class="kk-artist-hero-bg"
                style="background-image:url('{{ asset('Dashboard_Assets/artist_images/' . $artist->artist_image) }}');">
            </div>
            <div class="kk-artist-hero-overlay"></div>

            <div class="kk-artist-hero-content">
                <div class="kk-artist-hero-avatar"
                    style="background-image:url('{{ asset('Dashboard_Assets/artist_images/' . $artist->artist_image) }}');">
                </div>

                <div class="kk-artist-hero-info">
                    <span class="kk-artist-hero-badge"><i class="fa-solid fa-circle-check"></i> Verified Artist</span>
                    <h1 class="kk-artist-hero-name">{{ $artist->artist_name }}</h1>
                </div>
            </div>
        </section>

        <section class="kk-artist-bio-section">
            <h2>About</h2>
            <p>{{ $artist->biography ?? 'No biography available yet.' }}</p>
        </section>

        <section class="kk-artist-section">
            <div class="kk-artist-section-head">
                <h2>Popular</h2>
            </div>

            @forelse ($songs as $index => $song)
                <div class="kk-artist-song-list">
                    <div class="kk-artist-song-row"
                        data-song-src="{{ route('music.stream', ['filename' => $song->music_file]) }}"
                        data-song-title="{{ $song->title }}" data-song-artist="{{ $artist->artist_name }}"
                        data-song-artistbio="{{ $artist->biography }}"
                        data-song-image="{{ asset('Dashboard_Assets/music_thumbnails/' . $song->thumbnail) }}"
                        data-song-artistimg="{{ asset('Dashboard_Assets/artist_images/' . $artist->artist_image) }}">

                        <span class="kk-artist-song-index">{{ $index + 1 }}</span>

                        <div class="kk-artist-song-thumb"
                            style="background-image:url('{{ asset('Dashboard_Assets/music_thumbnails/' . $song->thumbnail) }}');">
                            <button class="kk-artist-song-play" aria-label="Play {{ $song->title }}">
                                <i class="fa-solid fa-play"></i>
                            </button>
                        </div>

                        <div class="kk-artist-song-info">
                            <strong>{{ $song->title }}</strong>
                            <span>{{ $artist->artist_name }}</span>
                        </div>

                        <span class="kk-artist-song-duration">{{ $song->duration ?? '--:--' }}</span>
                    </div>
                </div>
            @empty
                <div class="kk-artist-empty">
                    <p>No songs by this artist have been uploaded yet.</p>
                </div>
            @endforelse
        </section>

        <section class="kk-artist-section">
            <div class="kk-artist-section-head">
                <h2>Albums</h2>
            </div>

            @forelse ($albums as $album)
                @if ($loop->first)
                    <div class="kk-row-scroll-wrap">
                        <div class="kk-row-scroll d-flex flex-nowrap">
                @endif

                <article class="kk-album-card">
                    <div class="kk-album-art"
                        style="background-image:url('{{ asset('Dashboard_Assets/album_images/' . $album->cover_image) }}');">
                        <button class="kk-play-overlay" aria-label="Play {{ $album->album_name }}"
                            data-album-id="{{ $album->album_id }}" data-album-name="{{ $album->album_name }}">
                            <i class="fa-solid fa-play"></i>
                        </button>
                    </div>
                    <h3 class="kk-card-title">{{ $album->album_name }}</h3>
                    <p class="kk-card-sub">{{ $album->artist->artist_name ?? $artist->artist_name }}</p>
                </article>

                @if ($loop->last)
                    </div>
                    </div>
                @endif
            @empty
                <div class="kk-artist-empty">
                    <p>No albums by this artist are currently available.</p>
                </div>
            @endforelse
        </section>

        <section class="kk-artist-section">
            <div class="kk-artist-section-head">
                <h2>Videos</h2>
            </div>

            @forelse ($videos as $video)
                @if ($loop->first)
                    <div class="kk-row-scroll-wrap">
                        <div class="kk-row-scroll d-flex flex-nowrap">
                @endif

                <article class="kk-video-card">
                    <div class="kk-thumb">
                        <img src="{{ asset('Dashboard_Assets/video_thumbnails/' . $video->thumnail_video) }}"
                            alt="{{ $video->title }}" loading="lazy" />
                        <button class="kk-play-video"
                            data-video-src="{{ route('video.stream', ['filename' => $video->video_file]) }}"
                            data-video-title="{{ $video->title }}" data-video-artist="{{ $artist->artist_name }}"
                            data-video-artistbio="{{ $artist->biography }}"
                            data-video-image="{{ asset('Dashboard_Assets/video_thumbnails/' . $video->thumnail_video) }}"
                            data-video-artistimg="{{ asset('Dashboard_Assets/artist_images/' . $artist->artist_image) }}"
                            aria-label="Play {{ $video->title }}">
                            <i class="fa-solid fa-play"></i>
                        </button>
                    </div>
                    <div class="kk-card-info kk-card-info-video">
                        <h3 class="kk-card-title">{{ $video->title }}</h3>
                        <p class="kk-card-sub">{{ $artist->artist_name }}</p>
                    </div>
                </article>

                @if ($loop->last)
                    </div>
                    </div>
                @endif
            @empty
                <div class="kk-artist-empty">
                    <p>There are no videos available for this artist at the moment.</p>
                </div>
            @endforelse
        </section>

    </main>
@endsection
