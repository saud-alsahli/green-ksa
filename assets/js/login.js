/* Sign-in: required-field validation with click / input / submit events */
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("loginForm");
  const userEl = document.getElementById("username"), passEl = document.getElementById("password");
  function check(input, id, label) {
    const empty = input.value.trim() === "";
    document.getElementById(id + "-msg").textContent = empty ? label + " is required." : "";
    input.classList.toggle("invalid", empty); input.classList.toggle("valid", !empty);
    return !empty;
  }
  function all() { const a = check(userEl, "username", "Username"), b = check(passEl, "password", "Password"); return a && b; }
  document.getElementById("loginBtn").addEventListener("click", function () { all(); });           // click event
  userEl.addEventListener("input", function () { check(userEl, "username", "Username"); });       // input events
  passEl.addEventListener("input", function () { check(passEl, "password", "Password"); });
  form.addEventListener("submit", function (e) { if (!all()) e.preventDefault(); });              // submit event
});
