@extends('Website._master')
@section('body')
<main>

<nav class="kk-breadcrumb" aria-label="Breadcrumb">
    <a href="{{ route('home') }}">Home</a>
    <i class="fa-solid fa-chevron-right"></i>
    <span>Albums</span>
</nav>

<div class="kk-page-header">
    <div>
        <h1>All Albums</h1>
        <p>Explore full albums and curated collections — filter by artist, year, and sort it your way.</p>
    </div>
    <p class="kk-page-count"><strong data-listing-count>{{ $albums->count() }}</strong> albums</p>
</div>

<div class="kk-toolbar">
    <div class="kk-toolbar-row">


        <div class="kk-toolbar-sort">
            <label for="albumArtist">Artist</label>
            <select id="albumArtist" data-listing-artist>
                <option value="">All Artists</option>
                @foreach ($artists as $artist)
                    <option value="{{ $artist->artist_id }}">{{ $artist->artist_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="kk-toolbar-sort">
            <label for="albumYear">Year</label>
            <select id="albumYear" data-listing-year>
                <option value="">All Years</option>
                @foreach ($years as $year)
                    <option value="{{ $year }}">{{ $year }}</option>
                @endforeach
            </select>
        </div>

        <div class="kk-toolbar-sort">
            <label for="albumSort">Sort by</label>
            <select id="albumSort" data-listing-sort>
                <option value="newest">Newest</option>
                <option value="oldest">Oldest</option>
                <option value="az">Title A–Z</option>
                <option value="artist">Artist A–Z</option>
            </select>
        </div>
    </div>
</div>

<section class="kk-section">
    <div class="kk-listing-grid" id="albumsGrid">

        @foreach ($albums as $album)
            <div data-listing-item
                data-artist="{{ $album->artist_id }}"
                data-year="{{ $album->release_year }}"
                data-title="{{ strtolower($album->album_name) }}"
                data-artist-name="{{ strtolower($album->artist->artist_name) }}"
                data-created="{{ $album->created_at->timestamp }}">

                <article class="kk-album-card">
                    <div class="kk-album-art"
                        style="background-image: url('{{ asset('Dashboard_Assets/album_images/' . $album->cover_image) }}');">
                        <button class="kk-play-overlay" aria-label="Play {{ $album->album_name }}"
                            data-album-id="{{ $album->album_id }}" data-album-name="{{ $album->album_name }}">
                            <i class="fa-solid fa-play"></i>
                        </button>
                    </div>
                    <h3 class="kk-card-title">{{ $album->album_name }}</h3>
                    <p class="kk-card-sub">{{ $album->artist->artist_name }}</p>
                </article>
            </div>
        @endforeach

    </div>
</section>

</main>

<script>
    (function () {
        const searchInput = document.querySelector('[data-listing-search]');
        const artistSelect = document.querySelector('[data-listing-artist]');
        const yearSelect = document.querySelector('[data-listing-year]');
        const sortSelect = document.querySelector('[data-listing-sort]');
        const grid = document.getElementById('albumsGrid');
        const countEl = document.querySelector('[data-listing-count]');

        if (!grid) return;

        function applyFilters() {
            const search = (searchInput?.value || '').toLowerCase().trim();
            const artist = artistSelect?.value || '';
            const year = yearSelect?.value || '';

            const items = Array.from(grid.querySelectorAll('[data-listing-item]'));

            items.forEach(item => {
                const matchesArtist = !artist || item.dataset.artist === artist;
                const matchesYear = !year || item.dataset.year === year;
                const matchesSearch = !search ||
                    item.dataset.title.includes(search) ||
                    item.dataset.artistName.includes(search);

                const visible = matchesArtist && matchesYear && matchesSearch;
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
                if (sortValue === 'artist') return a.dataset.artistName.localeCompare(b.dataset.artistName);
            });

            items.forEach(item => grid.appendChild(item));
        }

        searchInput?.addEventListener('input', applyFilters);
        artistSelect?.addEventListener('change', applyFilters);
        yearSelect?.addEventListener('change', applyFilters);
        sortSelect?.addEventListener('change', applyFilters);
    })();
</script>
@endsection