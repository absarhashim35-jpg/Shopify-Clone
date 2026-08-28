const bottomBar = document.getElementById("kk_Player_Bar");
const sideBar = document.getElementById("kk_Now_Playing_Panel");
let close = document.getElementById("Close");
const miniPlayer = document.getElementById("kkMiniPlayer");
const miniFullBtn = document.getElementById("miniFullBtn");

const comment = document.getElementById("comment");
const musicCommentsSidebar = document.getElementById("musicCommentsSidebar");
const musicCommentsClose = document.getElementById('musicCommentsClose');

const kkNowPlayingArt = document.getElementById("kkNowPlayingArt");
const kkNowPlayingVideoEl = document.getElementById("kkNowPlayingVideo");
const audioElRef = document.getElementById("kkAudio");
const queue = document.getElementById("queue");
const music_queue = document.querySelector(".music-queue");
const close_queue = document.querySelector(".music-queue-close");

const searchToggleBtn = document.querySelector(".kk-search-toggle");
const searchMobileForm = document.querySelector(".kk-search-mobile");

if (searchToggleBtn && searchMobileForm) {
    searchToggleBtn.addEventListener("click", () => {
        searchMobileForm.classList.toggle("is-open");
    });
}

window.openPlayerSidebar = function () {

    clearPanels();

    sideBar.classList.add("is-active");
    document.body.classList.add("kk-sidebar-open");

    bottomBar.classList.add("is-active");
    miniPlayer.classList.remove("show");
};


function clearPanels() {

    sideBar.classList.remove("is-active");
    music_queue.classList.remove("is-active");
    musicCommentsSidebar.classList.remove("active");

    document.body.classList.remove(
        "kk-sidebar-open",
        "kk-queue-open",
        "kk-comments-open"
    );
}


function openQueue() {

    clearPanels();

    music_queue.classList.add("is-active");
    document.body.classList.add("kk-queue-open");
}


function closeQueueOpenSidebar() {

    clearPanels();

    sideBar.classList.add("is-active");
    document.body.classList.add("kk-sidebar-open");
}


function openComments() {

    clearPanels();

    musicCommentsSidebar.classList.add("active");
    document.body.classList.add("kk-comments-open");
}


function closeCommentsOpenSidebar() {

    clearPanels();

    sideBar.classList.add("is-active");
    document.body.classList.add("kk-sidebar-open");
}

comment.addEventListener("click", () => {

    openComments();

});


musicCommentsClose.addEventListener("click", () => {
    closeCommentsOpenSidebar();

});

close.addEventListener("click", () => {

    clearPanels();

    bottomBar.classList.remove("is-active");

    miniPlayer.classList.add("show");

});

miniFullBtn.addEventListener("click", () => {

    bottomBar.classList.add("is-active");
    miniPlayer.classList.remove("show");

    openPlayerSidebar();

});

queue.addEventListener("click", () => {

    if (currentAlbumId) {

        songQueue.style.display = "flex";
        videoQueue.style.display = "flex";

    } else if (currentMediaType === "video") {

        songQueue.style.display = "none";
        videoQueue.style.display = "flex";

    } else {

        songQueue.style.display = "flex";
        videoQueue.style.display = "none";

    }

    openQueue();

});

close_queue.addEventListener("click", () => {

    closeQueueOpenSidebar();

});

const heroSlides = (
    window.kkHeroSlides && window.kkHeroSlides.length
) ? window.kkHeroSlides : [
    {
        badge: "Latest Release",
        title: "Lost In Love",
        artist: "Arijit Singh",
        description:
            "Feel the magic of the voice that touches millions of hearts.",
        image: "https://images.pexels.com/photos/12653574/pexels-photo-12653574.jpeg?auto=compress&cs=tinysrgb&w=1600",
        video: null
    },
    {
        badge: "Trending Now",
        title: "Midnight Melody",
        artist: "Jubin Nautiyal",
        description:
            "A soulful journey through sound, crafted for late-night listening.",
        image: "https://images.pexels.com/photos/16118361/pexels-photo-16118361.jpeg?auto=compress&cs=tinysrgb&w=1600",
        video: null
    }
];

