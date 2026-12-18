/* Register form – client-side validation (mandatory fields) before data goes to the database */
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("registerForm");
  const $ = function (id) { return document.getElementById(id); };
  const nameEl = $("full_name"), userEl = $("username"), mailEl = $("email"), dobEl = $("dob");
  const levelEl = $("level"), collegeEl = $("college"), cityEl = $("city");
  const pwEl = $("password"), confirmEl = $("confirm_password"), capEl = $("captcha");
  const status = $("formStatus");
  const code = $("captchaBox").dataset.code;
  let usernameTaken = false;

  function msg(id, text, input) {
    const box = $(id + "-msg"); box.textContent = text; box.classList.remove("ok");
    if (input) { input.classList.toggle("invalid", text !== ""); input.classList.toggle("valid", text === ""); }
    return text === "";
  }
  const vName = function () {
    const v = nameEl.value.trim();
    if (!v) return msg("full_name", "Name is required.", nameEl);
    if (!/^[\p{L}][\p{L}\s'.-]{2,}$/u.test(v)) return msg("full_name", "Enter a valid name (letters only, at least 3 characters).", nameEl);
    return msg("full_name", "", nameEl);
  };
  const vUser = function () {
    const v = userEl.value.trim();
    if (!v) return msg("username", "Username is required.", userEl);
    if (!/^[A-Za-z0-9_]{4,30}$/.test(v)) return msg("username", "Use 4–30 letters, numbers or underscore.", userEl);
    if (usernameTaken) return msg("username", "This username is already taken.", userEl);
    return msg("username", "", userEl);
  };
  const vMail = function () {
    const v = mailEl.value.trim();
    if (!v) return msg("email", "E-mail is required.", mailEl);
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return msg("email", "Enter a valid e-mail address.", mailEl);
    return msg("email", "", mailEl);
  };
  const vDob = function () {
    if (!dobEl.value) return msg("dob", "Date of birth is required.", dobEl);
    const dob = new Date(dobEl.value), now = new Date();
    if (dob > now) return msg("dob", "Date of birth cannot be in the future.", dobEl);
    let age = now.getFullYear() - dob.getFullYear();
    const m = now.getMonth() - dob.getMonth();
    if (m < 0 || (m === 0 && now.getDate() < dob.getDate())) age--;
    if (age < 16) return msg("dob", "You must be at least 16 years old.", dobEl);
    return msg("dob", "", dobEl);
  };
  const vGender = function () { return msg("gender", document.querySelector('input[name="gender"]:checked') ? "" : "Please select your gender."); };
  const vSel = function (el, id, label) { return msg(id, el.value ? "" : "Please select your " + label + ".", el); };
  const vCity = function () {
    const v = cityEl.value.trim();
    if (!v) return msg("city", "Home city is required.", cityEl);
    if (!/^[\p{L}][\p{L}\s'.-]+$/u.test(v)) return msg("city", "City must contain letters only.", cityEl);
    return msg("city", "", cityEl);
  };
  const vInterests = function () {
    return msg("interests", document.querySelectorAll('input[name="interests[]"]:checked').length ? "" : "Select at least one environmental interest.");
  };
  const vPass = function () {                          // INPUT event: live password validation
    const p = pwEl.value, len = p.length >= 8, num = /[0-9]/.test(p), up = /[A-Z]/.test(p);
    $("rule-len").classList.toggle("ok", len); $("rule-num").classList.toggle("ok", num); $("rule-upper").classList.toggle("ok", up);
    let t = "";
    if (!p) t = "Password is required.";
    else if (!len) t = "Too short: " + p.length + "/8 characters (minimum 8).";
    else if (!num) t = "Password must contain at least one number.";
    else if (!up) t = "Password must contain at least one uppercase letter.";
    const ok = msg("password", t, pwEl);
    if (ok) { $("password-msg").textContent = "Strong password ✓"; $("password-msg").classList.add("ok"); }
    return ok;
  };
  const vConfirm = function () {
    if (!confirmEl.value) return msg("confirm_password", "Please re-enter your password.", confirmEl);
    if (confirmEl.value !== pwEl.value) return msg("confirm_password", "Passwords do not match.", confirmEl);
    const ok = msg("confirm_password", "", confirmEl);
    $("confirm_password-msg").textContent = "Passwords match ✓"; $("confirm_password-msg").classList.add("ok");
    return ok;
  };
  const vCaptcha = function () {
    const v = capEl.value.trim();
    if (!v) return msg("captcha", "Please enter the CAPTCHA code.", capEl);
    if (v !== code) return msg("captcha", "CAPTCHA does not match.", capEl);
    return msg("captcha", "", capEl);
  };

  /* live validation */
  pwEl.addEventListener("input", function () { vPass(); if (confirmEl.value) vConfirm(); });
  confirmEl.addEventListener("input", vConfirm);
  capEl.addEventListener("input", function () { if (capEl.value) vCaptcha(); });
  nameEl.addEventListener("input", function () { if (nameEl.value) vName(); });
  mailEl.addEventListener("input", function () { if (mailEl.value) vMail(); });
  cityEl.addEventListener("input", function () { if (cityEl.value) vCity(); });
  dobEl.addEventListener("change", vDob);
  levelEl.addEventListener("change", function () { vSel(levelEl, "level", "academic level"); });
  collegeEl.addEventListener("change", function () { vSel(collegeEl, "college", "college"); });
  document.querySelectorAll('input[name="gender"]').forEach(function (r) { r.addEventListener("change", vGender); });
  document.querySelectorAll('input[name="interests[]"]').forEach(function (c) { c.addEventListener("change", vInterests); });

  /* AJAX: is the username free? (reads the database) */
  userEl.addEventListener("input", function () {
    usernameTaken = false;
    const v = userEl.value.trim();
    if (!/^[A-Za-z0-9_]{4,30}$/.test(v)) { if (v) vUser(); return; }
    fetch("api/check_username.php?u=" + encodeURIComponent(v)).then(function (r) { return r.json(); }).then(function (j) {
      usernameTaken = !j.available; vUser();
      if (j.available) { $("username-msg").textContent = "Username is available ✓"; $("username-msg").classList.add("ok"); }
    }).catch(function () {});
  });

  /* CLICK event on the Register button */
  $("registerBtn").addEventListener("click", function () {
    status.style.display = "none";
  });

  /* SUBMIT event: all mandatory fields must be filled before anything is sent to the database */
  form.addEventListener("submit", function (event) {
    const checks = [[vName, nameEl], [vUser, userEl], [vMail, mailEl], [vDob, dobEl], [vGender, null],
      [function () { return vSel(levelEl, "level", "academic level"); }, levelEl],
      [function () { return vSel(collegeEl, "college", "college"); }, collegeEl],
      [vCity, cityEl], [vInterests, null], [vPass, pwEl], [vConfirm, confirmEl], [vCaptcha, capEl]];
    let errors = 0, first = null;
    checks.forEach(function (c) { if (!c[0]()) { errors++; if (!first && c[1]) first = c[1]; } });
    if (errors > 0) {
      event.preventDefault();
      status.textContent = "Registration not submitted: please complete " + errors + " field(s) marked in red.";
      status.style.display = "block";
      if (first) first.focus();
    }
  });
});
