/**
 * EventPulse Management Suite — Central Application Script
 * Global controllers for modals, password toggles, header dropdowns,
 * account/profile AJAX modals, and confirmation dialogs.
 */

// ==========================================
// 1. GLOBAL MODAL & UI CONTROLLERS
// ==========================================

function openModal(id) {
  const modal = document.getElementById(id);
  if (modal) modal.classList.remove("hidden");
}

function closeModal(id) {
  const modal = document.getElementById(id);
  if (modal) modal.classList.add("hidden");
}

function switchModal(closeId, openId) {
  closeModal(closeId);
  openModal(openId);
}

function togglePassword(inputId, btn) {
  const input = document.getElementById(inputId);
  if (!input) return;

  if (input.type === "password") {
    input.type = "text";
    if (btn) btn.textContent = "Hide";
  } else {
    input.type = "password";
    if (btn) btn.textContent = "Show";
  }
}

// ==========================================
// 2. HEADER USER PROFILE DROPDOWN & ACCOUNT MODALS
// ==========================================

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

    box.textContent = data.message;
    if (data.status === "success") {
      box.className =
        "text-xs font-semibold px-3.5 py-2.5 rounded-xl border bg-emerald-500/15 border-emerald-500/30 text-emerald-300";
      if (formId === "profileUpdateForm") {
        setTimeout(() => window.location.reload(), 900);
      } else {
        form.reset();
        setTimeout(() => closeModal("changePasswordModal"), 1100);
      }
    } else {
      box.className =
        "text-xs font-semibold px-3.5 py-2.5 rounded-xl border bg-rose-500/15 border-rose-500/30 text-rose-300";
    }
  } catch (err) {
    box.textContent = "Network error. Please try again.";
    box.className =
      "text-xs font-semibold px-3.5 py-2.5 rounded-xl border bg-rose-500/15 border-rose-500/30 text-rose-300";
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

    const contentType = res.headers.get("content-type") || "";
    if (contentType.includes("application/json")) {
      const data = await res.json();
      if (data.status === "success") {
        box.textContent = data.message || "Signed in! Redirecting...";
        box.className =
          "text-xs font-semibold px-3.5 py-2.5 rounded-xl border bg-emerald-500/15 border-emerald-500/30 text-emerald-300";
        window.location.href = data.redirect || "index.php";
        return;
      }
      box.textContent = data.message || "Invalid email or password.";
      box.className =
        "text-xs font-semibold px-3.5 py-2.5 rounded-xl border bg-rose-500/15 border-rose-500/30 text-rose-300";
    } else {
      if (
        res.redirected &&
        !res.url.includes("error") &&
        !res.url.includes("show_login")
      ) {
        window.location.href = res.url;
        return;
      }
      box.textContent =
        "Invalid email or password. Please check your credentials and try again.";
      box.className =
        "text-xs font-semibold px-3.5 py-2.5 rounded-xl border bg-rose-500/15 border-rose-500/30 text-rose-300";
    }
  } catch (err) {
    box.textContent = "Network error while signing in. Please try again.";
    box.className =
      "text-xs font-semibold px-3.5 py-2.5 rounded-xl border bg-rose-500/15 border-rose-500/30 text-rose-300";
  } finally {
    btn.disabled = false;
    btn.classList.remove("opacity-80", "cursor-not-allowed");
    btn.textContent = origText;
  }
}

// ==========================================
// 3. EVENT DETAILS MODAL & SHARED HELPERS
// ==========================================

function openEventDetailsModal(data) {
  const modal = document.getElementById("eventDetailsModal");
  if (!modal) return;

  const title = document.getElementById("modalTitle");
  const category = document.getElementById("modalCategory");
  const urgency = document.getElementById("modalUrgency");
  const organizer = document.getElementById("modalOrganizer");
  const date = document.getElementById("modalDate");
  const priceRange = document.getElementById("modalPriceRange");
  const seatsLeft = document.getElementById("modalSeatsLeft");
  const description = document.getElementById("modalDescription");
  const venueName = document.getElementById("modalVenueName");
  const venueAddress = document.getElementById("modalVenueAddress");
  const copyText = document.getElementById("copyAddressText");
  const iframe = document.getElementById("modalMapIframe");
  const bannerImg = document.getElementById("modalBannerImg");
  const reserveBtn = document.getElementById("modalReserveBtn");

  if (title) title.textContent = data.title || "";
  if (category) category.textContent = data.category || "Academic & Tech";
  if (urgency) urgency.textContent = data.urgency || "Upcoming";
  if (organizer) organizer.textContent = data.organizer || "System Organizer";
  if (date) date.textContent = data.date || "";
  if (priceRange) priceRange.textContent = data.price_label || "Free Admission";
  if (seatsLeft) seatsLeft.textContent = data.seats_label || "Available";
  if (description) description.textContent = data.description || "";
  if (venueName) venueName.textContent = "📍 " + (data.venue_name || "");
  if (venueAddress) venueAddress.textContent = data.venue_address || "";
  if (copyText) copyText.textContent = "Copy Address";
  if (iframe) iframe.src = data.maps_url || "";

  if (bannerImg) {
    if (data.banner_url) {
      bannerImg.src = data.banner_url;
      bannerImg.style.display = "block";
    } else {
      bannerImg.style.display = "none";
    }
  }

  if (reserveBtn) {
    if (data.has_ticket) {
      reserveBtn.textContent = "You Have a Ticket Already (View Pass)";
      reserveBtn.className =
        "w-2/3 bg-emerald-500/20 border border-emerald-500/40 text-emerald-400 font-bold py-3 rounded-xl text-xs transition text-center flex items-center justify-center gap-2";
      reserveBtn.onclick = function () {
        closeModal("eventDetailsModal");
        window.location.href = "my_registration.php";
      };
    } else if (data.is_logged_in === false) {
      reserveBtn.textContent = "Sign In to Reserve Tickets";
      reserveBtn.className =
        "w-2/3 bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-bold py-3 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/25 transition";
      reserveBtn.onclick = function () {
        closeModal("eventDetailsModal");
        triggerLoginModal();
      };
    } else {
      reserveBtn.textContent = "Reserve Tickets Now";
      reserveBtn.className =
        "w-2/3 bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-bold py-3 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/25 transition";
      reserveBtn.onclick = function () {
        closeModal("eventDetailsModal");
        window.location.href = "register_event.php?event_id=" + data.id;
      };
    }
  }

  openModal("eventDetailsModal");
}

