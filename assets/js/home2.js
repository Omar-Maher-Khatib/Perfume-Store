var swiper = new Swiper(".mySwiper", {
    slidesPerView: 1,
    spaceBetween: 10,
    breakpoints: {
        "@0.00": {
            slidesPerView: 1,
            spaceBetween: 10,
        },
        "@0.75": {
            slidesPerView: 2,
            spaceBetween: 20,
        },
        "@1.00": {
            slidesPerView: 3,
            spaceBetween: 40,
        },
    },
    navigation: {
        nextEl: '.fis-swiper-button-next', // Target for the "next" button
        prevEl: '.fis-swiper-button-prev', // Target for the "previous" button
    },
    loop: true, // Enables continuous loop mode
});
