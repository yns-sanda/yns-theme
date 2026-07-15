document.addEventListener('DOMContentLoaded', function () {
    const swiper = new Swiper('.swiper', {
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        // ページネーション（ドット)
        pagination: {
            el: '.swiper-pagination',
            clickable: true
        },
        // ナビゲーション（矢印）
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        }
    });

    console.log('Swiper initialized successfully.');
});