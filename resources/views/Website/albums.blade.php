@extends('Website._master')
@section('body')
<main>

<nav class="kk-breadcrumb" aria-label="Breadcrumb">
  <a href="index.html">Home</a>
  <i class="fa-solid fa-chevron-right"></i>
  <span>Albums</span>
</nav>

<div class="kk-page-header">
  <div>
    <h1>All Albums</h1>
    <p>Explore full albums and curated collections — search by name or artist and sort it your way.</p>
  </div>
  <p class="kk-page-count"><strong data-listing-count>{{ $albums->count() }}</strong> albums</p>
</div>

<div class="kk-toolbar">
  <div class="kk-toolbar-row">
    <form class="kk-toolbar-search" data-listing-search-form>
      <input type="search" placeholder="Search albums or artists..." aria-label="Search albums" data-listing-search>
      <button type="submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>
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
  <div class="kk-section-head">
    <h2>Albums</h2>
    <a href="albums.html" class="kk-view-all">View All <i class="fa-solid fa-chevron-right"></i></a>
  </div>
  <div class="kk-row-scroll-wrap">
    <div class="kk-row-scroll d-flex flex-nowrap" id="albumsRow">

      @forelse ($albums as $al)
      <article class="kk-album-card" data-year="{{ $al->release_year }}">
        <div class="kk-album-art" style="background-image: url('{{ $al->cover_image ? asset('storage/'.$al->cover_image) : asset('Website_Assets/Images/1_album.png') }}');">

           <button class="kk-play-overlay" aria-label="Play {{ $al->album_name }}"><i class="fa-solid fa-play"></i></button>
        </div>
        <h3 class="kk-card-title">{{ $al->album_name }}</h3>
        <p class="kk-card-sub">{{ $al->artist->artist_name ?? 'Various Artists' }} &middot; {{ $al->release_year ?? '-' }}</p>
      </article>
      @empty
      <p>No albums added yet.</p>
      @endforelse

    </div>
    <button class="kk-row-arrow" id="albumsNext" aria-label="Scroll albums right"><i class="fa-solid fa-chevron-right"></i></button>
  </div>
</section>

</main>

@endsection