const audioEl = document.getElementById("kkAudio");
const videoEl = document.getElementById("kkNowPlayingVideo");

let activeMedia = audioEl;
let currentMediaType = "music";
function stopOtherMedia(media) {

    if (audioEl !== media) {
        audioEl.pause();
    }

    if (videoEl !== media) {
        videoEl.pause();
    }

}

let lastVolume = 0.5;


const playBtn = document.querySelector(".kk-player-play");

const currentTime = document.getElementById("currentTime");
const duration = document.getElementById("duration");

const seek = document.getElementById("kkSeek");
const seekFill = document.getElementById("kkSeekFill");
const progress_bar = document.getElementById("kkBarProgressFill");

const volumeTrack = document.getElementById("volumeTrack");
const volumeFill = document.getElementById("volumeFill");
const volumeIcon = document.getElementById("volumeIcon");

const repeatBtn = document.querySelector(".kk-player-repeat");

const miniPlayBtn = document.getElementById("miniPlayBtn");
const miniPrevBtn = document.getElementById("miniPrevBtn");
const miniNextBtn = document.getElementById("miniNextBtn");
const minithumbnail = document.querySelector(".kk-mini-thumbnail");
const minititle = document.querySelector(".kk-mini-title");
const miniartist = document.querySelector(".kk-mini-artist");

const bottom_bar_title = document.querySelector(".kk-player-title");
const bottom_bar_artist = document.querySelector(".kk-player-artist");
const side_bar_image = document.querySelector("#kkNowPlayingArt");
const bottom_bar_image = document.querySelector(".kk-player-thumb");
const side_bar_artist_name = document.querySelector(".kk-about-artist-name");
const side_bar_artist_image = document.querySelector(".kk-about-artist-avatar");
const side_bar_artist_bio = document.querySelector(".kk-about-artist-bio");

const current_music_image = document.getElementById("currunt_music_image");
const currunt_song_title = document.querySelectorAll(".currunt_song_title");
const currunt_artist_name = document.getElementById("currunt_artist_name");

const page_thumbnail = document.getElementById("kkNpfArt");
const page_artist_image = document.getElementById("kkNpfArtistAvatar");
const page_artist_name = document.getElementById("kkNpfArtistName");
const page_artist_bio = document.getElementById("kkNpfBio");
const page_song_title = document.getElementById("kkNpfTitle");
const page_artist_id = document.querySelectorAll(".artist_id");

const musicCommentForm = document.getElementById('musicCommentForm');
const musicCommentInput = document.getElementById('musicCommentInput');
const musicCommentUrl = musicCommentForm.dataset.commentUrl;
const videoCommentUrl = musicCommentForm.dataset.videoCommentUrl;
const musicRatingSaveUrl = musicCommentForm.dataset.musicRatingSaveUrl;
const videoRatingSaveUrl = musicCommentForm.dataset.videoRatingSaveUrl;
const musicRatingStars = document.querySelectorAll(".rating-star");
const musicRatingText = document.getElementById("musicRatingText");
const commentMusicId = document.getElementById('commentMusicId');
const commentVideoId = document.getElementById('commentVideoId');
const kkNpfArtWrap = document.getElementById("kkNpfArtWrap");
const kkNpfArt = document.getElementById("kkNpfArt");

const kkNpfNextTitle = document.getElementById("kkNpfNextTitle");
const kkNpfNextArtist = document.getElementById("kkNpfNextArtist");
const kkNpfNextThumb = document.getElementById("kkNpfNextThumb");
const kkNpfNextQueueItem = document.getElementById("kkNpfNextQueueItem");

const kkNpfFullscreenBtn = document.getElementById("kkNpfFullscreenBtn");
const kkPrevBtn = document.getElementById("kkPrevBtn");
const kkNextBtn = document.getElementById("kkNextBtn");

const commentUpdateUrl = musicCommentForm.dataset.commentUpdateUrl;
const currentUserId = document.querySelector('meta[name="current-user-id"]')?.getAttribute('content');

let currentAlbumId = null;
let currentAlbumQueue = [];
let currentAlbumIndex = -1;

let currentQueueSrc = null;
let currentCommentType = null;

volumeFill.style.background = "#ff1f3d";

