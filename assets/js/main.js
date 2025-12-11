


const template = {
    delay: 200,
    distance: '200px',
    duration: 1000,
    easing: 'cubic-bezier(0.5, 0, 0, 1)',
    interval: 0,
    opacity: 0,
    origin: 'top',
    rotate: {
        x: 0,
        y: 0,
        z: 0,
    },
    scale: 2,
    cleanup: false,
    container: document.documentElement,
    desktop: true,
    mobile: true,
    reset: true,
    useDelay: 'always',
    viewFactor: 0.0,
    viewOffset: {
        top: 0,
        right: 0,
        bottom: 0,
        left: 0,
    },
    afterReset: function (el) {},
    afterReveal: function (el) {},
    beforeReset: function (el) {},
    beforeReveal: function (el) {},
}



var swiper = new Swiper(".intro .mySwiper", {
  spaceBetween: 30,
  loop: true,
  autoplay: {
    delay: 1500, // Timer: 1.5 seconds
    disableOnInteraction: false, // Keeps autoplay active even after user interaction
  },
  pagination: {
    el: ".intro .swiper-pagination",
    clickable: true,
  },
  speed: 1200, // Slow transition: 1.2 seconds
  effect: "slide", // Default sliding effect
});



var swiper2 = new Swiper(".deal .mySwiper ", {
 
  loop: true,
  hashNavigation: {
    watchState: true,
  },
  pagination: {
    el: ".deal .swiper-pagination",
    clickable: true,
  },
  breakpoints: {
    // When the viewport is >= 576px
    576: {
      slidesPerView: 1,
      spaceBetween: 15,
    },
    // When the viewport is >= 768px
    768: {
      slidesPerView: 2,
      spaceBetween: 20,
    },
    // When the viewport is >= 992px
    992: {
      slidesPerView: 3,
      spaceBetween: 25,
    },
    // When the viewport is >= 1200px
    1200: {
      slidesPerView: 4,
      spaceBetween: 30,
    },
  },
});


var swiper3 = new Swiper(".news .mySwiper", {
  spaceBetween: 30,
  slidesPerView: 3, // Default setting for large screens
  slidesPerGroup: 1,
  loop: true,
  pagination: {
    el: ".news .swiper-pagination",
    clickable: true,
  },
  breakpoints: {
    // When the viewport is >= 1398px
    1398: {
      slidesPerView: 3,
      spaceBetween: 30,
    },
    // When the viewport is >= 1300px but < 1398px
    1300: {
      slidesPerView: 2,
      spaceBetween: 20,
    },
    // When the viewport is >= 1200px but < 1300px
    1200: {
      slidesPerView: 2,
      spaceBetween: 15,
    },
    // When the viewport is >= 768px but < 1200px
    768: {
      slidesPerView: 2,
      spaceBetween: 10,
    },
    // When the viewport is >= 525px but < 768px
    525: {
      slidesPerView: 1,
      spaceBetween: 5,
    },
    // For smaller screens, keep 1 slide
    0: {
      slidesPerView: 1,
      spaceBetween: 5,
    },
  },
});








/**/





/* COUNT DOWN FUNCTION*/
const countdownDate = new Date("Jan 15, 2025 23:59:59").getTime();

const updateTimer = () => {
  const now = new Date().getTime();
  const timeLeft = countdownDate - now;

  const days = Math.floor(timeLeft / (1000 * 60 * 60 * 24));
  const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
  const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

  document.getElementById("days1").textContent = days.toString().padStart(2, '0');
  document.getElementById("hours1").textContent = hours.toString().padStart(2, '0');
  document.getElementById("minutes1").textContent = minutes.toString().padStart(2, '0');
  document.getElementById("seconds1").textContent = seconds.toString().padStart(2, '0');

  if (timeLeft < 0) {
    clearInterval(timerInterval);
    
  }
};

const timerInterval = setInterval(updateTimer, 1000);
updateTimer();


const countdownDate2 = new Date("Jan 20, 2025 23:59:59").getTime();

