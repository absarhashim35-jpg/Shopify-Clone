let playBtn = document.querySelector(".kk-player-play");
const currentTime = document.getElementById("currentTime");
const duration = document.getElementById("duration");
const seek = document.getElementById("kkSeek");
const seekFill = document.getElementById("kkSeekFill");
let progress_bar = document.getElementById("kkBarProgressFill");
const volumeTrack = document.getElementById("volumeTrack");
const volumeFill = document.getElementById("volumeFill");
let volumeIcon = document.getElementById("volumeIcon");
const repeatBtn = document.querySelector(".kk-player-repeat");
const miniPlayBtn = document.getElementById("miniPlayBtn");
const miniPrevBtn = document.getElementById("miniPrevBtn");
const miniNextBtn = document.getElementById("miniNextBtn");
const kkVideoPlayer = document.getElementById("kkVideoPlayer");
const kkVideoSource = document.getElementById("kkVideoSource");

const kkVideoPlayBtn = document.getElementById("kkVideoPlayBtn");
const kkVideoMainPlay = document.getElementById("kkVideoMainPlay");

const kkVideoTitle = document.getElementById("kkVideoTitle");
const kkVideoArtist = document.getElementById("kkVideoArtist");

const kkVideoCurrentTime = document.getElementById("kkVideoCurrentTime");
const kkVideoDuration = document.getElementById("kkVideoDuration");

const kkVideoSeek = document.getElementById("kkVideoSeek");
const kkVideoSeekFill = document.getElementById("kkVideoSeekFill");

const kkVideoOverlay = document.getElementById("kkVideoOverlay");

const player = new Plyr("#kkAudio", {
    controls: [],
});

player.volume = 0.5;
volumeFill.style.width = "50%";
volumeIcon.className = "fa-solid fa-volume-high";

playBtn.addEventListener("click", () => {
    if (player.playing) {
        player.pause();
        playBtn.innerHTML = `<i class="fa-solid fa-play"></i>`;
    } else {
        player.play();
        playBtn.innerHTML = `<i class="fa-solid fa-pause"></i>`;
    }
});

player.on("timeupdate", () => {
    let minutes = Math.floor(player.currentTime / 60);
    let seconds = Math.floor(player.currentTime % 60);
    if (seconds < 10) {
        seconds = "0" + seconds;
    }
    currentTime.innerHTML = minutes + ":" + seconds;

    let percentage = (player.currentTime / player.duration) * 100;
    seekFill.style.width = percentage + "%";
    progress_bar.style.width = percentage + "%";
    seekFill.style.background = "#FF1F3D";
});

player.on("loadedmetadata", () => {
    let minutes = Math.floor(player.duration / 60);
    let seconds = Math.floor(player.duration % 60);
    if (seconds < 10) {
        seconds = "0" + seconds;
    }
    duration.innerHTML = minutes + ":" + seconds;
});

seek.addEventListener("click", (e) => {
    let newTime = (e.offsetX / seek.clientWidth) * player.duration;
    player.currentTime = newTime;
});

volumeTrack.addEventListener("click", (e) => {
    let volume = e.offsetX / volumeTrack.clientWidth;
    player.volume = volume;
    volumeFill.style.width = volume * 100 + "%";
    volumeFill.style.background = "#FF1F3D";

    if (volume == 0) {
        volumeIcon.className = "fa-solid fa-volume-xmark";
    } else if (volume <= 0.5) {
        volumeIcon.className = "fa-solid fa-volume-low";
    } else {
        volumeIcon.className = "fa-solid fa-volume-high";
    }
});

volumeIcon.addEventListener("click", () => {
    if (player.volume > 0) {
        volumeIcon.className = "fa-solid fa-volume-xmark";
        lastVolume = player.volume;
        player.volume = 0;
        volumeFill.style.width = "0%";
    } else {
        player.volume = lastVolume;
        volumeFill.style.width = lastVolume * 100 + "%";

        if (lastVolume > 0) {
            volumeIcon.className = "fa-solid fa-volume-xmark";
        } else if (lastVolume <= 0.5) {
            volumeIcon.className = "fa-solid fa-volume-low";
        } else {
            volumeIcon.className = "fa-solid fa-volume-high";
        }
    }
});

