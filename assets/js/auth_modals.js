/**
 * assets/js/auth_modals.js — Header Dropdown, Account AJAX & Auth Modal Controllers
 */

function toggleUserProfileDropdown(e) {
  if (e) e.stopPropagation();
  const menu = document.getElementById("userProfileDropdownMenu");
  const chevron = document.getElementById("userProfileChevron");
  const btn = document.getElementById("userProfileDropdownBtn");
  if (!menu) return;

  const isHidden = menu.classList.contains("hidden");
  menu.classList.toggle("hidden");
  if (chevron) chevron.classList.toggle("rotate-180", isHidden);
  if (btn) btn.setAttribute("aria-expanded", isHidden ? "true" : "false");
}

function closeUserProfileDropdown() {
  const menu = document.getElementById("userProfileDropdownMenu");
  const chevron = document.getElementById("userProfileChevron");
  const btn = document.getElementById("userProfileDropdownBtn");
  if (menu && !menu.classList.contains("hidden")) {
    menu.classList.add("hidden");
    if (chevron) chevron.classList.remove("rotate-180");
    if (btn) btn.setAttribute("aria-expanded", "false");
  }
}

function openAccountModal(id) {
  closeUserProfileDropdown();
  openModal(id);
}

function triggerLoginModal() {
  const modal =
    document.getElementById("loginModal") ||
    document.getElementById("login-modal");
  if (modal) modal.classList.remove("hidden");
  else window.location.href = "index.php?show_login=1";
}

function setFeedbackBox(box, msg, isSuccess) {
  box.textContent = msg;
  box.className = isSuccess
    ? "text-xs font-semibold px-3.5 py-2.5 rounded-xl border bg-emerald-500/15 border-emerald-500/30 text-emerald-300"
    : "text-xs font-semibold px-3.5 py-2.5 rounded-xl border bg-rose-500/15 border-rose-500/30 text-rose-300";
}

async function submitAccountAction(e, formId, feedbackId) {
  e.preventDefault();
  const form = document.getElementById(formId);
  const box = document.getElementById(feedbackId);
  const btn = form ? form.querySelector('button[type="submit"]') : null;
  if (!form || !box || !btn) return;

  const origText = btn.textContent;
  btn.disabled = true;
  btn.classList.add("opacity-80", "cursor-not-allowed");
  btn.textContent = "Saving...";
  box.className = "hidden";

  try {
    const res = await fetch("actions/update_account.php", {
      method: "POST",
      body: new FormData(form),
    });
    const data = await res.json();
    const ok = data.status === "success";
    setFeedbackBox(box, data.message, ok);

    if (ok) {
      if (formId === "profileUpdateForm")
        setTimeout(() => window.location.reload(), 900);
      else {
        form.reset();
        setTimeout(() => closeModal("changePasswordModal"), 1100);
      }
    }
  } catch {
    setFeedbackBox(box, "Network error. Please try again.", false);
  } finally {
    btn.disabled = false;
    btn.classList.remove("opacity-80", "cursor-not-allowed");
    btn.textContent = origText;
  }
}

async function handleModalLogin(e) {
  e.preventDefault();
  const form = e.target;
  const box = document.getElementById("loginFeedbackBox");
  const btn = form.querySelector('button[type="submit"]');
  if (!form || !box || !btn) return;

  const origText = btn.textContent;
  btn.disabled = true;
  btn.classList.add("opacity-80", "cursor-not-allowed");
  btn.textContent = "Signing in...";
  box.className = "hidden";

  try {
    const res = await fetch(
      form.getAttribute("action") || "actions/login.php",
      {
        method: "POST",
        headers: { "X-Requested-With": "XMLHttpRequest" },
        body: new FormData(form),
      },
    );

    if ((res.headers.get("content-type") || "").includes("application/json")) {
      const data = await res.json();
      if (data.status === "success") {
        setFeedbackBox(box, data.message || "Signed in! Redirecting...", true);
        window.location.href = data.redirect || "index.php";
        return;
      }
      setFeedbackBox(box, data.message || "Invalid email or password.", false);
    } else if (
      res.redirected &&
      !res.url.includes("error") &&
      !res.url.includes("show_login")
    ) {
      window.location.href = res.url;
      return;
    } else {
      setFeedbackBox(
        box,
        "Invalid email or password. Please check your credentials and try again.",
        false,
      );
    }
  } catch {
    setFeedbackBox(
      box,
      "Network error while signing in. Please try again.",
      false,
    );
  } finally {
    btn.disabled = false;
    btn.classList.remove("opacity-80", "cursor-not-allowed");
    btn.textContent = origText;
  }
}

function processLogout() {
  const btn = document.getElementById("confirmLogoutBtn");
  const btnText = document.getElementById("logoutBtnText");
  const spinner = document.getElementById("logoutSpinner");
  if (!btn) return;

  btn.disabled = true;
  btn.classList.add("opacity-80", "cursor-not-allowed");
  if (btnText) btnText.textContent = "Signing out...";
  if (spinner) spinner.classList.remove("hidden");
  setTimeout(() => {
    window.location.href = "actions/logout.php";
  }, 500);
}
