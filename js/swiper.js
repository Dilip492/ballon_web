// banner slider 
const swiper = new Swiper(".heroSwiper", {
  loop: true,
  speed: 1200,
  spaceBetween: 0,

  autoplay: {
    delay: 3000,
    disableOnInteraction: false,
  },

  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },

  autoHeight: true,

  
});

// card slider 

new Swiper(".mySwiper", {
  slidesPerView: 4,
  spaceBetween: 0,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },

  breakpoints: {
    0: { slidesPerView: 1.2 },
    480: { slidesPerView: 3 },
    768: { slidesPerView: 3 },
    1024: { slidesPerView: 4 }
  }
});