
  const slides = document.querySelector('.slides');
  const points = document.querySelectorAll('.point');
  let index = 0;

  function showSlide(i) {
    slides.style.transform = `translateX(-${i * 100}vw)`;
    points.forEach(p => p.classList.remove('active'));
    points[i].classList.add('active');
  }

  setInterval(() => {
    index = (index + 1) % 3;
    showSlide(index);
  }, 5000);

  points.forEach((p, i) => {
    p.addEventListener('click', () => {
      index = i;
      showSlide(index);
    });
  });

