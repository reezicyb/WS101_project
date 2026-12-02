/**
 * EventPulse — My Registrations Controller
 */

let currentTicketStatusFilter = "all";

function applyTicketFilters() {
  const searchInput = document.getElementById("ticketSearchInput");
  const query = (searchInput ? searchInput.value : "").trim().toLowerCase();
  const rows = document.querySelectorAll(".ticket-booking-row");
  const countBadge = document.getElementById("visibleTicketCount");

  let visibleCount = 0;

  rows.forEach((row) => {
    const rowStatus = (row.getAttribute("data-status") || "").toLowerCase();
    const rowSearch = (row.getAttribute("data-search") || "").toLowerCase();

    const matchesStatus =
      currentTicketStatusFilter === "all" ||
      rowStatus === currentTicketStatusFilter;
    const matchesSearch = query === "" || rowSearch.includes(query);

    if (matchesStatus && matchesSearch) {
      row.classList.remove("hidden");
      visibleCount++;
    } else {
      row.classList.add("hidden");
    }
  });

  if (countBadge) {
    countBadge.textContent = `${visibleCount} ${
      visibleCount === 1 ? "Registration" : "Registrations"
    }`;
  }
}

function filterTicketRows(status, activeBtn) {
  currentTicketStatusFilter = status;

  document.querySelectorAll(".ticket-filter-btn").forEach((btn) => {
    btn.classList.remove(
      "bg-sky-500/20",
      "text-sky-300",
      "border",
      "border-sky-500/30",
    );
    btn.classList.add("text-slate-400");
  });

  if (activeBtn) {
    activeBtn.classList.remove("text-slate-400");
    activeBtn.classList.add(
      "bg-sky-500/20",
      "text-sky-300",
      "border",
      "border-sky-500/30",
    );
  }

  applyTicketFilters();
}

function openTicketCancelModal(cancelUrl, eventTitle) {
  const modal = document.getElementById("cancelTicketModal");
  const titleEl = document.getElementById("cancelTicketEventName");
  const confirmBtn = document.getElementById("confirmTicketCancelBtn");

  if (!modal || !confirmBtn) return;

  if (titleEl) {
    titleEl.textContent = eventTitle || "";
  }
  confirmBtn.setAttribute("href", cancelUrl);
  modal.classList.remove("hidden");
}

function closeTicketCancelModal() {
  document.getElementById("cancelTicketModal")?.classList.add("hidden");
}

function copyTicketRef(refCode, btnEl) {
  if (navigator.clipboard) {
    navigator.clipboard.writeText(`#${refCode}`);
  }
  const prev = btnEl.textContent;
  btnEl.textContent = "Copied!";
  btnEl.classList.add("text-emerald-400", "border-emerald-500/40");
  setTimeout(() => {
    btnEl.textContent = prev;
    btnEl.classList.remove("text-emerald-400", "border-emerald-500/40");
  }, 1200);
}

function copyPassRefCode(btnEl) {
  const code = (btnEl.textContent || "").trim();
  if (!code || code === "Copied!") return;
  if (navigator.clipboard) {
    navigator.clipboard.writeText(code);
  }
  const prev = btnEl.textContent;
  btnEl.textContent = "Copied!";
  btnEl.classList.add("text-emerald-400");
  setTimeout(() => {
    btnEl.textContent = prev;
    btnEl.classList.remove("text-emerald-400");
  }, 1200);
}

function openTicketPassModal(btnEl) {
  const raw = btnEl.getAttribute("data-pass");
  if (!raw) return;
  const pass = JSON.parse(raw);

  const statusBadge = document.getElementById("passStatusBadge");
  if (statusBadge) {
    if (pass.is_confirmed) {
      statusBadge.textContent = "CONFIRMED";
      statusBadge.className =
        "px-2.5 py-0.5 rounded-md bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 text-[10px] font-extrabold uppercase tracking-wider";
    } else {
      statusBadge.textContent = "CANCELLED";
      statusBadge.className =
        "px-2.5 py-0.5 rounded-md bg-red-500/10 text-red-400 border border-red-500/30 text-[10px] font-extrabold uppercase tracking-wider";
    }
  }

  document.getElementById("passEventTitle").textContent =
    pass.event_title || "";
  const metaParts = [pass.venue_name, pass.event_date].filter(Boolean);
  document.getElementById("passEventMeta").textContent = metaParts.join(" · ");

  document.getElementById("passRefCopyBtn").textContent = `#${pass.ref_id}`;
  document.getElementById("passTierLabel").textContent = pass.ticket_name || "";
  document.getElementById("passPaymentMethod").textContent =
    pass.payment_label || "";
  document.getElementById("passBookedAt").textContent = pass.booked_at || "";

  const amountEl = document.getElementById("passAmountPaid");
  const amt = Number(pass.total_amount || 0);
  if (amt === 0) {
    amountEl.textContent = "FREE";
    amountEl.className = "font-mono font-black text-base text-emerald-400";
  } else {
    amountEl.textContent = `₱${amt.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    amountEl.className = "font-mono font-black text-base text-white";
  }

  document.getElementById("ticketPassModal")?.classList.remove("hidden");
}

function closeTicketPassModal() {
  document.getElementById("ticketPassModal")?.classList.add("hidden");
}

document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.getElementById("ticketSearchInput");
  if (searchInput) {
    searchInput.addEventListener("input", applyTicketFilters);
  }

  const cancelModal = document.getElementById("cancelTicketModal");
  if (cancelModal) {
    cancelModal.addEventListener("click", (e) => {
      if (e.target === cancelModal) {
        closeTicketCancelModal();
      }
    });
  }
});

document.addEventListener("keydown", (e) => {
  if (e.key === "Escape") {
    closeTicketPassModal();
    closeTicketCancelModal();
  }
});
