/* Shared behaviour: mobile menu, scroll reveal, animated counters */
document.addEventListener("DOMContentLoaded", function () {
  const toggle = document.getElementById("navToggle"), nav = document.getElementById("mainNav");
  if (toggle) toggle.addEventListener("click", function () {
    const open = nav.classList.toggle("open");
    toggle.setAttribute("aria-expanded", open);
  });

  const io = new IntersectionObserver(function (entries) {
    entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add("in"); io.unobserve(en.target); } });
  }, { threshold: 0.12 });
  document.querySelectorAll(".reveal").forEach(function (el) { io.observe(el); });

  document.querySelectorAll("[data-count]").forEach(function (el) {
    const end = parseFloat(el.dataset.count), suffix = el.dataset.suffix || "";
    let cur = 0; const step = end / 40;
    const t = setInterval(function () {
      cur += step;
      if (cur >= end) { cur = end; clearInterval(t); }
      el.textContent = (Number.isInteger(end) ? Math.round(cur) : cur.toFixed(0)) + suffix;
    }, 30);
  });
});
