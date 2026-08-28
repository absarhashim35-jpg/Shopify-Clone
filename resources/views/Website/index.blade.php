@extends('Website._master')
@section('body')
    <main>
        <section class="kk-hero">
            <div class="kk-hero-slider" id="heroSlider">
                <div class="kk-hero-track" id="heroTrack"></div>

                <button class="kk-hero-arrow prev" id="heroPrev" aria-label="Previous slide">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <button class="kk-hero-arrow next" id="heroNext" aria-label="Next slide">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>

                <div class="kk-hero-dots" id="heroDots"></div>
            </div>
        </section>

        <section class="kk-section">
            <div class="kk-section-head">
                <h2>Trending Songs</h2>
                <a href="{{ route('music') }}" class="kk-view-all">View All <i class="fa-solid fa-chevron-right"></i></a>
            </div>
            <div class="kk-row-scroll d-flex flex-nowrap" id="songsRow">
                @foreach ($songs as $song)
                    <article class="kk-song-card">

                        <div class="kk-thumb">

                            <img src="{{ asset('Dashboard_Assets/music_thumbnails/' . $song->thumbnail) }}"
                                alt="Kesariya thumbnail" loading="lazy" />

                            <button class="kk-play-overlay"
                                data-song-src="{{ route('music.stream', ['filename' => $song->music_file]) }}"
                                data-artist-id="{{ $song->artist->artist_id }}" data-album-id="{{ $song->album_id }}"
                                data-song-id="{{ $song->music_id }}" data-song-title="{{ $song->title }}"
                                data-song-artist=" {{ $song->artist->artist_name }}"
                                data-song-artistbio=" {{ $song->artist->biography }}" aria-label="Play {{ $song->title }}"
                                data-song-image="{{ asset('Dashboard_Assets/music_thumbnails/' . $song->thumbnail) }}"
                                data-song-artistimg=" {{ asset('Dashboard_Assets/artist_images/' . $song->artist->artist_image) }}">
                                <i class="fa-solid fa-play"></i>
                            </button>

                        </div>

                        <div class="kk-card-info">

                            <div>
                                <h3 class="kk-card-title">
                                    {{ $song->title }}
                                </h3>

                                <p class="kk-card-sub">
                                    {{ $song->artist->artist_name }}
                                </p>
                            </div>


                        </div>

                    </article>
                @endforeach

            </div>
        </section>

        <section class="kk-section">
            <div class="kk-section-head">
                <h2>Trending Videos</h2>
                <a href="{{ route('videos') }}" class="kk-view-all">View All <i class="fa-solid fa-chevron-right"></i></a>
            </div>
            <div class="kk-row-scroll d-flex flex-nowrap" id="videosRow">
                @foreach ($videos as $video)
                    <article class="kk-video-card">

                        <div class="kk-thumb">

                            <img src="{{ asset('Dashboard_Assets/video_thumbnails/' . $video->thumnail_video) }}"
                                alt="{{ $video->title }}" loading="lazy" />

                            <button class="kk-play-video"
                                data-video-src="{{ route('video.stream', ['filename' => $video->video_file]) }}"
                                data-video-title="{{ $video->title }}" data-video-id="{{ $video->video_id }}"
                                data-artist-id="{{ $video->artist->artist_id }}" data-album-id="{{ $video->album_id }}"
                                data-video-artist="{{ $video->artist->artist_name }}"
                                data-video-artistbio="{{ $video->artist->biography }}"
                                data-video-image="{{ asset('Dashboard_Assets/video_thumbnails/' . $video->thumnail_video) }}"
                                data-video-artistimg="{{ asset('Dashboard_Assets/artist_images/' . ($video->artist->artist_image ?? '')) }}"
                                aria-label="Play {{ $video->title }}">
                                <i class="fa-solid fa-play"></i>
                            </button>

                        </div>

                        <div class="kk-card-info">

                            <div>
                                <h3 class="kk-card-title">
                                    {{ $video->title }}
                                </h3>

                                <p class="kk-card-sub">
                                    {{ $video->artist->artist_name }}
                                </p>
                            </div>


                        </div>

                    </article>
                @endforeach

            </div>
        </section>

        <section class="kk-section">
            <div class="kk-section-head">
                <h2>Albums</h2>
                <a href="{{ route('albums') }}" class="kk-view-all">View All <i class="fa-solid fa-chevron-right"></i></a>
            </div>
            <div class="kk-row-scroll-wrap">
                <div class="kk-row-scroll d-flex flex-nowrap" id="albumsRow">
                    @foreach ($albums as $album)
                        <article class="kk-album-card">
                            <div class="kk-album-art"
                                style="background-image: url('{{ asset('Dashboard_Assets/album_images/' . $album->cover_image) }}');">
                                <button class="kk-play-overlay" aria-label="Play Kesariya"
                                    data-album-id="{{ $album->album_id }}" data-album-name="{{ $album->album_name }}"
                                    aria-label="Play {{ $album->album_name }}">
                                    <i class="fa-solid fa-play"></i>
                                </button>
                            </div>
                            <h3 class="kk-card-title">{{ $album->album_name }}</h3>
                            <p class="kk-card-sub">{{ $album->artist->artist_name }}</p>
                        </article>
                    @endforeach
                </div>

            </div>
        </section>

        <section class="kk-section">
            <div class="kk-section-head">
                <h2>Popular Artists</h2>
                <a href="{{ route('artists') }}" class="kk-view-all">View All <i class="fa-solid fa-chevron-right"></i></a>
            </div>
            <div class="kk-row-scroll-wrap">
                <div class="kk-row-scroll kk-artist-row d-flex flex-nowrap" id="artistsRow">
                    @foreach ($artists as $artist)
                        <a href="{{ route('artist', $artist->artist_id) }}" class="kk-artist-card">
                            <div class="kk-artist-photo">
                                <img src="{{ asset('Dashboard_Assets/artist_images/' . $artist->artist_image) }}"
                                    alt="{{ $artist->artist_name }}" loading="lazy" />
                            </div>
                            <h3 class="kk-card-title">{{ $artist->artist_name }}</h3>
                            <p class="kk-card-meta">{{ ($artist->musics_count ?? 0) + ($artist->videos_count ?? 0) }}
                                Songs</p>
                        </a>
                    @endforeach

                </div>

            </div>
        </section>

        <section class="kk-section">
            <div class="kk-section-head">
                <h2>Browse by Genre</h2>

            </div>
            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-8 g-3 kk-genre-grid">
                @foreach ($genres as $genre)
                    <div class="col">
                        <a href="{{ route('genre', $genre->genre_id) }}" class="kk-genre-card kk-genre-pop">
                            <span class="kk-genre-glow"></span>
                            <h3>{{ $genre->genre_name }}</h3>
                            <p>{{ $genre->music_count + $genre->videos_count }} Music</p>
                        </a>
                    </div>
                @endforeach

            </div>
        </section>
    </main>
@endsection