const heroTrack = document.getElementById("heroTrack");
const heroNext = document.getElementById("heroNext");
const heroPrev = document.getElementById("heroPrev");

let currentSlide = 0;

if (heroTrack) {

    function renderSlider() {

        const slide = heroSlides[currentSlide];
        const hasVideo = !!slide.video;

        heroTrack.innerHTML = `
            <article
                class="kk-hero-slide is-active"
                style="--slide-img:url('${slide.image}')"
            >

                <div class="kk-hero-overlay"></div>

                <div class="kk-hero-content">

                    <span class="kk-badge-latest">
                        ${slide.badge}
                    </span>

                    <h1 class="kk-hero-title">
                        ${slide.title}
                    </h1>

                    <p class="kk-hero-artist">
                        ${slide.artist}
                    </p>

                    <p class="kk-hero-desc">
                        ${slide.description}
                    </p>

                    <div class="kk-hero-actions">

                        <button
                            class="kk-btn kk-btn-play"
                            id="heroPlayBtn"
                        >
                            <i class="fa-solid fa-play"></i>
                            Play Now
                        </button>

                       ${hasVideo ? `
    <button
        class="kk-btn kk-btn-watch"
        id="heroWatchBtn"

        data-video-src="${slide.video.src}"
        data-video-title="${slide.video.title}"
        data-video-id="${slide.video.id}"

        data-artist-id="${slide.video.artist_id}"
        data-album-id="${slide.video.album_id}"

        data-video-artist="${slide.video.artist}"
        data-video-artistbio="${slide.video.artistbio}"

        data-video-image="${slide.video.image}"
        data-video-artistimg="${slide.video.artistimg}"

        aria-label="Play ${slide.video.title}"
    >
        <i class="fa-solid fa-video"></i>
        Watch Video
    </button>
` : ''}

                    </div>

                </div>

            </article>
        `;

        const playBtn = document.getElementById("heroPlayBtn");

        if (playBtn) {

            playBtn.addEventListener("click", () => {

                if (slide.video) {

                    playVideo({
                        dataset: {
                           videoSrc: slide.video,
                        videoTitle: slide.title,
                        videoArtist: slide.artist_name || slide.artist,
                        videoArtistId: slide.artist_id || "",
                        videoArtistBio: slide.artist_bio || "",
                        videoArtistImg: slide.artist_image || "",
                        videoImage: slide.video_thumbnail || slide.image,
                        videoId: slide.video_id || ('hero-' + currentSlide)
                        }
                    });

                } else {

                    console.log("Is hero slide ke liye video available nahi hai.");

                }

            });

        }

       const watchBtn = document.getElementById("heroWatchBtn");

if (watchBtn) {

    watchBtn.addEventListener("click", () => {

        playVideo(watchBtn);

    });

}
    }

    renderSlider();

    heroNext.addEventListener("click", () => {

        currentSlide++;

        if (currentSlide >= heroSlides.length) {
            currentSlide = 0;
        }

        renderSlider();

    });

    heroPrev.addEventListener("click", () => {

        currentSlide--;

        if (currentSlide < 0) {
            currentSlide = heroSlides.length - 1;
        }

        renderSlider();

    });

    setInterval(() => {

        currentSlide++;

        if (currentSlide >= heroSlides.length) {
            currentSlide = 0;
        }

        renderSlider();

    }, 3000);

}


let modal = document.getElementById("kk_NowPlaying_Full");
let expend_btn = document.getElementById("kkExpandBtn");
let minimize_btn = document.getElementById("kkNpfMinimize");

expend_btn.addEventListener("click", () => {
    modal.className = "kk-npf-overlay is-active ";
    if (currentMediaType === "video") {
        showVideoInFullPage();
    }
});

minimize_btn.addEventListener("click", () => {
    modal.className = "kk-npf-overlay";
    if (currentMediaType === "video") {
        restoreVideoToSidebar();
    }
});