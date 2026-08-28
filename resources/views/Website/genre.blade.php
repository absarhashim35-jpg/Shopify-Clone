@extends('Website._master')

@section('body')

<div class="kk-breadcrumb">
    <a href="{{ route('home') }}">Home</a>
    <i class="fa-solid fa-chevron-right"></i>
    <span>{{ $genre->genre_name }}</span>
</div>

<div class="kk-page-header">
    <div>
        <h1>{{ $genre->genre_name }}</h1>
        <p>{{ $genre->description ?? 'Explore all songs and videos in this genre.' }}</p>
    </div>
    <div class="kk-page-count">
        <strong>{{ $songs->count() + $videos->count() }}</strong> items
    </div>
</div>

<section class="kk-listing-section">

    @if($songs->count() > 0)
        <div class="kk-section-head">
            <h2>Songs</h2>
        </div>
        <div class="kk-listing-grid" style="margin-bottom: 40px;">
            @foreach ($songs as $song)
                <div class="col">
                    <article class="kk-song-card">
                        <div class="kk-thumb">
                            <img src="{{ asset('Dashboard_Assets/music_thumbnails/' . $song->thumbnail) }}"
                                alt="{{ $song->title }}" loading="lazy" />
                            <button class="kk-play-overlay"
                                data-song-src="{{ route('music.stream', ['filename' => $song->music_file]) }}"
                                data-artist-id="{{ $song->artist->artist_id ?? '' }}"
                                data-album-id="{{ $song->album_id }}"
                                data-song-id="{{ $song->music_id }}"
                                data-song-title="{{ $song->title }}"
                                data-song-artist="{{ $song->artist->artist_name ?? 'Unknown Artist' }}"
                                data-song-artistbio="{{ $song->artist->biography ?? '' }}"
                                aria-label="Play {{ $song->title }}"
                                data-song-image="{{ asset('Dashboard_Assets/music_thumbnails/' . $song->thumbnail) }}"
                                data-song-artistimg="{{ asset('Dashboard_Assets/artist_images/' . ($song->artist->artist_image ?? '')) }}">
                                <i class="fa-solid fa-play"></i>
                            </button>
                        </div>
                        <div class="kk-card-info">
                            <div>
                                <h3 class="kk-card-title">{{ $song->title }}</h3>
                                <p class="kk-card-sub">{{ $song->artist->artist_name ?? 'Unknown Artist' }}</p>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif

    @if($videos->count() > 0)
        <div class="kk-section-head">
            <h2>Videos</h2>
        </div>
        <div class="kk-listing-grid">
            @foreach ($videos as $video)
                <div class="col">
                    <article class="kk-video-card">
                        <div class="kk-thumb">
                            <img src="{{ asset('Dashboard_Assets/video_thumbnails/' . $video->thumnail_video) }}"
                                alt="{{ $video->title }}" loading="lazy" />
                            <button class="kk-play-video"
                                data-video-src="{{ route('video.stream', ['filename' => $video->video_file]) }}"
                                data-video-title="{{ $video->title }}"
                                data-video-id="{{ $video->video_id }}"
                                data-artist-id="{{ $video->artist->artist_id ?? '' }}"
                                data-album-id="{{ $video->album_id }}"
                                data-video-artist="{{ $video->artist->artist_name ?? 'Unknown Artist' }}"
                                data-video-artistbio="{{ $video->artist->biography ?? '' }}"
                                data-video-image="{{ asset('Dashboard_Assets/video_thumbnails/' . $video->thumnail_video) }}"
                                data-video-artistimg="{{ asset('Dashboard_Assets/artist_images/' . ($video->artist->artist_image ?? '')) }}"
                                aria-label="Play {{ $video->title }}">
                                <i class="fa-solid fa-play"></i>
                            </button>
                        </div>
                        <div class="kk-card-info">
                            <div>
                                <h3 class="kk-card-title">{{ $video->title }}</h3>
                                <p class="kk-card-sub">{{ $video->artist->artist_name ?? 'Unknown Artist' }}</p>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif

    @if($songs->count() == 0 && $videos->count() == 0)
        <div class="kk-empty-state is-visible">
            <i class="fa-solid fa-music"></i>
            <h3>No content yet</h3>
            <p>There are no songs or videos in the <strong>{{ $genre->genre_name }}</strong> genre yet.</p>
        </div>
    @endif

</section>

@endsection