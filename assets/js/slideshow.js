/* About Us slideshow (based on the W3Schools slideshow technique) */
document.addEventListener("DOMContentLoaded", function () {
  const slides = document.querySelectorAll(".mySlides");
  const dots = document.querySelectorAll(".dot");
  let index = 0, timer;

  function show(n) {
    index = (n + slides.length) % slides.length;
    slides.forEach(function (s, i) { s.classList.toggle("show", i === index); });
    dots.forEach(function (d, i) { d.classList.toggle("active", i === index); });
  }
  function go(step) { show(index + step); restart(); }
  function restart() { clearInterval(timer); timer = setInterval(function () { show(index + 1); }, 7000); }

  document.getElementById("prevBtn").addEventListener("click", function () { go(-1); });
  document.getElementById("nextBtn").addEventListener("click", function () { go(1); });
  dots.forEach(function (d) { d.addEventListener("click", function () { show(parseInt(d.dataset.slide, 10)); restart(); }); });
  document.addEventListener("keydown", function (e) {
    if (e.key === "ArrowLeft") go(-1);
    if (e.key === "ArrowRight") go(1);
  });
  show(0); restart();
});