async function saveRating(ratingValue) {

    let currentId = null;
    let saveUrl = null;
    let idKey = null;

    if (currentCommentType === "music") {
        currentId = commentMusicId.value;
        saveUrl = musicRatingSaveUrl;
        idKey = "music_id";
    } else if (currentCommentType === "video") {
        currentId = commentVideoId.value;
        saveUrl = videoRatingSaveUrl;
        idKey = "video_id";
    } else {
        console.log("No media selected");
        return;
    }

    if (!currentId || !saveUrl) {
        console.log("Rating ID or URL missing");
        return;
    }

    const requestData = {
        [idKey]: currentId,
        rating: ratingValue
    };

    try {

        const response = await fetch(saveUrl, {

            method: "POST",

            headers: {
                "X-CSRF-TOKEN":
                    document.querySelector(
                        'meta[name="csrf-token"]'
                    ).getAttribute("content"),

                "Accept": "application/json",

                "Content-Type": "application/json"
            },

            body: JSON.stringify(requestData)

        });

        const data = await response.json();

        console.log("Rating response:", data);

        if (!response.ok) {
            throw new Error(
                data.message || `HTTP Error: ${response.status}`
            );
        }

        if (data.success) {

            console.log("Rating saved successfully");

        }

    } catch (error) {

        console.error("Rating error:", error);

    }
}

async function loadMusicComments(musicId) {

    const commentsList = document.getElementById("musicCommentsList");

    commentsList.innerHTML = `
        <div class="music-comments-empty">
            <i class="fa-solid fa-spinner fa-spin"></i>
            <p>Loading comments...</p>
        </div>
    `;

    try {

        const response = await fetch(`/music/${musicId}/comments`);

        const comments = await response.json();

        if (comments.length === 0) {

            commentsList.innerHTML = `
                <div class="music-comments-empty">
                    <i class="fa-regular fa-comment-dots"></i>
                    <p>No comments yet</p>
                    <span>Be the first to comment.</span>
                </div>
            `;

            return;
        }

        commentsList.innerHTML = "";

        comments.forEach(comment => {
            renderCommentItem(comment, commentsList);
        });

    } catch (error) {

        console.error("Load comments error:", error);

        commentsList.innerHTML = `
            <div class="music-comments-empty">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <p>Unable to load comments</p>
            </div>
        `;
    }
};

async function loadVideoComments(videoId) {

    const commentsList = document.getElementById("musicCommentsList");

    commentsList.innerHTML = `
        <div class="music-comments-empty">
            <i class="fa-solid fa-spinner fa-spin"></i>
            <p>Loading comments...</p>
        </div>
    `;

    try {

        const response = await fetch(`/video/${videoId}/comments`);

        if (!response.ok) {
            throw new Error(`HTTP Error: ${response.status}`);
        }

        const comments = await response.json();

        if (comments.length === 0) {

            commentsList.innerHTML = `
                <div class="music-comments-empty">
                    <i class="fa-regular fa-comment-dots"></i>
                    <p>No comments yet</p>
                    <span>Be the first to comment.</span>
                </div>
            `;

            return;
        }

        commentsList.innerHTML = "";

        comments.forEach(comment => {
            renderCommentItem(comment, commentsList);
        });

    } catch (error) {

        console.error("Video comments error:", error);

        commentsList.innerHTML = `
            <div class="music-comments-empty">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <p>Unable to load comments</p>
            </div>
        `;
    }
}

function renderCommentItem(comment, container) {

    const userName = comment.user?.fullname ?? "User";
    const userImage = comment.user?.profile_image;
    const isOwnComment = String(comment.user_id) === String(currentUserId);

    let avatar;

    if (userImage) {
        avatar = `<img src="/${userImage}" alt="${userName}" class="music-comment-avatar-image">`;
    } else {
        avatar = `<div class="music-comment-avatar">${userName.charAt(0).toUpperCase()}</div>`;
    }

    const editButton = isOwnComment
        ? `<button type="button" class="music-comment-edit-btn" data-review-id="${comment.review_id}">
               <i class="fa-solid fa-pen"></i>
           </button>`
        : "";

    const wrapper = document.createElement("div");
    wrapper.className = "music-comment";
    wrapper.dataset.reviewId = comment.review_id;

    wrapper.innerHTML = `
        <div class="music-comment-user">
            <div class="music-comment-avatar">${avatar}</div>
            <strong>${userName}</strong>
            ${editButton}
        </div>
        <p class="music-comment-text">${comment.review_text}</p>
    `;

    container.appendChild(wrapper);

    if (isOwnComment) {

        const editBtn = wrapper.querySelector(".music-comment-edit-btn");

        editBtn.addEventListener("click", () => {
            showEditForm(wrapper, comment);
        });
    }
}

