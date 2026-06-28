let globalObserver = null;
let globalMuted = true;
let allVideos = [];


function setActiveVideo(video) {
    allVideos.forEach(v => {
        if (v !== video) v.pause();
    });

    video.play().catch(() => { });
}

function initAutoPlay(root = document) {


    if (!globalObserver) {
        globalObserver = new IntersectionObserver((entries) => {

            let best = null;

            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    if (!best || entry.intersectionRatio > best.intersectionRatio) {
                        best = entry;
                    }
                }
            });

            if (best) setActiveVideo(best.target);

        }, { threshold: [0.2, 0.4, 0.6, 0.8, 1] });
    }


    const videos = root.querySelectorAll(".auto-play-video");

    videos.forEach(video => {

        if (video.dataset.init === "1") return;
        video.dataset.init = "1";

        allVideos.push(video);
        globalObserver.observe(video);


        video.muted = globalMuted;

        video.addEventListener("volumechange", () => {
            globalMuted = video.muted;
            allVideos.forEach(v => (v.muted = globalMuted));
        });
    });
}

document.addEventListener("DOMContentLoaded", () => {
    initAutoPlay();
});


window.initAutoPlay = initAutoPlay;
