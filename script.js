new Swiper('.image-wrapper', {
    loop: true,
    spaceBetween: 30,

    slidesPerView: 4,
    // PAGINATION BULLETS
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
      dynamicBullet: true
    },
  
    // Navigation arrows
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },

    
    
    // RESPONSIVE BREAKPOINT 
    // BASE TO SA SIZE NG DISPLAY FOR MOBILE 1 SLIDE LNG MAKIKITA
    breakpoints: {
        0: {
            slidesPerView: 1
        },
        788: {
            slidesPerView: 2
        },
        1084: {
            slidesPerView: 4
        }
    }
  });