function showEditForm(wrapper, comment) {

    const textEl = wrapper.querySelector(".music-comment-text");
    const originalText = comment.review_text;

    wrapper.innerHTML = `
        <div class="music-comment-edit-box">
            <textarea class="music-comment-edit-input" maxlength="500">${originalText}</textarea>
            <div class="music-comment-edit-actions">
                <button type="button" class="music-comment-cancel-btn">Cancel</button>
                <button type="button" class="music-comment-save-btn">Save</button>
            </div>
        </div>
    `;

    const textarea = wrapper.querySelector(".music-comment-edit-input");
    const saveBtn = wrapper.querySelector(".music-comment-save-btn");
    const cancelBtn = wrapper.querySelector(".music-comment-cancel-btn");

    textarea.focus();

    cancelBtn.addEventListener("click", () => {

        wrapper.innerHTML = "";
        renderCommentItem(comment, wrapper.parentElement);
        wrapper.remove();
    });

    saveBtn.addEventListener("click", async () => {

        const newText = textarea.value.trim();

        if (!newText) {
            return;
        }

        try {

            const response = await fetch(commentUpdateUrl, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                    "Accept": "application/json",
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    review_id: comment.review_id,
                    comment: newText
                })
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                console.error("Update comment error:", data);
                return;
            }

            if (currentCommentType === "music") {
                loadMusicComments(commentMusicId.value);
            } else if (currentCommentType === "video") {
                loadVideoComments(commentVideoId.value);
            }

        } catch (error) {
            console.error("Update comment error:", error);
        }
    });
}

musicCommentForm.addEventListener("submit", async function (e) {

    e.preventDefault();

    const commentText = musicCommentInput.value.trim();

    if (!commentText) {
        return;
    }

    let currentId = null;
    let requestData = {};
    let requestUrl = null;

    if (currentCommentType === "music") {

        currentId = commentMusicId.value;

        if (!currentId) {
            return;
        }

        requestUrl = musicCommentUrl;

        requestData = {
            music_id: currentId,
            comment: commentText
        };

    } else if (currentCommentType === "video") {

        currentId = commentVideoId.value;

        if (!currentId) {
            return;
        }

        requestUrl = videoCommentUrl;

        requestData = {
            video_id: currentId,
            comment: commentText
        };

    } else {

        return;
    }

    try {

        const response = await fetch(
            requestUrl,
            {
                method: "POST",

                headers: {
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).getAttribute("content"),

                    "Accept": "application/json",

                    "Content-Type": "application/json"
                },

                body: JSON.stringify(requestData)
            }
        );

        const data = await response.json();

        if (!response.ok) {
            console.error("Comment response:", data);
            return;
        }

        if (data.success) {

            musicCommentInput.value = "";

            musicCommentCharacters.textContent =
                "0 / 500";

            if (currentCommentType === "music") {

                loadMusicComments(currentId);

            } else if (currentCommentType === "video") {

                loadVideoComments(currentId);

            }
        }

    } catch (error) {

        console.error("Comment error:", error);

    }

});

function setRatingStars(rating) {

    musicRatingStars.forEach(star => {

        const starRating =
            Number(star.dataset.rating);

        const icon =
            star.querySelector("i");

        if (starRating <= rating) {

            star.classList.add("active");

            icon.classList.remove(
                "fa-regular"
            );

            icon.classList.add(
                "fa-solid"
            );

        } else {

            star.classList.remove("active");

            icon.classList.remove(
                "fa-solid"
            );

            icon.classList.add(
                "fa-regular"
            );
        }

    });
}

musicRatingStars.forEach(star => {

    star.addEventListener("mouseenter", () => {
        const hoverRating = Number(star.dataset.rating);
        setRatingStars(hoverRating);
    });

    star.addEventListener("click", () => {
        const rating = Number(star.dataset.rating);
        saveRating(rating);
        setRatingStars(rating); // turant UI update, response ka wait kiye bina
    });

});