const updateTimer2 = () => {
  const now = new Date().getTime();
  const timeLeft2 = countdownDate2 - now;

  const days = Math.floor(timeLeft2 / (1000 * 60 * 60 * 24));
  const hours = Math.floor((timeLeft2 % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  const minutes = Math.floor((timeLeft2 % (1000 * 60 * 60)) / (1000 * 60));
  const seconds = Math.floor((timeLeft2 % (1000 * 60)) / 1000);

  document.getElementById("days2").textContent = days.toString().padStart(2, '0');
  document.getElementById("hours2").textContent = hours.toString().padStart(2, '0');
  document.getElementById("minutes2").textContent = minutes.toString().padStart(2, '0');
  document.getElementById("seconds2").textContent = seconds.toString().padStart(2, '0');

  if (timeLeft2 < 0) {
    clearInterval(timerInterval2);
    
  }
};

const timerInterval2 = setInterval(updateTimer2, 1000);
updateTimer2();


const countdownDate3 = new Date("Jan 17, 2025 23:59:59").getTime();

const updateTimer3 = () => {
  const now = new Date().getTime();
  const timeLeft3 = countdownDate3 - now;

  const days = Math.floor(timeLeft3 / (1000 * 60 * 60 * 24));
  const hours = Math.floor((timeLeft3 % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  const minutes = Math.floor((timeLeft3 % (1000 * 60 * 60)) / (1000 * 60));
  const seconds = Math.floor((timeLeft3 % (1000 * 60)) / 1000);

  document.getElementById("days3").textContent = days.toString().padStart(2, '0');
  document.getElementById("hours3").textContent = hours.toString().padStart(2, '0');
  document.getElementById("minutes3").textContent = minutes.toString().padStart(2, '0');
  document.getElementById("seconds3").textContent = seconds.toString().padStart(2, '0');

  if (timeLeft3 < 0) {
    clearInterval(timerInterval3);
    
  }
};

const timerInterval3 = setInterval(updateTimer3, 1000);
updateTimer3();


const countdownDate4 = new Date("Jan 19, 2025 23:59:59").getTime();

const updateTimer4 = () => {
  const now = new Date().getTime();
  const timeLeft4 = countdownDate4 - now;

  const days = Math.floor(timeLeft4 / (1000 * 60 * 60 * 24));
  const hours = Math.floor((timeLeft4 % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  const minutes = Math.floor((timeLeft4 % (1000 * 60 * 60)) / (1000 * 60));
  const seconds = Math.floor((timeLeft4 % (1000 * 60)) / 1000);

  document.getElementById("days4").textContent = days.toString().padStart(2, '0');
  document.getElementById("hours4").textContent = hours.toString().padStart(2, '0');
  document.getElementById("minutes4").textContent = minutes.toString().padStart(2, '0');
  document.getElementById("seconds4").textContent = seconds.toString().padStart(2, '0');

  if (timeLeft4 < 0) {
    clearInterval(timerInterval4);
    
  }
};

const timerInterval4 = setInterval(updateTimer4, 1000);
updateTimer4();


const countdownDate5 = new Date("Jan 21, 2025 23:59:59").getTime();

const updateTimer5 = () => {
  const now = new Date().getTime();
  const timeLeft5 = countdownDate5 - now;

  const days = Math.floor(timeLeft5 / (1000 * 60 * 60 * 24));
  const hours = Math.floor((timeLeft5 % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  const minutes = Math.floor((timeLeft5 % (1000 * 60 * 60)) / (1000 * 60));
  const seconds = Math.floor((timeLeft5 % (1000 * 60)) / 1000);

  document.getElementById("days5").textContent = days.toString().padStart(2, '0');
  document.getElementById("hours5").textContent = hours.toString().padStart(2, '0');
  document.getElementById("minutes5").textContent = minutes.toString().padStart(2, '0');
  document.getElementById("seconds5").textContent = seconds.toString().padStart(2, '0');

  if (timeLeft5 < 0) {
    clearInterval(timerInterval5);
    
  }
};

const timerInterval5 = setInterval(updateTimer5, 1000);
updateTimer5();


const countdownDate6 = new Date("Jan 25, 2025 23:59:59").getTime();

const updateTimer6 = () => {
  const now = new Date().getTime();
  const timeLeft6 = countdownDate6 - now;

  const days = Math.floor(timeLeft6 / (1000 * 60 * 60 * 24));
  const hours = Math.floor((timeLeft6 % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  const minutes = Math.floor((timeLeft6 % (1000 * 60 * 60)) / (1000 * 60));
  const seconds = Math.floor((timeLeft6 % (1000 * 60)) / 1000);

  document.getElementById("days6").textContent = days.toString().padStart(2, '0');
  document.getElementById("hours6").textContent = hours.toString().padStart(2, '0');
  document.getElementById("minutes6").textContent = minutes.toString().padStart(2, '0');
  document.getElementById("seconds6").textContent = seconds.toString().padStart(2, '0');

  if (timeLeft6 < 0) {
    clearInterval(timerInterval6);
    
  }
};

const timerInterval6 = setInterval(updateTimer6, 1000);
updateTimer6();



// Open the video modal
function openVideo() {
  const modal = document.getElementById("videoModal");
  modal.style.display = "flex";
}

// Close the video modal
function closeVideo(event) {
  const modal = document.getElementById("videoModal");
  const videoContent = document.querySelector(".video-content");

  // Close only if the click is outside the video content
  if (!videoContent.contains(event.target)) {
      stopVideo(); // Stop the video
      modal.style.display = "none";
  }
}

// Direct close button functionality
function closeVideoDirect() {
  const modal = document.getElementById("videoModal");
  stopVideo(); // Stop the video
  modal.style.display = "none";
}

// Stop the video by resetting the iframe src
function stopVideo() {
  const videoFrame = document.getElementById("videoFrame");
  videoFrame.src = videoFrame.src; // Reset iframe src to stop playback
}



