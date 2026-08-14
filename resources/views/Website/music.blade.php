@extends('Website._master')
@section('body')
<main>

<nav class="kk-breadcrumb" aria-label="Breadcrumb">
  <a href="index.html">Home</a>
  <i class="fa-solid fa-chevron-right"></i>
  <span>Music</span>
</nav>

<div class="kk-page-header">
  <div>
    <h1>All Songs</h1>
    <p>Browse the Kalakar music library — filter by genre, search by name or artist, and sort it your way.</p>
  </div>
  <p class="kk-page-count"><strong data-listing-count>{{ $musics->count() }}</strong> songs</p>
</div>

<div class="kk-toolbar">
  <div class="kk-chip-row">
    <button type="button" class="kk-chip is-active" data-listing-chip="all">All Genres</button>
    <button type="button" class="kk-chip" data-listing-chip="pop">Pop</button>
    <button type="button" class="kk-chip" data-listing-chip="rock">Rock</button>
    <button type="button" class="kk-chip" data-listing-chip="hiphop">Hip Hop</button>
    <button type="button" class="kk-chip" data-listing-chip="punjabi">Punjabi</button>
    <button type="button" class="kk-chip" data-listing-chip="edm">EDM</button>
    <button type="button" class="kk-chip" data-listing-chip="romantic">Romantic</button>
    <button type="button" class="kk-chip" data-listing-chip="acoustic">Acoustic</button>
    <button type="button" class="kk-chip" data-listing-chip="sad">Sad</button>
  </div>
  <div class="kk-toolbar-row">
    <form class="kk-toolbar-search" data-listing-search-form>
      <input type="search" placeholder="Search songs or artists..." aria-label="Search songs" data-listing-search>
      <button type="submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>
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
  <div class="kk-section-head">
    <h2>Trending Songs</h2>
    <a href="music.html" class="kk-view-all">View All <i class="fa-solid fa-chevron-right"></i></a>
  </div>
  <div class="kk-row-scroll d-flex flex-nowrap" id="songsRow">

    @forelse ($musics as $m)
    <article class="kk-song-card" data-year="{{ $m->year->year_value ?? '' }}">
      <div class="kk-thumb">
        @if($m->thumbnail)
          <img src="{{ asset('storage/'.$m->thumbnail) }}" alt="{{ $m->title }} thumbnail" loading="lazy">
        @else
          <img src="{{ asset('Website_Assets/Images/1_album.png') }}" alt="{{ $m->title }} thumbnail" loading="lazy">
        @endif

        <button class="kk-play-overlay" aria-label="Play {{ $m->title }}"><i class="fa-solid fa-play"></i></button>

      </div>
      <div class="kk-card-info">
        <div>
          <h3 class="kk-card-title">{{ $m->title }}</h3>
          <p class="kk-card-sub">{{ $m->artist->artist_name ?? '-' }} &middot; {{ $m->year->year_value ?? '-' }}</p>
        </div>
        <div class="dropdown">
          <button class="kk-dots" data-bs-toggle="dropdown" aria-label="More options"><i class="fa-solid fa-ellipsis-vertical"></i></button>
          <ul class="dropdown-menu dropdown-menu-end kk-dropdown">
            <li><a class="dropdown-item" href="#"><i class="fa-solid fa-plus"></i>Add to Playlist</a></li>
            <li><a class="dropdown-item" href="#"><i class="fa-solid fa-share"></i>Share</a></li>
            <li><a class="dropdown-item" href="#"><i class="fa-solid fa-download"></i>Download</a></li>
          </ul>
        </div>
      </div>
    </article>
    @empty
    <p>No songs added yet.</p>
    @endforelse

  </div>
</section>

</main>

@endsection