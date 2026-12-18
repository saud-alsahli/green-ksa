/* Survey page – validation + change / input / click / submit events */
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("surveyForm");
  if (!form) return;
  const $ = function (id) { return document.getElementById(id); };
  const awareness = $("awareness"), comment = $("comment"), status = $("formStatus");
  const sel = function (n) { return Array.from(document.querySelectorAll('input[name="' + n + '"]:checked')).map(function (c) { return c.value; }); };
  const setMsg = function (id, t) { $(id + "-msg").textContent = t; return t === ""; };

  const vSelection = function () { return setMsg("selection", sel("topic[]").length + sel("practice[]").length ? "" : "Select at least one environmental topic or sustainable practice."); };
  const vRadio = function (name, id) { return setMsg(id, document.querySelector('input[name="' + name + '"]:checked') ? "" : "This question is required."); };
  const vAware = function () { awareness.classList.toggle("invalid", !awareness.value); return setMsg("awareness", awareness.value ? "" : "Please choose a rating."); };
  const vRating = function () { return setMsg("rating", document.querySelector('input[name="rating"]:checked') ? "" : "Please rate the website from 1 to 5 stars."); };
  const vComment = function () { const bad = comment.value.trim() === ""; comment.classList.toggle("invalid", bad); return setMsg("comment", bad ? "Feedback cannot be empty." : ""); };

  function summary(validate) {                              // CHANGE event on topics / practices
    const t = sel("topic[]"), p = sel("practice[]");
    $("selectionSummary").textContent = (t.length + p.length) === 0 ? "Nothing selected yet."
      : "You selected " + t.length + " topic(s) and " + p.length + " practice(s): " + t.concat(p).join(", ") + ".";
    if (validate) vSelection();
  }
  document.querySelectorAll('input[name="topic[]"],input[name="practice[]"]').forEach(function (b) { b.addEventListener("change", function () { summary(true); }); });
  document.querySelectorAll('input[name="recycle"]').forEach(function (r) { r.addEventListener("change", function () { vRadio("recycle", "recycle"); }); });
  document.querySelectorAll('input[name="more"]').forEach(function (r) { r.addEventListener("change", function () { vRadio("more", "more"); }); });
  document.querySelectorAll('input[name="rating"]').forEach(function (r) { r.addEventListener("change", vRating); });
  awareness.addEventListener("change", vAware);

  comment.addEventListener("input", function () {   // INPUT event on written feedback
    $("commentCounter").textContent = comment.value.length + " / 500 characters"; vComment();
  });
  $("submitBtn").addEventListener("click", function () { status.style.display = "none"; });         // CLICK event
  summary(false);

  form.addEventListener("submit", function (e) {    // SUBMIT event
    const r = [vSelection(), vRadio("recycle", "recycle"), vAware(), vRadio("more", "more"), vRating(), vComment()];
    const n = r.filter(function (x) { return !x; }).length;
    if (n) { e.preventDefault(); status.textContent = "Survey not submitted: " + n + " required question(s) need your attention."; status.style.display = "block"; }
  });
});
