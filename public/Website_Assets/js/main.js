const bottomBar = document.getElementById("kk_Player_Bar");
const sideBar = document.getElementById("kk_Now_Playing_Panel");
let close = document.getElementById("Close");
const playButtons = document.querySelectorAll(".kk-play-overlay");
const miniPlayer = document.getElementById("kkMiniPlayer");
const miniFullBtn = document.getElementById("miniFullBtn");

playButtons.forEach((button) => {
    button.addEventListener("click", () => {
       bottomBar.classList.add("is-active");
    sideBar.classList.add("is-active");
     miniPlayer.classList.remove("show");
    });
});
close.addEventListener("click", () => {
    bottomBar.classList.remove("is-active");
    sideBar.classList.remove("is-active");
    //
    miniPlayer.classList.add("show");
});
miniFullBtn.addEventListener("click", () => {
  bottomBar.classList.add("is-active");
  sideBar.classList.add("is-active");

  miniPlayer.classList.remove("show");
});

const heroSlides = [
    {
        badge: "Latest Release",
        title: "Lost In Love",
        artist: "Arijit Singh",
        description:
            "Feel the magic of the voice that touches millions of hearts.",
        image: "https://images.pexels.com/photos/12653574/pexels-photo-12653574.jpeg?auto=compress&cs=tinysrgb&w=1600",
    },
    {
        badge: "Trending Now",
        title: "Midnight Melody",
        artist: "Jubin Nautiyal",
        description:
            "A soulful journey through sound, crafted for late-night listening.",
        image: "https://images.pexels.com/photos/16118361/pexels-photo-16118361.jpeg?auto=compress&cs=tinysrgb&w=1600",
    },
    {
        badge: "Editor's Pick",
        title: "Soulful Echoes",
        artist: "Shreya Ghoshal",
        description: "Timeless vocals wrapped in a lush, cinematic soundscape.",
        image: "https://images.pexels.com/photos/10874810/pexels-photo-10874810.jpeg?auto=compress&cs=tinysrgb&w=1600",
    },
    {
        badge: "Fresh Drop",
        title: "Desi Groove",
        artist: "Guru Randhawa",
        description: "High-energy beats built for the dance floor and beyond.",
        image: "https://images.pexels.com/photos/33406913/pexels-photo-33406913.jpeg?auto=compress&cs=tinysrgb&w=1600",
    },
];
const heroTrack = document.getElementById("heroTrack");
const heroNext = document.getElementById("heroNext");
const heroPrev = document.getElementById("heroPrev");

let currentSlide = 0;

function renderSlider() {
    heroTrack.innerHTML = `
    <article class="kk-hero-slide is-active"
    style="--slide-img:url('${heroSlides[currentSlide].image}')">

        <div class="kk-hero-overlay"></div>

        <div class="kk-hero-content">

            <span class="kk-badge-latest">${heroSlides[currentSlide].badge}</span>

            <h1 class="kk-hero-title">${heroSlides[currentSlide].title}</h1>

            <p class="kk-hero-artist">${heroSlides[currentSlide].artist}</p>

            <p class="kk-hero-desc">${heroSlides[currentSlide].description}</p>

            <div class="kk-hero-actions">
                <button class="kk-btn kk-btn-play">
                    <i class="fa-solid fa-play"></i>
                    Play Now
                </button>

                <button class="kk-btn kk-btn-watch">
                    <i class="fa-solid fa-video"></i>
                    Watch Video
                </button>
            </div>

        </div>

    </article>
    `;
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

let modal = document.getElementById("kk_NowPlaying_Full");
let expend_btn = document.getElementById("kkExpandBtn");
let minimize_btn = document.getElementById("kkNpfMinimize");
expend_btn.addEventListener("click", () => {
    modal.className = "kk-npf-overlay is-active ";
});
minimize_btn.addEventListener("click", () => {
    modal.className = "kk-npf-overlay";
});
