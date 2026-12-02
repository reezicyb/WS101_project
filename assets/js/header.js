/**
 * assets/js/header.js — Core Modal, Event Details, Confirmation & Form Spinners
 */

const SPINNER_SVG = `<svg class="auto-spinner animate-spin w-4 h-4 ml-2 inline-block text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>`;

function syncGuestNavPill(hash) {
  const homeBtn = document.querySelector('[data-nav-id="guest-nav-home"]');
  const eventsBtn = document.querySelector('[data-nav-id="guest-nav-events"]');
  if (!homeBtn || !eventsBtn) return;

  const activeCls = [
    "bg-gradient-to-b",
    "from-sky-500",
    "to-blue-600",
    "border-t",
    "border-white/25",
    "text-white",
    "font-bold",
    "shadow-[0_2px_0_#1e40af,0_6px_14px_rgba(37,99,235,0.28)]",
  ];
  const inactiveCls = [
    "text-slate-400",
    "hover:text-white",
    "hover:bg-slate-800/60",
    "font-semibold",
  ];
  const onEvents = hash === "#discoverEventsSection";

  const applyState = (el, isActive) => {
    el.classList.remove(...(isActive ? inactiveCls : activeCls));
    el.classList.add(...(isActive ? activeCls : inactiveCls));
    const svg = el.querySelector("svg");
    if (svg) {
      svg.classList.toggle("text-white", isActive);
      svg.classList.toggle("text-slate-400", !isActive);
      svg.classList.toggle("group-hover:text-sky-400", !isActive);
    }
  };

  applyState(homeBtn, !onEvents);
  applyState(eventsBtn, onEvents);
}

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
  const show = input.type === "password";
  input.type = show ? "text" : "password";
  if (btn) btn.textContent = show ? "Hide" : "Show";
}

function openEventDetailsModal(data) {
  if (!document.getElementById("eventDetailsModal")) return;

  const textFields = {
    modalTitle: data.title || "",
    modalCategory: data.category || "Academic & Tech",
    modalUrgency: data.urgency || "Upcoming",
    modalOrganizer: data.organizer || "System Organizer",
    modalDate: data.date || "",
    modalPriceRange: data.price_label || "Free Admission",
    modalSeatsLeft: data.seats_label || "Available",
    modalDescription: data.description || "",
    modalVenueName: "📍 " + (data.venue_name || ""),
    modalVenueAddress: data.venue_address || "",
    copyAddressText: "Copy Address",
  };

  Object.entries(textFields).forEach(([id, val]) => {
    const el = document.getElementById(id);
    if (el) el.textContent = val;
  });

  const iframe = document.getElementById("modalMapIframe");
  if (iframe) {
    iframe.src =
      data.latitude && data.longitude
        ? `https://maps.google.com/maps?q=${data.latitude},${data.longitude}&z=16&output=embed`
        : data.maps_url || "";
  }

  const bannerImg = document.getElementById("modalBannerImg");
  if (bannerImg) {
    bannerImg.src = data.banner_url || "";
    bannerImg.style.display = data.banner_url ? "block" : "none";
  }

  const reserveBtn = document.getElementById("modalReserveBtn");
  if (reserveBtn) {
    const primaryCls =
      "w-2/3 bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-bold py-3 rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-blue-600/25 transition";
    if (data.has_ticket) {
      reserveBtn.textContent = "You Have a Ticket Already (View Pass)";
      reserveBtn.className =
        "w-2/3 bg-emerald-500/20 border border-emerald-500/40 text-emerald-400 font-bold py-3 rounded-xl text-xs transition text-center flex items-center justify-center gap-2";
      reserveBtn.onclick = () => {
        closeModal("eventDetailsModal");
        window.location.href = "my_registration.php";
      };
    } else if (data.is_logged_in === false) {
      reserveBtn.textContent = "Sign In to Reserve Tickets";
      reserveBtn.className = primaryCls;
      reserveBtn.onclick = () => {
        closeModal("eventDetailsModal");
        if (typeof triggerLoginModal === "function") triggerLoginModal();
      };
    } else {
      reserveBtn.textContent = "Reserve Tickets Now";
      reserveBtn.className = primaryCls;
      reserveBtn.onclick = () => {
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
  if (!addressEl || !navigator.clipboard || !window.isSecureContext) return;

  navigator.clipboard.writeText(addressEl.textContent.trim()).then(() => {
    if (labelEl) {
      labelEl.textContent = "Copied!";
      setTimeout(() => {
        labelEl.textContent = "Copy Address";
      }, 2000);
    }
  });
}

function confirmDeletion(url) {
  const btn = document.getElementById("confirmDeleteBtn");
  if (btn) btn.setAttribute("href", url);
  openModal("deleteModal");
}
const closeDeleteModal = () => closeModal("deleteModal");

function confirmCancellation(url) {
  const btn = document.getElementById("confirmCancelBtn");
  if (btn) btn.setAttribute("href", url);
  openModal("cancelModal");
}
const closeCancelModal = () => closeModal("cancelModal");

window.addEventListener("hashchange", () =>
  syncGuestNavPill(window.location.hash),
);

document.addEventListener("DOMContentLoaded", () => {
  syncGuestNavPill(window.location.hash);

  document.addEventListener("click", (e) => {
    const wrapper = document.getElementById("userProfileDropdownWrapper");
    if (
      wrapper &&
      !wrapper.contains(e.target) &&
      typeof closeUserProfileDropdown === "function"
    ) {
      closeUserProfileDropdown();
    }
  });

  document.querySelectorAll("form").forEach((form) => {
    form.addEventListener("submit", function () {
      const btn = this.querySelector('button[type="submit"]');
      if (btn && !btn.dataset.noLoading) {
        btn.disabled = true;
        btn.classList.add("opacity-80", "cursor-not-allowed");
        if (!btn.querySelector(".auto-spinner"))
          btn.insertAdjacentHTML("beforeend", SPINNER_SVG);
      }
    });
  });

  [
    document.getElementById("confirmDeleteBtn"),
    document.getElementById("confirmCancelBtn"),
    ...document.querySelectorAll(".action-toggle-btn"),
  ]
    .filter(Boolean)
    .forEach((link) => {
      link.addEventListener("click", function () {
        this.classList.add("opacity-80", "pointer-events-none");
        if (!this.querySelector(".auto-spinner"))
          this.insertAdjacentHTML("beforeend", SPINNER_SVG);
      });
    });

  window.addEventListener("mousedown", (e) => {
    if (
      e.target.classList.contains("bg-slate-950/80") ||
      e.target.classList.contains("bg-slate-950/85")
    ) {
      e.target.classList.add("hidden");
    }
  });
});
