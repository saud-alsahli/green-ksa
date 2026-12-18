/* Najm chatbot front-end */
document.addEventListener("DOMContentLoaded", function () {
  const log = document.getElementById("chatLog"), form = document.getElementById("chatForm");
  const input = document.getElementById("chatInput"), csrf = document.getElementById("chatCsrf").value;

  function add(text, who, meta) {
    const b = document.createElement("div"); b.className = "bubble " + who; b.textContent = text;
    if (meta) { const s = document.createElement("small"); s.textContent = meta; b.appendChild(s); }
    log.appendChild(b); log.scrollTop = log.scrollHeight; return b;
  }
  function ask(text) {
    add(text, "me");
    const wait = add("Najm is thinking…", "bot typing");
    fetch("api/chat.php", { method: "POST", headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ message: text, csrf: csrf }) })
      .then(function (r) { return r.json(); })
      .then(function (j) {
        wait.remove();
        if (j.error) return add(j.error, "bot");
        add(j.reply, "bot", "Topic: " + j.topic + " · confidence " + Math.round(j.confidence * 100) + "%");
      }).catch(function () { wait.remove(); add("Sorry, something went wrong. Please try again.", "bot"); });
  }
  form.addEventListener("submit", function (e) {
    e.preventDefault();
    const t = input.value.trim(); if (!t) { input.focus(); return; }
    input.value = ""; ask(t);
  });
  document.querySelectorAll("#suggest button").forEach(function (b) { b.addEventListener("click", function () { ask(b.textContent); }); });
});
