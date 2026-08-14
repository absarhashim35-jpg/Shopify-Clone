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
                <article class="kk-song-card">
                    <div class="kk-thumb">
                        <img src="https://images.pexels.com/photos/29192789/pexels-photo-29192789.jpeg?auto=compress&cs=tinysrgb&w=500&h=340&fit=crop"
                            alt="Kesariya thumbnail" loading="lazy" />

                        <button class="kk-play-overlay" aria-label="Play Kesariya">
                            <i class="fa-solid fa-play"></i>
                        </button>
                    </div>
                    <div class="kk-card-info">
                        <div>
                            <h3 class="kk-card-title">Kesariya</h3>
                            <p class="kk-card-sub">Arijit Singh</p>
                        </div>
                        <div class="dropdown">
                            <button class="kk-dots" data-bs-toggle="dropdown" aria-label="More options">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end kk-dropdown">
                                <li>
                                    <a class="dropdown-item" href="#"><i class="fa-solid fa-plus"></i>Add to
                                        Playlist</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#"><i class="fa-solid fa-share"></i>Share</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#"><i class="fa-solid fa-download"></i>Download</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </article>

                <article class="kk-song-card">
                    <div class="kk-thumb">
                        <img src="https://images.pexels.com/photos/29606422/pexels-photo-29606422.jpeg?auto=compress&cs=tinysrgb&w=500&h=340&fit=crop"
                            alt="Humnava Mere thumbnail" loading="lazy" />

                        <button class="kk-play-overlay" aria-label="Play Humnava Mere">
                            <i class="fa-solid fa-play"></i>
                        </button>
                    </div>
                    <div class="kk-card-info">
                        <div>
                            <h3 class="kk-card-title">Humnava Mere</h3>
                            <p class="kk-card-sub">Jubin Nautiyal</p>
                        </div>
                        <div class="dropdown">
                            <button class="kk-dots" data-bs-toggle="dropdown" aria-label="More options">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end kk-dropdown">
                                <li>
                                    <a class="dropdown-item" href="#"><i class="fa-solid fa-plus"></i>Add to
                                        Playlist</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#"><i class="fa-solid fa-share"></i>Share</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#"><i class="fa-solid fa-download"></i>Download</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </article>

                <article class="kk-song-card">
                    <div class="kk-thumb">
                        <img src="https://images.pexels.com/photos/9157676/pexels-photo-9157676.jpeg?auto=compress&cs=tinysrgb&w=500&h=340&fit=crop"
                            alt="Raataan Lambiyan thumbnail" loading="lazy" />

                        <button class="kk-play-overlay" aria-label="Play Raataan Lambiyan">
                            <i class="fa-solid fa-play"></i>
                        </button>
                    </div>
                    <div class="kk-card-info">
                        <div>
                            <h3 class="kk-card-title">Raataan Lambiyan</h3>
                            <p class="kk-card-sub">Jubin Nautiyal</p>
                        </div>
                        <div class="dropdown">
                            <button class="kk-dots" data-bs-toggle="dropdown" aria-label="More options">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end kk-dropdown">
                                <li>
                                    <a class="dropdown-item" href="#"><i class="fa-solid fa-plus"></i>Add to
                                        Playlist</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#"><i class="fa-solid fa-share"></i>Share</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#"><i class="fa-solid fa-download"></i>Download</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </article>

                <article class="kk-song-card">
                    <div class="kk-thumb">
                        <img src="https://images.pexels.com/photos/30367957/pexels-photo-30367957.jpeg?auto=compress&cs=tinysrgb&w=500&h=340&fit=crop"
                            alt="Wafa Na Raas Aayi thumbnail" loading="lazy" />
                        <button class="kk-play-overlay" aria-label="Play Wafa Na Raas Aayi">
                            <i class="fa-solid fa-play"></i>
                        </button>
                    </div>
                    <div class="kk-card-info">
                        <div>
                            <h3 class="kk-card-title">Wafa Na Raas Aayi</h3>
                            <p class="kk-card-sub">Jubin Nautiyal</p>
                        </div>
                        <div class="dropdown">
                            <button class="kk-dots" data-bs-toggle="dropdown" aria-label="More options">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end kk-dropdown">
                                <li>
                                    <a class="dropdown-item" href="#"><i class="fa-solid fa-plus"></i>Add to
                                        Playlist</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#"><i class="fa-solid fa-share"></i>Share</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#"><i
                                            class="fa-solid fa-download"></i>Download</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </article>

                <article class="kk-song-card">
                    <div class="kk-thumb">
                        <img src="https://images.pexels.com/photos/12178530/pexels-photo-12178530.jpeg?auto=compress&cs=tinysrgb&w=500&h=340&fit=crop"
                            alt="Pal Pal Dil Ke Paas thumbnail" loading="lazy" />

                        <button class="kk-play-overlay" aria-label="Play Pal Pal Dil Ke Paas">
                            <i class="fa-solid fa-play"></i>
                        </button>
                    </div>
                    <div class="kk-card-info">
                        <div>
                            <h3 class="kk-card-title">Pal Pal Dil Ke Paas</h3>
                            <p class="kk-card-sub">Arijit Singh</p>
                        </div>
                        <div class="dropdown">
                            <button class="kk-dots" data-bs-toggle="dropdown" aria-label="More options">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end kk-dropdown">
                                <li>
                                    <a class="dropdown-item" href="#"><i class="fa-solid fa-plus"></i>Add to
                                        Playlist</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#"><i class="fa-solid fa-share"></i>Share</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#"><i
                                            class="fa-solid fa-download"></i>Download</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section class="kk-section">
            <div class="kk-section-head">
                <h2>Trending Videos</h2>
                <a href="{{ route('videos') }}" class="kk-view-all">View All <i
                        class="fa-solid fa-chevron-right"></i></a>
            </div>
            <div class="kk-row-scroll d-flex flex-nowrap" id="videosRow">
                <article class="kk-video-card">
                    <div class="kk-thumb">
                        <img src="https://images.pexels.com/photos/29415788/pexels-photo-29415788.jpeg?auto=compress&cs=tinysrgb&w=500&h=340&fit=crop"
                            alt="Raataan Lambiyan video thumbnail" loading="lazy" />

                        <button onclick="openVideoSidebar()" class="kk-play-video" aria-label="Play Raataan Lambiyan video">
                            <i class="fa-solid fa-play"></i>
                        </button>
                    </div>
                    <div class="kk-card-info kk-card-info-video">
                        <h3 class="kk-card-title">Raataan Lambiyan</h3>
                        <p class="kk-card-sub">Jubin Nautiyal</p>
                    </div>
                </article>

                <article class="kk-video-card">
                    <div class="kk-thumb">
                        <img src="https://images.pexels.com/photos/34570608/pexels-photo-34570608.jpeg?auto=compress&cs=tinysrgb&w=500&h=340&fit=crop"
                            alt="Kesariya official video thumbnail" loading="lazy" />
                        <button class="kk-play-overlay" aria-label="Play Kesariya official video">
                            <i class="fa-solid fa-play"></i>
                        </button>
                    </div>
                    <div class="kk-card-info kk-card-info-video">
                        <h3 class="kk-card-title">Kesariya (Official Video)</h3>
                        <p class="kk-card-sub">Arijit Singh</p>
                    </div>
                </article>

                <article class="kk-video-card">
                    <div class="kk-thumb">
                        <img src="https://images.pexels.com/photos/6338497/pexels-photo-6338497.jpeg?auto=compress&cs=tinysrgb&w=500&h=340&fit=crop"
                            alt="Humnava Mere video thumbnail" loading="lazy" />

                        <button class="kk-play-overlay" aria-label="Play Humnava Mere video">
                            <i class="fa-solid fa-play"></i>
                        </button>
                    </div>
                    <div class="kk-card-info kk-card-info-video">
                        <h3 class="kk-card-title">Humnava Mere (Video)</h3>
                        <p class="kk-card-sub">Jubin Nautiyal</p>
                    </div>
                </article>

                <article class="kk-video-card">
                    <div class="kk-thumb">
                        <img src="https://images.pexels.com/photos/16118366/pexels-photo-16118366.jpeg?auto=compress&cs=tinysrgb&w=500&h=340&fit=crop"
                            alt="Wafa Na Raas Aayi video thumbnail" loading="lazy" />
                        <button class="kk-play-overlay" aria-label="Play Wafa Na Raas Aayi video">
                            <i class="fa-solid fa-play"></i>
                        </button>
                    </div>
                    <div class="kk-card-info kk-card-info-video">
                        <h3 class="kk-card-title">Wafa Na Raas Aayi</h3>
                        <p class="kk-card-sub">Jubin Nautiyal</p>
                    </div>
                </article>

                <article class="kk-video-card">
                    <div class="kk-thumb">
                        <img src="https://images.pexels.com/photos/16118368/pexels-photo-16118368.jpeg?auto=compress&cs=tinysrgb&w=500&h=340&fit=crop"
                            alt="Jhoom video thumbnail" loading="lazy" />
                        <button class="kk-play-overlay" aria-label="Play Jhoom video">
                            <i class="fa-solid fa-play"></i>
                        </button>
                    </div>
                    <div class="kk-card-info kk-card-info-video">
                        <h3 class="kk-card-title">Jhoom (Video)</h3>
                        <p class="kk-card-sub">Ali Zafar</p>
                    </div>
                </article>
            </div>
        </section>

        <section class="kk-section">
            <div class="kk-section-head">
                <h2>Albums</h2>
                <a href="{{ route('albums') }}" class="kk-view-all">View All <i
                        class="fa-solid fa-chevron-right"></i></a>
            </div>
            <div class="kk-row-scroll-wrap">
                <div class="kk-row-scroll d-flex flex-nowrap" id="albumsRow">
                    <article class="kk-album-card">
                        <div class="kk-album-art"
                           style="background-image: url('{{ asset('Website_Assets/Images/1_album.png') }}');">
                            <button class="kk-play-overlay" aria-label="Play Kesariya">
                                <i class="fa-solid fa-play"></i>
                            </button>
                        </div>
                        <h3 class="kk-card-title">Saiyaara</h3>
                        <p class="kk-card-sub">Various Artists</p>
                    </article>

                    <article class="kk-album-card">
                        <div class="kk-album-art"
                            style="background-image: url('{{ asset('Website_Assets/Images/1_album.png') }}');">
                            <button class="kk-play-overlay" aria-label="Play Kesariya">
                                <i class="fa-solid fa-play"></i>
                            </button>
                        </div>
                        <h3 class="kk-card-title">Saiyaara</h3>
                        <p class="kk-card-sub">Various Artists</p>
                    </article>
                    <article class="kk-album-card">
                        <div class="kk-album-art"
                            style="background-image: url('{{ asset('Website_Assets/Images/1_album.png') }}');">
                            <button class="kk-play-overlay" aria-label="Play Kesariya">
                                <i class="fa-solid fa-play"></i>
                            </button>
                        </div>
                        <h3 class="kk-card-title">Saiyaara</h3>
                        <p class="kk-card-sub">Various Artists</p>
                    </article>
                    <article class="kk-album-card">
                        <div class="kk-album-art"
                            style="background-image: url('{{ asset('Website_Assets/Images/1_album.png') }}');">
                            <button class="kk-play-overlay" aria-label="Play Kesariya">
                                <i class="fa-solid fa-play"></i>
                            </button>
                        </div>
                        <h3 class="kk-card-title">Saiyaara</h3>
                        <p class="kk-card-sub">Various Artists</p>
                    </article>
                    <article class="kk-album-card">
                        <div class="kk-album-art"
                       style="background-image: url('{{ asset('Website_Assets/Images/1_album.png') }}');">
                            <button class="kk-play-overlay" aria-label="Play Kesariya">
                                <i class="fa-solid fa-play"></i>
                            </button>
                        </div>
                        <h3 class="kk-card-title">Saiyaara</h3>
                        <p class="kk-card-sub">Various Artists</p>
                    </article>
                </div>
                <button class="kk-row-arrow" id="albumsNext" aria-label="Scroll albums right">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
        </section>

        <section class="kk-section">
            <div class="kk-section-head">
                <h2>Popular Artists</h2>
                <a href="#" class="kk-view-all">View All <i class="fa-solid fa-chevron-right"></i></a>
            </div>
            <div class="kk-row-scroll-wrap">
                <div class="kk-row-scroll kk-artist-row d-flex flex-nowrap" id="artistsRow">
                    <article class="kk-artist-card">
                        <div class="kk-artist-photo">
                            <img src="{{ asset('Website_Assets/Images/arjit_singh.webp') }}" alt="Arijit Singh" loading="lazy" />
                        </div>
                        <h3 class="kk-card-title">Arijit Singh</h3>
                        <p class="kk-card-meta">154 Songs</p>
                    </article>

                    <article class="kk-artist-card">
                        <div class="kk-artist-photo">
                            <img src="https://images.pexels.com/photos/31428279/pexels-photo-31428279.jpeg?auto=compress&cs=tinysrgb&w=300&h=300&fit=crop"
                                alt="Jubin Nautiyal" loading="lazy" />
                        </div>
                        <h3 class="kk-card-title">Jubin Nautiyal</h3>
                        <p class="kk-card-meta">98 Songs</p>
                    </article>

                    <article class="kk-artist-card">
                        <div class="kk-artist-photo">
                            <img src="https://images.pexels.com/photos/34659019/pexels-photo-34659019.jpeg?auto=compress&cs=tinysrgb&w=300&h=300&fit=crop"
                                alt="Atif Aslam" loading="lazy" />
                        </div>
                        <h3 class="kk-card-title">Atif Aslam</h3>
                        <p class="kk-card-meta">128 Songs</p>
                    </article>

                    <article class="kk-artist-card">
                        <div class="kk-artist-photo">
                            <img src="https://images.pexels.com/photos/12448173/pexels-photo-12448173.jpeg?auto=compress&cs=tinysrgb&w=300&h=300&fit=crop"
                                alt="Shreya Ghoshal" loading="lazy" />
                        </div>
                        <h3 class="kk-card-title">Shreya Ghoshal</h3>
                        <p class="kk-card-meta">112 Songs</p>
                    </article>

                    <article class="kk-artist-card">
                        <div class="kk-artist-photo">
                            <img src="https://images.pexels.com/photos/5650947/pexels-photo-5650947.jpeg?auto=compress&cs=tinysrgb&w=300&h=300&fit=crop"
                                alt="Neha Kakkar" loading="lazy" />
                        </div>
                        <h3 class="kk-card-title">Neha Kakkar</h3>
                        <p class="kk-card-meta">94 Songs</p>
                    </article>

                    <article class="kk-artist-card">
                        <div class="kk-artist-photo">
                            <img src="https://images.pexels.com/photos/29084948/pexels-photo-29084948.jpeg?auto=compress&cs=tinysrgb&w=300&h=300&fit=crop"
                                alt="Darshan Raval" loading="lazy" />
                        </div>
                        <h3 class="kk-card-title">Darshan Raval</h3>
                        <p class="kk-card-meta">87 Songs</p>
                    </article>

                    <article class="kk-artist-card">
                        <div class="kk-artist-photo">
                            <img src="https://images.pexels.com/photos/3574678/pexels-photo-3574678.jpeg?auto=compress&cs=tinysrgb&w=300&h=300&fit=crop"
                                alt="Armaan Malik" loading="lazy" />
                        </div>
                        <h3 class="kk-card-title">Armaan Malik</h3>
                        <p class="kk-card-meta">78 Songs</p>
                    </article>

                    <article class="kk-artist-card">
                        <div class="kk-artist-photo">
                            <img src="https://images.pexels.com/photos/30929645/pexels-photo-30929645.jpeg?auto=compress&cs=tinysrgb&w=300&h=300&fit=crop"
                                alt="Guru Randhawa" loading="lazy" />
                        </div>
                        <h3 class="kk-card-title">Guru Randhawa</h3>
                        <p class="kk-card-meta">65 Songs</p>
                    </article>
                </div>
                <button class="kk-row-arrow" id="artistsNext" aria-label="Scroll artists right">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
        </section>

        <section class="kk-section">
            <div class="kk-section-head">
                <h2>Browse by Genre</h2>
                <a href="#" class="kk-view-all">View All <i class="fa-solid fa-chevron-right"></i></a>
            </div>
            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-8 g-3 kk-genre-grid">
                <div class="col">
                    <a href="#" class="kk-genre-card kk-genre-pop">
                        <span class="kk-genre-glow"></span>
                        <h3>Pop</h3>
                        <p>1200+ Songs</p>
                    </a>
                </div>

                <div class="col">
                    <a href="#" class="kk-genre-card kk-genre-rock">
                        <span class="kk-genre-glow"></span>
                        <h3>Rock</h3>
                        <p>1100+ Songs</p>
                    </a>
                </div>

                <div class="col">
                    <a href="#" class="kk-genre-card kk-genre-hiphop">
                        <span class="kk-genre-glow"></span>
                        <h3>Hip Hop</h3>
                        <p>900+ Songs</p>
                    </a>
                </div>

                <div class="col">
                    <a href="#" class="kk-genre-card kk-genre-punjabi">
                        <span class="kk-genre-glow"></span>
                        <h3>Punjabi</h3>
                        <p>1400+ Songs</p>
                    </a>
                </div>

                <div class="col">
                    <a href="#" class="kk-genre-card kk-genre-edm">
                        <span class="kk-genre-glow"></span>
                        <h3>EDM</h3>
                        <p>800+ Songs</p>
                    </a>
                </div>

                <div class="col">
                    <a href="#" class="kk-genre-card kk-genre-romantic">
                        <span class="kk-genre-glow"></span>
                        <h3>Romantic</h3>
                        <p>1500+ Songs</p>
                    </a>
                </div>

                <div class="col">
                    <a href="#" class="kk-genre-card kk-genre-acoustic">
                        <span class="kk-genre-glow"></span>
                        <h3>Acoustic</h3>
                        <p>600+ Songs</p>
                    </a>
                </div>

                <div class="col">
                    <a href="#" class="kk-genre-card kk-genre-sad">
                        <span class="kk-genre-glow"></span>
                        <h3>Sad</h3>
                        <p>700+ Songs</p>
                    </a>
                </div>
            </div>
        </section>
    </main>
@endsection
