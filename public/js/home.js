var slidesHome = $('.home-slides .swiper-slide');
const swiperHome = new Swiper('.home-slides', {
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
          //console.log('swpr.realIndex', swpr.realIndex);
          $('.home-slides .swiper-slide-contents').removeClass('show animated fadeInUp');
          slidesHome.eq(swpr.realIndex).find('.swiper-slide-contents').show();
          slidesHome.eq(swpr.realIndex).find('.swiper-slide-contents').addClass('animated fadeInUp');
        }
    }
});

$(function(){
  viewNewsletter();
});

function viewNewsletter() {
  let _viewed = false;
  if (typeof(Storage) !== "undefined") {
    _viewed = localStorage.getItem('newletterViewed');
  } else {
      let _viewed = allCookies.newletter_viewed;
  }

  if(_viewed !== 'true') {
    $('.newsletter').trigger('click');
  }
}

function newsClosed() {
  //console.log('cookies', allCookies);
  if (typeof(Storage) !== "undefined") {
    localStorage.setItem('newletterViewed', 'true');
  } else {
    document.cookie = "newletter_viewed=true; expires=" + new Date(new Date().getTime() + 1000 * 60 * 60 * 24 * 365).toUTCString() + "; path=/";
  }
}

function getAllCookies() {
  let _cookies = document.cookie.split(';');
  let cookies = {};

  for (const _elem of _cookies) {
    let _elarr = _elem.trim().split('=');
    cookies[_elarr[0]] = _elarr[1];
  }
  return cookies;
}
var allCookies = getAllCookies();