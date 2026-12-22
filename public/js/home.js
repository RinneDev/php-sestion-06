document.addEventListener('DOMContentLoaded', function () {

    const latestElement = document.querySelector('.latest-swiper');

    if (latestElement && typeof Swiper !== 'undefined') {

        new Swiper(latestElement, {

            direction: 'horizontal',

            slidesPerView: 2,
            spaceBetween: 16,

            speed: 500,

            loop: false,
            grabCursor: true,
            watchOverflow: true,

            observer: true,
            observeParents: true,

            breakpoints: {

                0: {
                    slidesPerView: 2,
                    spaceBetween: 12
                },

                576: {
                    slidesPerView: 2,
                    spaceBetween: 16
                },

                992: {
                    slidesPerView: 4,
                    spaceBetween: 20
                }

            },

            pagination: {
                el: '.latest-pagination',
                clickable: true
            },

            navigation: {
                nextEl: '.latest-next',
                prevEl: '.latest-prev'
            }

        });

    }

});