document.getElementById("musicRatingStars").addEventListener("mouseleave", () => {
    const savedId = currentCommentType === "music" ? commentMusicId.value : commentVideoId.value;
    if (savedId) {
        loadRating(savedId, currentCommentType);
    }
});

async function loadRating(contentId, type) {

    let url;

    if (type === "music") {

        url = `/music/${contentId}/rating`;

    } else if (type === "video") {

        url = `/video/${contentId}/rating`;

    } else {

        return;
    }

    try {

        const response =
            await fetch(url);

        if (!response.ok) {
            return;
        }

        const data =
            await response.json();

        setRatingStars(
            data.user_rating || 0
        );

        if (data.user_rating) {

            musicRatingText.textContent =
                `You rated ${data.user_rating}/5`;

        } else {

            musicRatingText.textContent =
                "Select a rating";
        }

    } catch (error) {

        console.error(
            "Load rating error:",
            error
        );

    }
}

playBtn.addEventListener("click", () => {

    if (activeMedia.paused) {

        activeMedia.play();

        playBtn.innerHTML =
            `<i class="fa-solid fa-pause"></i>`;

        miniPlayBtn.innerHTML =
            `<i class="fa-solid fa-pause"></i>`;

    } else {

        activeMedia.pause();

        playBtn.innerHTML =
            `<i class="fa-solid fa-play"></i>`;

        miniPlayBtn.innerHTML =
            `<i class="fa-solid fa-play"></i>`;
    }

});

function updatePlayer() {

    if (!activeMedia.duration) return;

    let minutes =
        Math.floor(activeMedia.currentTime / 60);

    let seconds =
        Math.floor(activeMedia.currentTime % 60);

    if (seconds < 10) {
        seconds = "0" + seconds;
    }

    currentTime.innerHTML =
        minutes + ":" + seconds;


    let percentage =
        (activeMedia.currentTime / activeMedia.duration) * 100;

    seekFill.style.width =
        percentage + "%";

    progress_bar.style.width =
        percentage + "%";
}

audioEl.addEventListener(
    "timeupdate",
    updatePlayer
);

videoEl.addEventListener(
    "timeupdate",
    updatePlayer
);

function updateDuration() {

    if (!activeMedia.duration) return;

    let minutes =
        Math.floor(activeMedia.duration / 60);

    let seconds =
        Math.floor(activeMedia.duration % 60);

    if (seconds < 10) {
        seconds = "0" + seconds;
    }

    duration.innerHTML =
        minutes + ":" + seconds;
}


audioEl.addEventListener(
    "loadedmetadata",
    updateDuration
);

videoEl.addEventListener(
    "loadedmetadata",
    updateDuration
);

seek.addEventListener("click", (e) => {

    if (!activeMedia.duration) return;

    let newTime =
        (e.offsetX / seek.clientWidth) *
        activeMedia.duration;

    activeMedia.currentTime =
        newTime;

});

volumeTrack.addEventListener("click", (e) => {

    let volume =
        e.offsetX / volumeTrack.clientWidth;

    volume =
        Math.max(0, Math.min(1, volume));

    activeMedia.volume = volume;

    volumeFill.style.width =
        volume * 100 + "%";


    if (volume === 0) {

        volumeIcon.className =
            "fa-solid fa-volume-xmark";

    } else if (volume <= 0.5) {

        volumeIcon.className =
            "fa-solid fa-volume-low";

    } else {

        volumeIcon.className =
            "fa-solid fa-volume-high";
    }

    if (volume > 0) {
        lastVolume = volume;
    }

});

volumeIcon.addEventListener("click", () => {

    if (activeMedia.volume > 0) {

        lastVolume =
            activeMedia.volume;

        activeMedia.volume = 0;

        volumeFill.style.width =
            "0%";



        volumeIcon.className =
            "fa-solid fa-volume-xmark";

    } else {

        activeMedia.volume =
            lastVolume;

        volumeFill.style.width =
            lastVolume * 100 + "%";


        if (lastVolume <= 0.5) {

            volumeIcon.className =
                "fa-solid fa-volume-low";

        } else {

            volumeIcon.className =
                "fa-solid fa-volume-high";
        }

    }

});

let isRepeat = false;

