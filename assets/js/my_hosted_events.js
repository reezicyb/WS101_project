// assets/js/my_hosted_events.js

let activeHostedFilter = "all";
let currentModalEvent = null;

function applyHostedCardFilters() {
  const query = (document.getElementById("hostedSearchInput")?.value || "")
    .toLowerCase()
    .trim();
  const cards = document.querySelectorAll(".hosted-event-card");
  let visible = 0;

  cards.forEach((card) => {
    const matchesStatus =
      activeHostedFilter === "all" ||
      card.dataset.status === activeHostedFilter;
    const matchesSearch = !query || (card.dataset.search || "").includes(query);

    if (matchesStatus && matchesSearch) {
      card.classList.remove("hidden");
      visible++;
    } else {
      card.classList.add("hidden");
    }
  });

  const badge = document.getElementById("visibleHostedCount");
  if (badge) {
    badge.textContent = `${visible} ${visible === 1 ? "Event" : "Events"}`;
  }
}

function filterHostedCards(status, btn) {
  activeHostedFilter = status;

  document.querySelectorAll(".hosted-filter-btn").forEach((b) => {
    b.classList.remove(
      "bg-sky-500/20",
      "text-sky-300",
      "border",
      "border-sky-500/30",
    );
    b.classList.add("text-slate-400");
  });

  if (btn) {
    btn.classList.remove("text-slate-400");
    btn.classList.add(
      "bg-sky-500/20",
      "text-sky-300",
      "border",
      "border-sky-500/30",
    );
  }

  applyHostedCardFilters();
}

document
  .getElementById("hostedSearchInput")
  ?.addEventListener("input", applyHostedCardFilters);

function escapeHtml(str) {
  return String(str ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

function copyBuyerRef(refCode, btnEl) {
  if (navigator.clipboard) {
    navigator.clipboard.writeText(`#${refCode}`);
  }
  const original = btnEl.textContent;
  btnEl.textContent = "Copied!";
  btnEl.classList.add("text-emerald-400", "border-emerald-500/40");
  setTimeout(() => {
    btnEl.textContent = original;
    btnEl.classList.remove("text-emerald-400", "border-emerald-500/40");
  }, 1200);
}

function openEventAttendeesModal(cardEl) {
  const raw = cardEl.getAttribute("data-event");
  if (!raw) return;

  currentModalEvent = JSON.parse(raw);

  document.getElementById("modalEventRef").textContent =
    `#${currentModalEvent.ref_code}`;
  document.getElementById("modalEventTitle").textContent =
    currentModalEvent.title;
  document.getElementById("modalEventMeta").textContent =
    `${currentModalEvent.venue_name} · ${currentModalEvent.formatted_date} at ${currentModalEvent.formatted_time}`;

  const statusBadge = document.getElementById("modalEventStatus");
  if (currentModalEvent.is_past) {
    statusBadge.textContent = "ARCHIVED";
    statusBadge.className =
      "px-2.5 py-0.5 rounded-md bg-slate-800 text-slate-400 border border-slate-700 text-[10px] font-extrabold uppercase tracking-wider whitespace-nowrap";
  } else {
    statusBadge.textContent = "UPCOMING";
    statusBadge.className =
      "px-2.5 py-0.5 rounded-md bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 text-[10px] font-extrabold uppercase tracking-wider whitespace-nowrap";
  }

  document.getElementById("modalSeatsSummary").textContent =
    `${Number(currentModalEvent.tickets_sold).toLocaleString()} / ${Number(currentModalEvent.capacity).toLocaleString()}`;
  document.getElementById("modalRevenueSummary").textContent =
    `₱${Number(currentModalEvent.total_revenue).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

  // Render Confirmed Ticket Tier Breakdown Pills
  const breakdownEl = document.getElementById("modalTierBreakdown");
  if (breakdownEl) {
    const tierCounts = {};
    (currentModalEvent.attendees || []).forEach((b) => {
      if (b.status === "confirmed") {
        tierCounts[b.ticket_tier] = (tierCounts[b.ticket_tier] || 0) + 1;
      }
    });
    const entries = Object.entries(tierCounts);
    breakdownEl.innerHTML = entries
      .map(
        ([tier, count]) =>
          `<span class="px-3 py-1.5 rounded-xl bg-sky-500/10 border border-sky-500/20 text-sky-300 font-bold text-xs whitespace-nowrap">${escapeHtml(tier)}: ${count}</span>`,
      )
      .join("");
  }

  const searchInput = document.getElementById("modalBuyerSearch");
  const statusFilter = document.getElementById("modalBuyerStatusFilter");
  if (searchInput) searchInput.value = "";
  if (statusFilter) statusFilter.value = "all";

  renderModalBuyersTable();
  document.getElementById("eventAttendeesModal").classList.remove("hidden");
}

function closeEventAttendeesModal() {
  document.getElementById("eventAttendeesModal")?.classList.add("hidden");
}

function getTierBadgeClasses(tier) {
  const t = String(tier || "").toLowerCase();
  if (t.includes("vip")) {
    return "bg-amber-500/10 border-amber-500/30 text-amber-300";
  }
  if (t.includes("standard")) {
    return "bg-sky-500/10 border-sky-500/30 text-sky-300";
  }
  return "bg-emerald-500/10 border-emerald-500/30 text-emerald-300";
}

function renderModalBuyersTable() {
  const tbody = document.getElementById("modalBuyersTableBody");
  if (!tbody || !currentModalEvent) return;

  const query = (document.getElementById("modalBuyerSearch")?.value || "")
    .toLowerCase()
    .trim();
  const statusFilter =
    document.getElementById("modalBuyerStatusFilter")?.value || "all";

  const filtered = (currentModalEvent.attendees || []).filter((b) => {
    const matchesStatus = statusFilter === "all" || b.status === statusFilter;
    const blob =
      `#${b.ref_id} ${b.name} ${b.email} ${b.phone} ${b.ticket_tier}`.toLowerCase();
    const matchesSearch = !query || blob.includes(query);
    return matchesStatus && matchesSearch;
  });

  if (filtered.length === 0) {
    tbody.innerHTML = `
            <tr>
                <td colspan="7" class="p-12 text-center text-slate-400 text-xs">
                    <p class="font-bold text-white text-sm mb-1">No Ticket Buyers Found</p>
                    <p class="text-slate-500">No registrations match your current search or filter for this event.</p>
                </td>
            </tr>
        `;
    return;
  }

  tbody.innerHTML = filtered
    .map((b) => {
      const amountHtml =
        Number(b.amount) === 0
          ? `<span class="text-emerald-400 font-black">FREE</span>`
          : `<span class="text-white font-black">₱${Number(b.amount).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</span>`;

      const statusHtml =
        b.status === "confirmed"
          ? `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[10px] font-extrabold rounded-lg bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 uppercase whitespace-nowrap"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>CONFIRMED</span>`
          : `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[10px] font-extrabold rounded-lg bg-red-500/10 text-red-400 border border-red-500/30 uppercase whitespace-nowrap"><span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>CANCELLED</span>`;

      const tierClasses = getTierBadgeClasses(b.ticket_tier);

      return `
            <tr class="hover:bg-slate-800/40 transition-colors">
                <td class="py-4 pl-8 pr-4 whitespace-nowrap">
                    <button type="button"
                            onclick="copyBuyerRef('${escapeHtml(b.ref_id)}', this)"
                            title="Click to copy reference ID"
                            class="px-3 py-1.5 rounded-lg bg-slate-950 hover:bg-slate-800 border border-slate-800 font-mono font-extrabold text-sky-400 transition whitespace-nowrap">
                        #${escapeHtml(b.ref_id)}
                    </button>
                </td>
                <td class="py-4 px-4">
                    <div class="font-bold text-white text-sm whitespace-nowrap">${escapeHtml(b.name)}</div>
                    <div class="text-[11px] text-slate-400 whitespace-nowrap mt-0.5">${escapeHtml(b.email)} · ${escapeHtml(b.phone)}</div>
                </td>
                <td class="py-4 px-4 whitespace-nowrap">
                    <span class="inline-flex items-center px-3 py-1 rounded-lg border font-bold text-[11px] whitespace-nowrap ${tierClasses}">
                        ${escapeHtml(b.ticket_tier)}
                    </span>
                </td>
                <td class="py-4 px-4 font-mono whitespace-nowrap">${amountHtml}</td>
                <td class="py-4 px-4 text-slate-300 font-medium whitespace-nowrap">${escapeHtml(b.payment_method)}</td>
                <td class="py-4 px-4 whitespace-nowrap">${statusHtml}</td>
                <td class="py-4 pl-4 pr-8 text-slate-400 whitespace-nowrap">${escapeHtml(b.booked_at)}</td>
            </tr>
        `;
    })
    .join("");
}