let isRepeat = false;
repeatBtn.addEventListener("click", () => {
    if (isRepeat == true) {
        isRepeat = false;
        repeatBtn.style.color = "#bdbdbd";
    } else {
        isRepeat = true;
        repeatBtn.style.color = "#FF1F3D";
    }
});
player.on("ended", () => {
    if (isRepeat) {
        player.currentTime = 0;
        player.play();
    } else {
        playBtn.innerHTML = `<i class="fa-solid fa-play"></i>`;
    }
});

miniPlayBtn.addEventListener("click", () => {
    if (player.playing) {
        player.pause();
        miniPlayBtn.innerHTML = `<i class="fa-solid fa-play"></i>`;
    } else {
        player.play();
        miniPlayBtn.innerHTML = `<i class="fa-solid fa-pause"></i>`;
    }
});

miniPrevBtn.addEventListener("click", () => {
    console.log("Previous Song");
});

miniNextBtn.addEventListener("click", () => {
    console.log("Next Song");
});

miniFullBtn.addEventListener("click", () => {
    openPlayerSidebar();
});


function openVideoSidebar(video, title, artist) {

    kkVideoSource.src = video;

    kkVideoTitle.textContent = title;
    kkVideoArtist.textContent = artist;

    kkVideoPlayer.load();

    sideBar.classList.add("is-active");
    bottomBar.classList.add("is-active");

    miniPlayer.classList.remove("show");

    kkVideoPlayer.play();

    kkVideoMainPlay.innerHTML =
        `<i class="fa-solid fa-pause"></i>`;

    kkVideoPlayBtn.innerHTML =
        `<i class="fa-solid fa-pause"></i>`;
}


function closeVideoSidebar() {

    sideBar.classList.remove("is-active");

    if (!kkVideoPlayer.paused) {
        miniPlayer.classList.add("show");
    }
}


function toggleVideoPlay() {

    if (kkVideoPlayer.paused) {

        kkVideoPlayer.play();

        kkVideoMainPlay.innerHTML =
            `<i class="fa-solid fa-pause"></i>`;

        kkVideoPlayBtn.innerHTML =
            `<i class="fa-solid fa-pause"></i>`;

    } else {

        kkVideoPlayer.pause();

        kkVideoMainPlay.innerHTML =
            `<i class="fa-solid fa-play"></i>`;

        kkVideoPlayBtn.innerHTML =
            `<i class="fa-solid fa-play"></i>`;
    }
}


kkVideoMainPlay.addEventListener("click", toggleVideoPlay);

kkVideoPlayBtn.addEventListener("click", toggleVideoPlay);


kkVideoPlayer.addEventListener("timeupdate", () => {

    if (!kkVideoPlayer.duration) return;

    const percentage =
        (kkVideoPlayer.currentTime / kkVideoPlayer.duration) * 100;

    kkVideoSeekFill.style.width = percentage + "%";

    let minutes = Math.floor(kkVideoPlayer.currentTime / 60);
    let seconds = Math.floor(kkVideoPlayer.currentTime % 60);

    if (seconds < 10) {
        seconds = "0" + seconds;
    }

    kkVideoCurrentTime.textContent =
        minutes + ":" + seconds;
});


kkVideoPlayer.addEventListener("loadedmetadata", () => {

    let minutes = Math.floor(kkVideoPlayer.duration / 60);
    let seconds = Math.floor(kkVideoPlayer.duration % 60);

    if (seconds < 10) {
        seconds = "0" + seconds;
    }

    kkVideoDuration.textContent =
        minutes + ":" + seconds;
});


kkVideoSeek.addEventListener("click", (e) => {

    const percentage =
        e.offsetX / kkVideoSeek.clientWidth;

    kkVideoPlayer.currentTime =
        percentage * kkVideoPlayer.duration;
});


kkVideoPlayer.addEventListener("play", () => {

    kkVideoMainPlay.innerHTML =
        `<i class="fa-solid fa-pause"></i>`;

    kkVideoPlayBtn.innerHTML =
        `<i class="fa-solid fa-pause"></i>`;
});


kkVideoPlayer.addEventListener("pause", () => {

    kkVideoMainPlay.innerHTML =
        `<i class="fa-solid fa-play"></i>`;

    kkVideoPlayBtn.innerHTML =
        `<i class="fa-solid fa-play"></i>`;
});