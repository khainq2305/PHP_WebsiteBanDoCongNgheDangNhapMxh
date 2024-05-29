document.addEventListener('DOMContentLoaded', function () {
    const header = document.querySelector('.header-main');
    header.style.position = "fixed";
    header.style.transform = "translateY(-200px)";
    const carousel = document.querySelector('.main-carousel');
    const headerHeight = header.offsetHeight;
    window.addEventListener('scroll', function () {
        const carouselBottom = carousel.getBoundingClientRect().bottom;

        if (carouselBottom <= headerHeight) {
            header.style.transform = "translateY(0)";
        } else {
            header.style.transform = "translateY(-200px)";
        }
    });
});