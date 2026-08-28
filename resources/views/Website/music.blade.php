@extends('Website._master')
@section('body')

    <main>

        <nav class="kk-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <i class="fa-solid fa-chevron-right"></i>
            <span>Music</span>
        </nav>

        <div class="kk-page-header">
            <div>
                <h1>All Songs</h1>
                <p>Browse the Kalakar music library — filter by genre, year, language, and sort it your way.</p>
            </div>
            <p class="kk-page-count"><strong data-listing-count>{{ $musics->count() }}</strong> songs</p>
        </div>

        <div class="kk-toolbar">
            <div class="kk-chip-row">
                <button type="button" class="kk-chip is-active" data-listing-chip="all">All Genres</button>
                @foreach ($genres as $genre)
                    <button type="button" class="kk-chip" data-listing-chip="{{ $genre->genre_id }}">
                        {{ $genre->genre_name }}
                    </button>
                @endforeach
            </div>

            <div class="kk-toolbar-row">
                <div class="kk-toolbar-sort">
                    <label for="musicYear">Year</label>
                    <select id="musicYear" data-listing-year>
                        <option value="">All Years</option>
                        @foreach ($years as $year)
                            <option value="{{ $year->year_id }}">{{ $year->year_value }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="kk-toolbar-sort">
                    <label for="musicLanguage">Language</label>
                    <select id="musicLanguage" data-listing-language>
                        <option value="">All Languages</option>
                        @foreach ($languages as $language)
                            <option value="{{ $language->language_id }}">{{ $language->language_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="kk-toolbar-sort">
                    <label for="musicSort">Sort by</label>
                    <select id="musicSort" data-listing-sort>
                        <option value="newest">Newest</option>
                        <option value="oldest">Oldest</option>
                        <option value="az">Title A–Z</option>
                        <option value="artist">Artist A–Z</option>
                    </select>
                </div>
            </div>
        </div>

        <section class="kk-section">
            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3" id="songsGrid">

                @foreach ($musics as $song)
                    <div  data-listing-item
                        data-genre="{{ $song->genre_id }}"
                        data-year="{{ $song->year_id }}"
                        data-language="{{ $song->language_id }}"
                        data-title="{{ strtolower($song->title) }}"
                        data-artist="{{ strtolower($song->artist->artist_name) }}"
                        data-created="{{ $song->created_at->timestamp }}">

                        <article class="kk-song-card">

                            <div class="kk-thumb">

                                <img src="{{ asset('Dashboard_Assets/music_thumbnails/' . $song->thumbnail) }}"
                                    alt="{{ $song->title }}" loading="lazy" />

                                @if ($song->created_at->diffInDays(now()) <= 1)
                                    <span class="kk-new-badge">NEW</span>
                                @endif

                                <button class="kk-play-overlay"
                                    data-song-src="{{ route('music.stream', ['filename' => $song->music_file]) }}"
                                    data-artist-id="{{ $song->artist->artist_id }}" data-song-id="{{ $song->music_id }}"
                                    data-song-title="{{ $song->title }}" data-song-artist=" {{ $song->artist->artist_name }}"
                                    data-song-artistbio=" {{ $song->artist->biography }}" aria-label="Play {{ $song->title }}"
                                    data-song-image="{{ asset('Dashboard_Assets/music_thumbnails/' . $song->thumbnail) }}"
                                    data-song-artistimg=" {{ asset('Dashboard_Assets/artist_images/' . $song->artist->artist_image) }}">
                                    <i class="fa-solid fa-play"></i>
                                </button>

                            </div>

                            <div class="kk-card-info">
                                <div>
                                    <h3 class="kk-card-title">{{ $song->title }}</h3>
                                    <p class="kk-card-sub">{{ $song->artist->artist_name }}</p>
                                </div>
                            </div>

                        </article>
                    </div>
                @endforeach

            </div>
        </section>

    </main>
    <script>
        (function () {
            const chips = document.querySelectorAll('[data-listing-chip]');
            const yearSelect = document.querySelector('[data-listing-year]');
            const languageSelect = document.querySelector('[data-listing-language]');
            const sortSelect = document.querySelector('[data-listing-sort]');
            const grid = document.getElementById('songsGrid');
            const countEl = document.querySelector('[data-listing-count]');

            if (!grid) return; // is page pe na ho to skip

            let activeGenre = 'all';

            chips.forEach(chip => {
                chip.addEventListener('click', () => {
                    chips.forEach(c => c.classList.remove('is-active'));
                    chip.classList.add('is-active');
                    activeGenre = chip.dataset.listingChip;
                    applyFilters();
                });
            });

            function applyFilters() {
                const year = yearSelect?.value || '';
                const language = languageSelect?.value || '';

                const items = Array.from(grid.querySelectorAll('[data-listing-item]'));

                items.forEach(item => {
                    const matchesGenre = activeGenre === 'all' || item.dataset.genre === activeGenre;
                    const matchesYear = !year || item.dataset.year === year;
                    const matchesLanguage = !language || item.dataset.language === language;

                    const visible = matchesGenre && matchesYear && matchesLanguage;
                    item.style.display = visible ? '' : 'none';
                });

                sortItems();

                const visibleCount = items.filter(i => i.style.display !== 'none').length;
                if (countEl) countEl.textContent = visibleCount;
            }

            function sortItems() {
                const sortValue = sortSelect?.value || 'newest';
                const items = Array.from(grid.querySelectorAll('[data-listing-item]'))
                    .filter(i => i.style.display !== 'none');

                items.sort((a, b) => {
                    if (sortValue === 'newest') return b.dataset.created - a.dataset.created;
                    if (sortValue === 'oldest') return a.dataset.created - b.dataset.created;
                    if (sortValue === 'az') return a.dataset.title.localeCompare(b.dataset.title);
                    if (sortValue === 'artist') return a.dataset.artist.localeCompare(b.dataset.artist);
                });

                items.forEach(item => grid.appendChild(item));
            }

            yearSelect?.addEventListener('change', applyFilters);
            languageSelect?.addEventListener('change', applyFilters);
            sortSelect?.addEventListener('change', applyFilters);
        })();
    </script>
@endsection