repeatBtn.addEventListener("click", () => {

    if (isRepeat) {

        isRepeat = false;

        repeatBtn.style.color =
            "#bdbdbd";

    } else {

        isRepeat = true;

        repeatBtn.style.color =
            "#FF1F3D";
    }

});

function mediaEnded() {

    if (isRepeat) {

        activeMedia.currentTime = 0;

        activeMedia.play();

        playBtn.innerHTML =
            `<i class="fa-solid fa-pause"></i>`;

        miniPlayBtn.innerHTML =
            `<i class="fa-solid fa-pause"></i>`;

        return;
    }

    if (
        currentAlbumId !== null &&
        currentAlbumQueue.length > 0
    ) {

        playRelative(1);

        return;
    }


    playRelative(1);
}


audioEl.addEventListener(
    "ended",
    mediaEnded
);

videoEl.addEventListener(
    "ended",
    mediaEnded
);

miniPlayBtn.addEventListener("click", () => {

    if (activeMedia.paused) {

        activeMedia.play();

        miniPlayBtn.innerHTML =
            `<i class="fa-solid fa-pause"></i>`;

        playBtn.innerHTML =
            `<i class="fa-solid fa-pause"></i>`;

    } else {

        activeMedia.pause();

        miniPlayBtn.innerHTML =
            `<i class="fa-solid fa-play"></i>`;

        playBtn.innerHTML =
            `<i class="fa-solid fa-play"></i>`;
    }

});

miniPrevBtn.addEventListener("click", () => {
    playRelative(-1);
});

miniNextBtn.addEventListener("click", () => {
    playRelative(1);
});

function playSongFromButton(btn) {
    currentMediaType = "music";
    const src = btn.dataset.songSrc;

    if (!src) return;

if (!btn.dataset.albumId) {

    currentAlbumId = null;
    currentAlbumQueue = [];
    currentAlbumIndex = -1;

    
    document
        .querySelectorAll("#songQueue .music-queue-item")
        .forEach(item => {
            item.style.display = "";
        });

    
    document
        .querySelectorAll("#videoQueue .music-queue-item")
        .forEach(item => {
            item.style.display = "";
        });
}

    stopOtherMedia(audioEl);

    activeMedia = audioEl;

    audioEl.src = src;
    audioEl.currentTime = 0;
    audioEl.volume = lastVolume;
    currentCommentType = "music";

    kkNowPlayingArtEl.style.display = "block";
    kkNowPlayingVideoElement.style.display = "none";

    kkNowPlayingTitleEl.textContent =
        btn.dataset.songTitle || "Untitled";

    page_song_title.textContent =
        btn.dataset.songTitle || "Untitled";

    kkNowPlayingArtistEl.textContent =
        btn.dataset.songArtist || "Unknown Artist";

    page_artist_name.textContent =
        btn.dataset.songArtist || "Unknown Artist";

    bottom_bar_title.textContent =
        btn.dataset.songTitle || "Untitled";

    minititle.textContent =
        btn.dataset.songTitle || "Untitled";

    currunt_song_title.forEach(element => {
        element.textContent =
            btn.dataset.songTitle || "Untitled";
    });

    miniartist.textContent =
        btn.dataset.songArtist || "Unknown Artist";

    currunt_artist_name.textContent =
        btn.dataset.songArtist || "Unknown Artist";

    bottom_bar_artist.textContent =
        btn.dataset.songArtist || "Unknown Artist";

    side_bar_artist_name.textContent =
        btn.dataset.songArtist || "Unknown Artist";

    side_bar_artist_bio.textContent =
        btn.dataset.songArtistbio || "";

    let musicId = btn.dataset.songId

    commentMusicId.value = musicId;
    currentRatingId = musicId;
    updateNextInQueue(btn, "music");
    loadRating(
        musicId,
        "music"
    );

    loadMusicComments(btn.dataset.songId);

    if (btn.dataset.artistId) {
        page_artist_id.forEach((el) => {
            el.href = `/artist/${btn.dataset.artistId}`;
        });
    } else {
        page_artist_id.forEach((el) => {
            el.href = "#";
        });
    }

    page_artist_bio.textContent =
        btn.dataset.songArtistbio || "";

    side_bar_image.style.backgroundImage =
        `url("${btn.dataset.songImage}")`;

    minithumbnail.src =
        btn.dataset.songImage;

    page_thumbnail.src =
        btn.dataset.songImage;

    kkNpfArt.style.display = "block";
    videoEl.style.display = "none";
    kkNpfFullscreenBtn.style.display = "none";
    currentQueueSrc = btn.dataset.songSrc;

    if (currentAlbumId && currentAlbumQueue.length > 0) {
        currentAlbumIndex = currentAlbumQueue.indexOf(btn);
    }
    restoreVideoToSidebar();

    current_music_image.src =
        btn.dataset.songImage;

    bottom_bar_image.style.backgroundImage =
        `url("${btn.dataset.songImage}")`;

    side_bar_artist_image.style.backgroundImage =
        `url("${btn.dataset.songArtistimg}")`;

    page_artist_image.style.backgroundImage =
        `url("${btn.dataset.songArtistimg}")`;

    bottomBar.classList.add("is-active");
    miniPlayer.classList.remove("show");

    openPlayerSidebar();

    audioEl.play();

    playBtn.innerHTML =
        `<i class="fa-solid fa-pause"></i>`;

    miniPlayBtn.innerHTML =
        `<i class="fa-solid fa-pause"></i>`;
};