function copyModalVenueAddress() {
  const addressEl = document.getElementById("modalVenueAddress");
  const labelEl = document.getElementById("copyAddressText");
  if (!addressEl) return;

  const text = addressEl.textContent.trim();
  if (navigator.clipboard && window.isSecureContext) {
    navigator.clipboard.writeText(text).then(() => {
      if (labelEl) {
        labelEl.textContent = "Copied!";
        setTimeout(() => {
          labelEl.textContent = "Copy Address";
        }, 2000);
      }
    });
  }
}

function triggerLoginModal() {
  const modal =
    document.getElementById("loginModal") ||
    document.getElementById("login-modal");
  if (modal) {
    modal.classList.remove("hidden");
  } else {
    window.location.href = "index.php?show_login=1";
  }
}

function confirmDeletion(url) {
  const confirmBtn = document.getElementById("confirmDeleteBtn");
  if (confirmBtn) confirmBtn.setAttribute("href", url);
  openModal("deleteModal");
}

function closeDeleteModal() {
  closeModal("deleteModal");
}

function confirmCancellation(url) {
  const confirmBtn = document.getElementById("confirmCancelBtn");
  if (confirmBtn) confirmBtn.setAttribute("href", url);
  openModal("cancelModal");
}

function closeCancelModal() {
  closeModal("cancelModal");
}

// ==========================================
// 4. LOGOUT & GLOBAL INITIALIZATION
// ==========================================

function processLogout() {
  const btn = document.getElementById("confirmLogoutBtn");
  const btnText = document.getElementById("logoutBtnText");
  const spinner = document.getElementById("logoutSpinner");

  if (btn) {
    btn.disabled = true;
    btn.classList.add("opacity-80", "cursor-not-allowed");
    if (btnText) btnText.textContent = "Signing out...";
    if (spinner) spinner.classList.remove("hidden");

    setTimeout(() => {
      window.location.href = "actions/logout.php";
    }, 500);
  }
}

document.addEventListener("DOMContentLoaded", () => {
  // Close profile dropdown when clicking outside
  document.addEventListener("click", (e) => {
    const wrapper = document.getElementById("userProfileDropdownWrapper");
    if (wrapper && !wrapper.contains(e.target)) {
      closeUserProfileDropdown();
    }
  });

  // Automated loading spinner for standard non-AJAX forms
  const forms = document.querySelectorAll("form");
  forms.forEach((form) => {
    form.addEventListener("submit", function () {
      const submitBtn = this.querySelector('button[type="submit"]');

      if (submitBtn && !submitBtn.dataset.noLoading) {
        submitBtn.disabled = true;
        submitBtn.classList.add("opacity-80", "cursor-not-allowed");

        if (!submitBtn.querySelector(".auto-spinner")) {
          const spinnerSvg = `
            <svg class="auto-spinner animate-spin w-4 h-4 ml-2 inline-block text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
          `;
          submitBtn.insertAdjacentHTML("beforeend", spinnerSvg);
        }
      }
    });
  });

  const actionLinks = [
    document.getElementById("confirmDeleteBtn"),
    document.getElementById("confirmCancelBtn"),
    ...document.querySelectorAll(".action-toggle-btn"),
  ];

  actionLinks.forEach((link) => {
    if (link) {
      link.addEventListener("click", function () {
        this.classList.add("opacity-80", "pointer-events-none");
        if (!this.querySelector(".auto-spinner")) {
          const spinnerSvg = `
            <svg class="auto-spinner animate-spin w-4 h-4 ml-2 inline-block text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
          `;
          this.insertAdjacentHTML("beforeend", spinnerSvg);
        }
      });
    }
  });

  // Global Outside Backdrop Mousedown Handler
  window.addEventListener("mousedown", (event) => {
    if (
      event.target.classList.contains("bg-slate-950/80") ||
      event.target.classList.contains("bg-slate-950/85")
    ) {
      event.target.classList.add("hidden");
    }
  });
});
