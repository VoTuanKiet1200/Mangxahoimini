document.addEventListener('DOMContentLoaded', function () {
    const reactionBoxes = document.querySelectorAll('.reaction-box');

    reactionBoxes.forEach(box => {
        let hideTimeout;

        const options = box.querySelector('.reaction-options');


        box.addEventListener('mouseenter', () => {
            clearTimeout(hideTimeout);
            box.classList.add('active');
        });


        box.addEventListener('mouseleave', () => {
            hideTimeout = setTimeout(() => {
                box.classList.remove('active');
            }, 300);
        });


        options.addEventListener('mouseenter', () => {
            clearTimeout(hideTimeout);
        });


        options.addEventListener('mouseleave', () => {
            hideTimeout = setTimeout(() => {
                box.classList.remove('active');
            }, 300);
        });
    });
});