function playVideo(btn) {

    const src = btn.dataset.videoSrc;

    if (!src) return;

   if (!btn.dataset.albumId) {

    currentAlbumId = null;
    currentAlbumQueue = [];
    currentAlbumIndex = -1;

    
    document
        .querySelectorAll("#songQueue .music-queue-item")
        .forEach(item => {
            item.style.display = "";
        });

    
    document
        .querySelectorAll("#videoQueue .music-queue-item")
        .forEach(item => {
            item.style.display = "";
        });
}

    currentMediaType = "video";

    currentCommentType = "video";

    const videoId = btn.dataset.videoId;

    commentVideoId.value = videoId;

    loadVideoComments(videoId);

    currentRatingId = videoId;

    loadRating(
        videoId,
        "video"
    );

    audioEl.pause();

    activeMedia = videoEl;

    videoEl.pause();
    videoEl.src = src;
    videoEl.currentTime = 0;
    videoEl.volume = lastVolume;

    kkNowPlayingArtEl.style.display = "none";
    kkNowPlayingVideoElement.style.display = "block";



    kkNowPlayingTitleEl.textContent =
        btn.dataset.videoTitle || "Untitled";

    bottom_bar_title.textContent =
        btn.dataset.videoTitle || "Untitled";

    currunt_song_title.forEach(element => {
        element.textContent =
            btn.dataset.videoTitle || "Untitled";
    });

    minititle.textContent =
        btn.dataset.videoTitle || "Untitled";

    kkNowPlayingArtistEl.textContent =
        btn.dataset.videoArtist || "";

    miniartist.textContent =
        btn.dataset.videoArtist || "";

    currunt_artist_name.textContent =
        btn.dataset.videoArtist;

    bottom_bar_artist.textContent =
        btn.dataset.videoArtist || "";

    side_bar_artist_name.textContent =
        btn.dataset.videoArtist || "";

    side_bar_artist_bio.textContent =
        btn.dataset.videoArtistbio || "";

    side_bar_image.style.backgroundImage =
        `url("${btn.dataset.videoImage}")`;

    bottom_bar_image.style.backgroundImage =
        `url("${btn.dataset.videoImage}")`;

    minithumbnail.src =
        btn.dataset.videoImage;

    current_music_image.src =
        btn.dataset.videoImage;

    side_bar_artist_image.style.backgroundImage =
        `url("${btn.dataset.videoArtistimg}")`;

    page_song_title.textContent =
        btn.dataset.videoTitle || "Untitled";

    page_artist_name.textContent =
        btn.dataset.videoArtist || "Unknown Artist";

    page_artist_bio.textContent =
        btn.dataset.videoArtistbio || "";

    page_artist_image.style.backgroundImage =
        `url("${btn.dataset.videoArtistimg}")`;

    kkNpfArt.style.display = "none";
    videoEl.style.display = "block";
    currentQueueSrc = btn.dataset.videoSrc;

    if (currentAlbumId && currentAlbumQueue.length > 0) {
        currentAlbumIndex = currentAlbumQueue.indexOf(btn);
    }
    if (modal.classList.contains("is-active")) {
        showVideoInFullPage();
    }
    updateNextInQueue(btn, "video");
    bottomBar.classList.add("is-active");
    miniPlayer.classList.remove("show");

    openPlayerSidebar();
    if (btn.dataset.artistId) {

        page_artist_id.forEach((el) => {
            el.href = `/artist/${btn.dataset.artistId}`;
        });

    } else {

        page_artist_id.forEach((el) => {
            el.href = "#";
        });

    }
    videoEl.play()
        .then(() => {

            playBtn.innerHTML =
                `<i class="fa-solid fa-pause"></i>`;

            miniPlayBtn.innerHTML =
                `<i class="fa-solid fa-pause"></i>`;

        })
        .catch((error) => {

            console.log("Video play error:", error);

        });
}

