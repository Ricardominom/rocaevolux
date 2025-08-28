var slidesHome = $('.swiper-slides .swiper-slide');
const swiperHome = new Swiper('.swiper-slides', {
    speed: 500,
    loop: true,
    autoplay: {
        delay: 10000,
        pauseOnMouseEnter: true,
    },
    loop: true,
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    on : {
        init: function(swpr) {
          swpr.slides[0].querySelector('.swiper-slide-contents').style.display = 'block';
          swpr.slides[0].querySelector('.swiper-slide-contents').classList.add('show', 'fadeInUp');
        },
        beforeSlideChangeStart: function(swpr) {
          $('.home-slides .swiper-slide-contents').hide();
        },
        slideChangeTransitionEnd: function(swpr) {
          $('.home-slides .swiper-slide-contents').removeClass('show animated fadeInUp');
          slidesHome.eq(swpr.realIndex).find('.swiper-slide-contents').show();
          slidesHome.eq(swpr.realIndex).find('.swiper-slide-contents').addClass('animated fadeInUp');
        }
    }

});