function exportCurrentEventBuyersCSV() {
  if (
    !currentModalEvent ||
    !currentModalEvent.attendees ||
    currentModalEvent.attendees.length === 0
  ) {
    alert("There are no ticket buyers to export for this event yet.");
    return;
  }

  const headers = [
    "Ref ID",
    "Attendee Name",
    "Email",
    "Phone",
    "Ticket Tier",
    "Amount Paid",
    "Payment Method",
    "Status",
    "Booking Date",
  ];
  const rows = currentModalEvent.attendees.map((b) => [
    `#${b.ref_id}`,
    b.name,
    b.email,
    b.phone,
    b.ticket_tier,
    Number(b.amount).toFixed(2),
    b.payment_method,
    b.status.toUpperCase(),
    b.booked_at,
  ]);

  const csvContent = [headers, ...rows]
    .map((row) =>
      row
        .map((cell) => `"${String(cell ?? "").replace(/"/g, '""')}"`)
        .join(","),
    )
    .join("\r\n");

  const blob = new Blob([csvContent], { type: "text/csv;charset=utf-8;" });
  const url = URL.createObjectURL(blob);
  const a = document.createElement("a");
  const safeTitle = currentModalEvent.title
    .replace(/[^a-z0-9]+/gi, "_")
    .toLowerCase();
  a.href = url;
  a.download = `event_${currentModalEvent.ref_code}_${safeTitle}_buyers.csv`;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  URL.revokeObjectURL(url);
}

function openHostedDeleteModal(deleteUrl, eventTitle) {
  const modal = document.getElementById("deleteHostedModal");
  const titleEl = document.getElementById("deleteHostedEventName");
  const confirmBtn = document.getElementById("confirmHostedDeleteBtn");

  if (titleEl) titleEl.textContent = eventTitle;
  if (confirmBtn) confirmBtn.href = deleteUrl;
  if (modal) modal.classList.remove("hidden");
}

function closeHostedDeleteModal() {
  document.getElementById("deleteHostedModal")?.classList.add("hidden");
}

document.addEventListener("keydown", (e) => {
  if (e.key === "Escape") {
    closeEventAttendeesModal();
    closeHostedDeleteModal();
  }
});