document.querySelectorAll(".kk-play-video").forEach((btn) => {

    btn.addEventListener("click", () => {

        playVideo(btn);

    });

});

function renderAlbumQueue(albumId) {

    const songContainer = document.getElementById("songQueue");
    const videoContainer = document.getElementById("videoQueue");

    const songItems = songContainer.querySelectorAll(".music-queue-item");
    const videoItems = videoContainer.querySelectorAll(".music-queue-item");

    let hasSongMatch = false;
    let hasVideoMatch = false;

    songItems.forEach(item => {
        if (String(item.dataset.albumId) === String(albumId)) {
            item.style.display = "";
            hasSongMatch = true;
        } else {
            item.style.display = "none";
        }
    });

    videoItems.forEach(item => {
        if (String(item.dataset.albumId) === String(albumId)) {
            item.style.display = "";
            hasVideoMatch = true;
        } else {
            item.style.display = "none";
        }
    });

    if (hasVideoMatch) {
        videoContainer.style.display = "";
    }
    if (hasSongMatch) {
        songContainer.style.display = "";
    }
}

function playAlbum(albumBtn) {

    const albumId = albumBtn.dataset.albumId;

    if (!albumId) {
        console.log("Album ID missing");
        return;
    }

    const songItems = Array.from(
        document.querySelectorAll("#songQueue .music-queue-item")
    );

    const videoItems = Array.from(
        document.querySelectorAll("#videoQueue .music-queue-item")
    );

    const albumSongs = songItems.filter(item =>
        String(item.dataset.albumId) === String(albumId)
    );

    const albumVideos = videoItems.filter(item =>
        String(item.dataset.albumId) === String(albumId)
    );

    console.log("Album ID:", albumId);
    console.log("Album Songs:", albumSongs.length);
    console.log("Album Videos:", albumVideos.length);

    currentAlbumId = String(albumId);

    currentAlbumQueue = [
        ...albumSongs,
        ...albumVideos
    ];

    if (currentAlbumQueue.length === 0) {
        console.log("Is album mein koi song ya video nahi hai.");
        return;
    }

    renderAlbumQueue(albumId);

    currentAlbumIndex = 0;

    const firstItem = currentAlbumQueue[0];

    if (firstItem.dataset.mediaType === "video") {
        playVideo(firstItem);
    } else {
        playSongFromButton(firstItem);
    }
}   


document.querySelectorAll(".kk-song-card .kk-play-overlay")
    .forEach((btn) => {

        btn.addEventListener("click", (e) => {

            e.stopPropagation();

            playSongFromButton(btn);

        });

    });

document.querySelectorAll("#songQueue .music-queue-item").forEach((item) => {

    item.addEventListener("click", () => {

        playSongFromButton(item);

    });

});


document.querySelectorAll("#videoQueue .music-queue-item").forEach((item) => {

    item.addEventListener("click", () => {

        playVideo(item);

    });

});

document.querySelectorAll(".kk-album-card .kk-play-overlay")
    .forEach((btn) => {

        btn.addEventListener("click", (e) => {

            e.stopPropagation();

            playAlbum(btn);

        });

    });

document.querySelectorAll(".kk-artist-song-row").forEach((row) => {
    row.addEventListener("click", () => {
        playSongFromButton(row);
    });
});


function showVideoInFullPage() {
    if (currentMediaType === "video") {
        kkNpfArtWrap.appendChild(videoEl);

        kkNpfArt.style.display = "none";

        videoEl.style.display = "block";
        videoEl.style.width = "100%";
        videoEl.style.height = "100%";
        videoEl.style.objectFit = "cover";
        videoEl.style.borderRadius = "inherit";

        videoEl.classList.add("kk-npf-art-img");

        kkNpfFullscreenBtn.style.display = "flex"; // button dikhao
    }
}

