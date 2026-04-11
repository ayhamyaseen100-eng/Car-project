document.addEventListener("DOMContentLoaded", function () {
  const sliderTrack = document.getElementById("sliderTrack");
  const slides = document.querySelectorAll(".slide");
  const nextBtn = document.getElementById("nextBtn");
  const prevBtn = document.getElementById("prevBtn");
  const sliderViewport = document.getElementById("sliderViewport");

  if (!sliderTrack || !sliderViewport || slides.length === 0 || !nextBtn || !prevBtn) {
    console.log("Slider elements not found");
    return;
  }

  let currentIndex = 0;
  let autoSlide;

  function updateSlider() {
    const slideWidth = sliderViewport.clientWidth;
    sliderTrack.style.transform = `translateX(-${currentIndex * slideWidth}px)`;
  }

  function nextSlide() {
    currentIndex++;
    if (currentIndex >= slides.length) {
      currentIndex = 0;
    }
    updateSlider();
  }

  function prevSlide() {
    currentIndex--;
    if (currentIndex < 0) {
      currentIndex = slides.length - 1;
    }
    updateSlider();
  }

  function startAutoSlide() {
    clearInterval(autoSlide);
    autoSlide = setInterval(() => {
      nextSlide();
    }, 3000);
  }

  nextBtn.addEventListener("click", () => {
    nextSlide();
    startAutoSlide();
  });

  prevBtn.addEventListener("click", () => {
    prevSlide();
    startAutoSlide();
  });

  window.addEventListener("resize", updateSlider);

  updateSlider();
  startAutoSlide();
});