@extends('Website._master')
@section('body')
<main>

<nav class="kk-breadcrumb" aria-label="Breadcrumb">
  <a href="index.html">Home</a>
  <i class="fa-solid fa-chevron-right"></i>
  <span>Videos</span>
</nav>

<div class="kk-page-header">
  <div>
    <h1>All Videos</h1>
    <p>Watch official music videos from your favourite artists — filter by genre, search, and sort it your way.</p>
  </div>
  <p class="kk-page-count"><strong data-listing-count>5</strong> videos</p>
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
      <input type="search" placeholder="Search videos or artists..." aria-label="Search videos" data-listing-search>
      <button type="submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
    </form>
    <div class="kk-toolbar-sort">
      <label for="videoSort">Sort by</label>
      <select id="videoSort" data-listing-sort>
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
    <h2>Trending Videos</h2>
    <a href="videos.html" class="kk-view-all">View All <i class="fa-solid fa-chevron-right"></i></a>
  </div>
  <div class="kk-row-scroll d-flex flex-nowrap" id="videosRow">

    <article class="kk-video-card">
      <div class="kk-thumb">
        <img src="https://images.pexels.com/photos/29415788/pexels-photo-29415788.jpeg?auto=compress&cs=tinysrgb&w=500&h=340&fit=crop" alt="Raataan Lambiyan video thumbnail" loading="lazy">
       
        <button class="kk-play-overlay" aria-label="Play Raataan Lambiyan video"><i class="fa-solid fa-play"></i></button>
      </div>
      <div class="kk-card-info kk-card-info-video">
        <h3 class="kk-card-title">Raataan Lambiyan</h3>
        <p class="kk-card-sub">Jubin Nautiyal</p>
      </div>
    </article>

    <article class="kk-video-card">
      <div class="kk-thumb">
        <img src="https://images.pexels.com/photos/34570608/pexels-photo-34570608.jpeg?auto=compress&cs=tinysrgb&w=500&h=340&fit=crop" alt="Kesariya official video thumbnail" loading="lazy">
        <button class="kk-play-overlay" aria-label="Play Kesariya official video"><i class="fa-solid fa-play"></i></button>
        
      </div>
      <div class="kk-card-info kk-card-info-video">
        <h3 class="kk-card-title">Kesariya (Official Video)</h3>
        <p class="kk-card-sub">Arijit Singh</p>
      </div>
    </article>

    <article class="kk-video-card">
      <div class="kk-thumb">
        <img src="https://images.pexels.com/photos/6338497/pexels-photo-6338497.jpeg?auto=compress&cs=tinysrgb&w=500&h=340&fit=crop" alt="Humnava Mere video thumbnail" loading="lazy">
       
        <button class="kk-play-overlay" aria-label="Play Humnava Mere video"><i class="fa-solid fa-play"></i></button>
      </div>
      <div class="kk-card-info kk-card-info-video">
        <h3 class="kk-card-title">Humnava Mere (Video)</h3>
        <p class="kk-card-sub">Jubin Nautiyal</p>
      </div>
    </article>

    <article class="kk-video-card">
      <div class="kk-thumb">
        <img src="https://images.pexels.com/photos/16118366/pexels-photo-16118366.jpeg?auto=compress&cs=tinysrgb&w=500&h=340&fit=crop" alt="Wafa Na Raas Aayi video thumbnail" loading="lazy">
        <button class="kk-play-overlay" aria-label="Play Wafa Na Raas Aayi video"><i class="fa-solid fa-play"></i></button>
      </div>
      <div class="kk-card-info kk-card-info-video">
        <h3 class="kk-card-title">Wafa Na Raas Aayi</h3>
        <p class="kk-card-sub">Jubin Nautiyal</p>
      </div>
    </article>

    <article class="kk-video-card">
      <div class="kk-thumb">
        <img src="https://images.pexels.com/photos/16118368/pexels-photo-16118368.jpeg?auto=compress&cs=tinysrgb&w=500&h=340&fit=crop" alt="Jhoom video thumbnail" loading="lazy">
        <button class="kk-play-overlay" aria-label="Play Jhoom video"><i class="fa-solid fa-play"></i></button>
      </div>
      <div class="kk-card-info kk-card-info-video">
        <h3 class="kk-card-title">Jhoom (Video)</h3>
        <p class="kk-card-sub">Ali Zafar</p>
      </div>
    </article>

  </div>
</section>

</main>

@endsection