function restoreVideoToSidebar() {
    const sidebarArt = document.getElementById("kkNowPlayingArt");

    if (sidebarArt && sidebarArt.parentElement) {
        sidebarArt.insertAdjacentElement("afterend", videoEl);
    }

    videoEl.classList.remove("kk-npf-art-img");
    videoEl.style.width = "";
    videoEl.style.height = "";
    videoEl.style.objectFit = "";
    videoEl.style.borderRadius = "";

    kkNpfFullscreenBtn.style.display = "none"; // button chupao
}

function updateNextInQueue(currentBtn, type) {

    let items;

    // Agar album play ho raha hai
    if (
        currentAlbumId !== null &&
        currentAlbumQueue.length > 0
    ) {

        items = currentAlbumQueue;

    } else {

        const list =
            type === "music"
                ? document.getElementById("songQueue")
                : document.getElementById("videoQueue");

        items = Array.from(
            list.querySelectorAll(".music-queue-item")
        );
    }

    const currentIndex =
        items.indexOf(currentBtn);

    let nextItem = null;

    if (items.length > 1 && currentIndex !== -1) {

        const nextIndex =
            (currentIndex + 1) % items.length;

        nextItem = items[nextIndex];
    }

    if (!nextItem) {

        kkNpfNextTitle.textContent = "No more items";
        kkNpfNextArtist.textContent = "";
        kkNpfNextThumb.style.backgroundImage = "";
        kkNpfNextQueueItem.onclick = null;

        return;
    }

    const isVideo =
        nextItem.dataset.mediaType === "video";

    const title =
        isVideo
            ? nextItem.dataset.videoTitle
            : nextItem.dataset.songTitle;

    const artist =
        isVideo
            ? nextItem.dataset.videoArtist
            : nextItem.dataset.songArtist;

    const image =
        isVideo
            ? nextItem.dataset.videoImage
            : nextItem.dataset.songImage;

    kkNpfNextTitle.textContent =
        title || "Untitled";

    kkNpfNextArtist.textContent =
        artist || "Unknown Artist";

    kkNpfNextThumb.style.backgroundImage =
        `url("${image}")`;

    kkNpfNextQueueItem.onclick = () => {

        if (isVideo) {
            playVideo(nextItem);
        } else {
            playSongFromButton(nextItem);
        }

    };
}

kkNpfFullscreenBtn.addEventListener("click", () => {
    if (videoEl.requestFullscreen) {
        videoEl.requestFullscreen();
    } else if (videoEl.webkitRequestFullscreen) {
        videoEl.webkitRequestFullscreen();
    } else if (videoEl.msRequestFullscreen) {
        videoEl.msRequestFullscreen();
    }
});

function playRelative(direction) {

    if (currentAlbumId !== null && currentAlbumQueue.length > 0) {

        currentAlbumIndex += direction;

        if (currentAlbumIndex >= currentAlbumQueue.length) {
            currentAlbumIndex = 0;
        }

        if (currentAlbumIndex < 0) {
            currentAlbumIndex = currentAlbumQueue.length - 1;
        }

        const targetItem =
            currentAlbumQueue[currentAlbumIndex];

        if (targetItem.dataset.mediaType === "video") {
            playVideo(targetItem);
        } else {
            playSongFromButton(targetItem);
        }

        return;
    }

    const list =
        currentMediaType === "music"
            ? document.getElementById("songQueue")
            : document.getElementById("videoQueue");

    const items =
        Array.from(
            list.querySelectorAll(".music-queue-item")
        );

    if (items.length === 0) {
        return;
    }

    const currentIndex = items.findIndex(item => {

        const src =
            currentMediaType === "music"
                ? item.dataset.songSrc
                : item.dataset.videoSrc;

        return src === currentQueueSrc;
    });

    let targetIndex =
        (currentIndex + direction + items.length)
        % items.length;

    const targetItem = items[targetIndex];

    if (currentMediaType === "music") {
        playSongFromButton(targetItem);
    } else {
        playVideo(targetItem);
    }
}



kkNextBtn.addEventListener("click", () => {
    playRelative(1);
});

kkPrevBtn.addEventListener("click", () => {
    playRelative(-1);
});