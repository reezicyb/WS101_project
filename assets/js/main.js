/**
 * EventPulse Management Suite — Central Application Script
 * Global controllers for modals, password toggles, dynamic form handlers,
 * venue management, deletion/cancellation workflows, and automated submission loading effects.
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
  if (input) {
    if (input.type === "password") {
      input.type = "text";
      btn.textContent = "Hide";
    } else {
      input.type = "password";
      btn.textContent = "Show";
    }
  }
}

// ==========================================
// 2. PAGE-SPECIFIC HANDLERS
// ==========================================

// index.php / event_card.php — Open Event Details Modal with Map Embed & Ticket Guard
function openEventDetailsModal(data) {
  const modal = document.getElementById("eventDetailsModal");
  if (!modal) return;

  const title = document.getElementById("modalTitle");
  const category = document.getElementById("modalCategory");
  const organizer = document.getElementById("modalOrganizer");
  const date = document.getElementById("modalDate");
  const description = document.getElementById("modalDescription");
  const venueName = document.getElementById("modalVenueName");
  const venueAddress = document.getElementById("modalVenueAddress");
  const iframe = document.getElementById("modalMapIframe");
  const reserveBtn = document.getElementById("modalReserveBtn");

  if (title) title.textContent = data.title;
  if (category) category.textContent = data.category;
  if (organizer) organizer.textContent = data.organizer;
  if (date) date.textContent = data.date;
  if (description) description.textContent = data.description;
  if (venueName) venueName.textContent = "📍 " + data.venue_name;
  if (venueAddress) venueAddress.textContent = data.venue_address;
  if (iframe) iframe.src = data.maps_url;

  // Handle Modal Button Behavior for Existing Ticket Holders
  if (reserveBtn) {
    if (data.has_ticket) {
      reserveBtn.textContent = "You Have a Ticket Already (View Pass)";
      reserveBtn.className =
        "w-1/2 bg-emerald-500/20 border border-emerald-500/40 text-emerald-400 font-bold py-3 rounded-xl text-xs transition text-center flex items-center justify-center gap-2";
      reserveBtn.onclick = function () {
        closeModal("eventDetailsModal");
        window.location.href = "my_registrations.php";
      };
    } else {
      reserveBtn.textContent = "Reserve Tickets Now";
      reserveBtn.className =
        "w-1/2 bg-gradient-to-r from-blue-600 to-sky-600 hover:from-blue-500 hover:to-sky-500 text-white font-bold py-3 rounded-xl text-xs shadow-lg shadow-blue-600/25 transition";
      reserveBtn.onclick = function () {
        closeModal("eventDetailsModal");
        window.location.href = "register.php?event_id=" + data.id;
      };
    }
  }

  openModal("eventDetailsModal");
}

// index.php / event_card.php — Unauthenticated Ticket Reservation Trigger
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

// my_hosted_events.php & admin_dashboard.php — Deletion Modal Workflows
function confirmDeletion(url) {
  const confirmBtn = document.getElementById("confirmDeleteBtn");
  const deleteModal = document.getElementById("deleteModal");

  if (confirmBtn) confirmBtn.setAttribute("href", url);
  if (deleteModal) deleteModal.classList.remove("hidden");
}

function closeDeleteModal() {
  closeModal("deleteModal");
}

// my_registrations.php — Cancellation Modal Workflows
function confirmCancellation(url) {
  const confirmBtn = document.getElementById("confirmCancelBtn");
  const cancelModal = document.getElementById("cancelModal");

  if (confirmBtn) confirmBtn.setAttribute("href", url);
  if (cancelModal) cancelModal.classList.remove("hidden");
}

function closeCancelModal() {
  closeModal("cancelModal");
}

// register.php — Ticket Tier Pricing & Payment Box Toggle
function checkFreeTicket() {
  const select = document.getElementById("ticket_type_id");
  if (!select || select.options.length === 0) return;

  const selectedOption = select.options[select.selectedIndex];
  const price = parseFloat(selectedOption.getAttribute("data-price"));
  const paymentBox = document.getElementById("payment_method_box");

  if (paymentBox) {
    if (price === 0) {
      paymentBox.classList.add("hidden");
    } else {
      paymentBox.classList.remove("hidden");
    }
  }
}

// create_event.php / edit_event.php — Venue & Ticket Configuration Toggles
function toggleVenueFields(isNew) {
  const existingBox = document.getElementById("existing_venue_box");
  const newBox = document.getElementById("new_venue_box");

  if (existingBox && newBox) {
    if (isNew) {
      existingBox.classList.add("hidden");
      newBox.classList.remove("hidden");
    } else {
      existingBox.classList.remove("hidden");
      newBox.classList.add("hidden");
    }
  }
}

function toggleTicketBox(type) {
  const toggle = document.getElementById(type + "_enabled");
  const detailsBox = document.getElementById(type + "_details");

  if (toggle && detailsBox) {
    if (toggle.checked) {
      detailsBox.classList.remove("hidden");
      detailsBox.classList.add("grid");
    } else {
      detailsBox.classList.add("hidden");
      detailsBox.classList.remove("grid");
    }
  }
}

// ==========================================
// 3. LOGOUT & MODAL ACTION PROCESSORS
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
      window.location.href = "logout.php";
    }, 500);
  }
}

// ==========================================
// 4. AUTOMATED FORM & MODAL INITIALIZATION
// ==========================================

document.addEventListener("DOMContentLoaded", () => {
  // Execute free ticket tier check on registration page load
  checkFreeTicket();

  // Automatic Loading Spinner Injection for All Standard Forms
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

  // Handle Dynamic Loading Feedback for Confirmation & Action Links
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

  // Global Outside Backdrop Click Handler to Dismiss Modals
  window.addEventListener("click", (event) => {
    if (event.target.classList.contains("bg-slate-950/80")) {
      event.target.classList.add("hidden");
    }
  });
});
