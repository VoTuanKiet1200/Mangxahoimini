

let globalObserver = null;
let globalMuted = true;

function initAutoPlay(rootElement = document) {

    if (!globalObserver) {
        globalObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                const video = entry.target;

                if (entry.isIntersecting) {
                    video.play().catch(err => {

                        console.warn('Không auto-play được video:', err);
                    });
                } else {
                    video.pause();
                }
            });
        }, { threshold: 0.5 });
    }


    const videos = rootElement.querySelectorAll(".auto-play-video");

    videos.forEach(video => {

        if (video.dataset.init === "1") return;

        video.dataset.init = "1";


        globalObserver.observe(video);


        video.muted = globalMuted;


        video.addEventListener("volumechange", () => {
            globalMuted = video.muted;

            document.querySelectorAll(".auto-play-video").forEach(v => {
                v.muted = globalMuted;
            });
        });
    });
}


document.addEventListener("DOMContentLoaded", function () {
    initAutoPlay();
});


window.initAutoPlay = initAutoPlay;
