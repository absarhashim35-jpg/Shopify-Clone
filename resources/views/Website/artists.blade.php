@extends('Website._master')

@section('body')
    <main class="kk-artists-page">

        <div class="kk-artists-container">

            <div class="kk-artists-header">

                <div>
                    <span class="kk-section-label">
                        EXPLORE
                    </span>

                    <h1>All Artists</h1>

                    <p>
                        Discover your favorite artists and explore their music.
                    </p>
                </div>

                <div class="kk-artists-count">
                    <strong>{{ $artists->count() }}</strong>
                    <span>Artists</span>
                </div>

            </div>


            <div class="kk-artists-grid">

                @forelse($artists as $artist)
                    <a href="{{ route('artist', $artist->artist_id) }}" class="kk-artist-card">

                        <div class="kk-artist-image">

                            @if ($artist->artist_image)
                                <img src="{{ asset('Dashboard_Assets/artist_images/' . $artist->artist_image) }}"
                                    alt="{{ $artist->artist_name }}">
                            @else
                                <div class="kk-artist-placeholder">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                            @endif

                            <div class="kk-artist-overlay">

                                <span class="kk-artist-play">
                                    <i class="fa-solid fa-play"></i>
                                </span>

                            </div>

                        </div>


                        <div class="kk-artist-info">

                            <h3>
                                {{ $artist->artist_name }}
                            </h3>

                            <span>
                                Artist
                            </span>

                        </div>

                    </a>

                @empty

                    <div class="kk-artists-empty">

                        <i class="fa-solid fa-microphone-slash"></i>

                        <h3>No Artists Found</h3>

                        <p>
                            There are no artists available right now.
                        </p>

                    </div>
                @endforelse

            </div>

        </div>

    </main>
@endsection
