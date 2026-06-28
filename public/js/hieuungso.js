document.addEventListener("DOMContentLoaded", function () {
    const counters = document.querySelectorAll(".info-box.full .tt-stk");

    counters.forEach(counter => {
        const target = +counter.innerText;
        counter.innerText = "0";
        let count = 0;
        const increment = target / 80;
        const updateCounter = () => {
            count += increment;
            if (count < target) {
                counter.innerText = Math.ceil(count);
                requestAnimationFrame(updateCounter);
            } else {
                counter.innerText = target;
            }
        };
        updateCounter();
    });
});
document.addEventListener("DOMContentLoaded", function () {
    const counters = document.querySelectorAll(".value");

    counters.forEach(counter => {
        const target = Number(counter.innerText.replace(/[^0-9]/g, ""));
        counter.innerText = "0";

        let count = 0;
        const increment = target / 70;

        const updateCounter = () => {
            count += increment;

            if (count < target) {
                counter.innerText = Math.ceil(count);
                requestAnimationFrame(updateCounter);
            } else {
                counter.innerText = target;
            }
        };

        updateCounter();
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const counters = document.querySelectorAll(".counter");

    counters.forEach(counter => {
        const target = Number(counter.dataset.target || "0");
        let count = 0;
        const frames = 80;
        const increment = target / frames;

        const updateCounter = () => {
            count += increment;

            if (count < target) {
                counter.innerText = Math.ceil(count);
                requestAnimationFrame(updateCounter);
            } else {
                counter.innerText = target;
            }
        };

        updateCounter();
    });
});
document.addEventListener("DOMContentLoaded", function () {
    const counters = document.querySelectorAll(".stat-card .stat-value.counter");

    counters.forEach(counter => {
        const target = Number(counter.dataset.target || "0");
        if (isNaN(target)) return;

        counter.textContent = "0";

        let current = 0;
        const frames = 70;
        const increment = target / frames;

        const animate = () => {
            current += increment;

            if (current < target) {
                counter.textContent = Math.ceil(current).toLocaleString("vi-VN");
                requestAnimationFrame(animate);
            } else {
                counter.textContent = target.toLocaleString("vi-VN");
            }
        };

        animate();
    });
});

