/**
 * assets/js/my_hosted_events.js — Organizer Hosted Events Controller
 */

let activeHostedFilter = "all";
let currentModalEventData = null;

function escapeHtml(str) {
  return String(str ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;");
}

function applyHostedCardFilters() {
  const query = (document.getElementById("hostedSearchInput")?.value || "")
    .trim()
    .toLowerCase();

  let visibleCount = 0;

  document.querySelectorAll(".hosted-event-card").forEach((card) => {
    const haystack = (card.dataset.search || "").toLowerCase();
    const status = card.dataset.status || "upcoming";

    const matchesSearch = !query || haystack.includes(query);
    const matchesStatus =
      activeHostedFilter === "all" || status === activeHostedFilter;

    const show = matchesSearch && matchesStatus;
    card.style.display = show ? "" : "none";
    if (show) visibleCount++;
  });

  const badge = document.getElementById("visibleHostedCount");
  if (badge) {
    badge.textContent = `${visibleCount} ${visibleCount === 1 ? "Event" : "Events"}`;
  }
}

window.filterHostedCards = function (status, btn) {
  activeHostedFilter = status || "all";

  document.querySelectorAll(".hosted-filter-btn").forEach((b) => {
    b.className =
      "hosted-filter-btn px-3 py-1 rounded-lg text-slate-400 hover:text-white transition";
  });
  if (btn) {
    btn.className =
      "hosted-filter-btn px-3 py-1 rounded-lg bg-sky-500/20 text-sky-300 border border-sky-500/30 transition";
  }

  applyHostedCardFilters();
};

document.addEventListener("input", (e) => {
  if (e.target && e.target.id === "hostedSearchInput") {
    applyHostedCardFilters();
  }
});

// =========================================================================
// TICKET BUYERS & ATTENDEE MODAL
// =========================================================================
window.copyRefBadge = function (refCode, btnEl) {
  if (!navigator.clipboard) return;
  navigator.clipboard.writeText(`#${refCode}`).then(() => {
    if (!btnEl) return;
    const orig = btnEl.textContent;
    btnEl.textContent = "Copied!";
    setTimeout(() => {
      btnEl.textContent = orig;
    }, 1200);
  });
};

window.renderModalBuyersTable = function () {
  const tbody = document.getElementById("modalBuyersTableBody");
  if (!tbody || !currentModalEventData) return;

  const query = (document.getElementById("modalBuyerSearch")?.value || "")
    .trim()
    .toLowerCase();
  const statusFilter = (
    document.getElementById("modalBuyerStatusFilter")?.value || "all"
  ).toLowerCase();

  const list = (currentModalEventData.attendees || []).filter((a) => {
    const attStatus = (a.status || "confirmed").toLowerCase();
    const matchesStatus = statusFilter === "all" || attStatus === statusFilter;
    if (!matchesStatus) return false;

    if (!query) return true;
    const haystack =
      `#${a.ref_id} ${a.name} ${a.email} ${a.phone} ${a.ticket_tier}`.toLowerCase();
    return haystack.includes(query);
  });

  if (list.length === 0) {
    tbody.innerHTML = `<tr><td colspan="7" class="py-12 px-8 text-center text-slate-500 font-semibold">No matching ticket buyers found.</td></tr>`;
    return;
  }

  tbody.innerHTML = list
    .map((a) => {
      const amount = Number(a.amount || 0).toLocaleString("en-PH", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      });
      const isConfirmed =
        (a.status || "confirmed").toLowerCase() === "confirmed";
      const statusBadge = isConfirmed
        ? `<span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[10px] font-extrabold uppercase tracking-wider bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">Confirmed</span>`
        : `<span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[10px] font-extrabold uppercase tracking-wider bg-red-500/10 text-red-400 border border-red-500/30">${escapeHtml(a.status)}</span>`;

      return `
        <tr class="hover:bg-slate-800/40 transition-colors">
          <td class="py-3.5 pl-8 pr-4 whitespace-nowrap">
            <button type="button" onclick="copyRefBadge('${escapeHtml(a.ref_id)}', this)"
                    class="px-2.5 py-1 rounded-lg bg-slate-950 hover:bg-sky-500/15 border border-slate-800 hover:border-sky-500/40 text-sky-400 font-mono text-xs font-extrabold transition"
                    title="Click to copy reference ID">
              #${escapeHtml(a.ref_id)}
            </button>
          </td>
          <td class="py-3.5 px-4">
            <p class="font-bold text-white">${escapeHtml(a.name)}</p>
            <p class="text-[11px] text-slate-400">${escapeHtml(a.email)} · ${escapeHtml(a.phone)}</p>
          </td>
          <td class="py-3.5 px-4 whitespace-nowrap">
            <span class="px-2.5 py-1 rounded-lg bg-slate-950 border border-slate-800 text-slate-200 font-semibold text-[11px]">
              ${escapeHtml(a.ticket_tier)}
            </span>
          </td>
          <td class="py-3.5 px-4 whitespace-nowrap font-mono font-bold text-emerald-400">&#8369;${amount}</td>
          <td class="py-3.5 px-4 whitespace-nowrap text-slate-300">${escapeHtml(a.payment_method)}</td>
          <td class="py-3.5 px-4 whitespace-nowrap">${statusBadge}</td>
          <td class="py-3.5 pl-4 pr-8 whitespace-nowrap text-slate-400">${escapeHtml(a.booked_at)}</td>
        </tr>
      `;
    })
    .join("");
};

window.openEventAttendeesModal = function (cardEl) {
  const raw = cardEl?.getAttribute("data-event");
  if (!raw) return;

  try {
    currentModalEventData = JSON.parse(raw);
  } catch (err) {
    return;
  }

  const refEl = document.getElementById("modalEventRef");
  const statusEl = document.getElementById("modalEventStatus");
  const titleEl = document.getElementById("modalEventTitle");
  const metaEl = document.getElementById("modalEventMeta");
  const seatsEl = document.getElementById("modalSeatsSummary");
  const revEl = document.getElementById("modalRevenueSummary");
  const tierEl = document.getElementById("modalTierBreakdown");
  const searchInput = document.getElementById("modalBuyerSearch");
  const statusSelect = document.getElementById("modalBuyerStatusFilter");

  if (refEl) refEl.textContent = `#${currentModalEventData.ref_code}`;
  if (titleEl) titleEl.textContent = currentModalEventData.title;
  if (metaEl) {
    metaEl.textContent = `${currentModalEventData.venue_name} · ${currentModalEventData.formatted_date} at ${currentModalEventData.formatted_time}`;
  }

  if (statusEl) {
    if (currentModalEventData.is_past) {
      statusEl.textContent = "ARCHIVED";
      statusEl.className =
        "px-2.5 py-0.5 rounded-md text-[10px] font-extrabold uppercase tracking-wider whitespace-nowrap bg-slate-800 text-slate-300 border border-slate-700";
    } else {
      statusEl.textContent = "UPCOMING";
      statusEl.className =
        "px-2.5 py-0.5 rounded-md text-[10px] font-extrabold uppercase tracking-wider whitespace-nowrap bg-emerald-500/15 text-emerald-300 border border-emerald-500/30";
    }
  }

  if (seatsEl) {
    seatsEl.textContent = `${Number(currentModalEventData.tickets_sold || 0).toLocaleString()} / ${Number(currentModalEventData.capacity || 0).toLocaleString()}`;
  }

  if (revEl) {
    revEl.textContent =
      "₱" +
      Number(currentModalEventData.total_revenue || 0).toLocaleString("en-PH", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      });
  }

  if (tierEl) {
    const counts = {};
    (currentModalEventData.attendees || []).forEach((a) => {
      if ((a.status || "confirmed").toLowerCase() === "confirmed") {
        const tier = a.ticket_tier || "General";
        counts[tier] = (counts[tier] || 0) + 1;
      }
    });
    const entries = Object.entries(counts);
    tierEl.innerHTML = entries.length
      ? entries
          .map(
            ([tier, cnt]) =>
              `<span class="px-3 py-1.5 rounded-xl bg-slate-950 border border-slate-800 text-slate-300 font-semibold whitespace-nowrap">${escapeHtml(tier)}: <strong class="text-sky-400 font-mono">${cnt}</strong></span>`,
          )
          .join("")
      : "";
  }

  if (searchInput) searchInput.value = "";
  if (statusSelect) statusSelect.value = "all";

  window.renderModalBuyersTable();

  const modal = document.getElementById("eventAttendeesModal");
  if (modal) {
    modal.classList.remove("hidden");
    modal.classList.add("flex");
  }
};

window.closeEventAttendeesModal = function () {
  const modal = document.getElementById("eventAttendeesModal");
  if (modal) {
    modal.classList.add("hidden");
    modal.classList.remove("flex");
  }
};

window.exportCurrentEventBuyersCSV = function () {
  if (!currentModalEventData || !currentModalEventData.attendees) return;

  const headers = [
    "Ref ID",
    "Name",
    "Email",
    "Phone",
    "Ticket Tier",
    "Paid",
    "Payment Method",
    "Status",
    "Booked At",
  ];
  const rows = currentModalEventData.attendees.map((a) => [
    a.ref_id,
    a.name,
    a.email,
    a.phone,
    a.ticket_tier,
    Number(a.amount || 0).toFixed(2),
    a.payment_method,
    a.status,
    a.booked_at,
  ]);

  const csvContent = [headers, ...rows]
    .map((r) =>
      r.map((v) => `"${String(v ?? "").replace(/"/g, '""')}"`).join(","),
    )
    .join("\n");

  const blob = new Blob([csvContent], { type: "text/csv;charset=utf-8;" });
  const link = document.createElement("a");
  link.href = URL.createObjectURL(blob);
  link.download = `${currentModalEventData.ref_code || "event"}_buyers.csv`;
  link.click();
};

// =========================================================================
// DELETE HOSTED EVENT + REFUND WARNING MODAL
// =========================================================================
window.openHostedDeleteModal = function (
  deleteUrl,
  eventTitle = "",
  ticketsSold = 0,
  totalRevenue = 0,
) {
  const modal = document.getElementById("deleteHostedModal");
  const nameEl = document.getElementById("deleteHostedEventName");
  const confirmBtn = document.getElementById("confirmHostedDeleteBtn");
  const warningBox = document.getElementById("deleteHostedTicketWarning");
  const summaryEl = document.getElementById("deleteHostedTicketSummary");
  const ackCheckbox = document.getElementById(
    "hostedAcknowledgeRefundCheckbox",
  );

  if (nameEl) nameEl.textContent = eventTitle;

  const tickets = Number(ticketsSold) || 0;
  const refund = Number(totalRevenue) || 0;

  if (tickets > 0 && warningBox && summaryEl && confirmBtn) {
    const formattedRefund = refund.toLocaleString("en-PH", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    });

    summaryEl.innerHTML = `<strong>${tickets}</strong> ${
      tickets === 1 ? "ticket has" : "tickets have"
    } already been claimed/purchased${
      refund > 0 ? ` totaling <strong>₱${formattedRefund}</strong>` : ""
    }. Deleting this listing will cancel all attendee passes and require issuing refunds.`;

    warningBox.classList.remove("hidden");
    confirmBtn.href = `${deleteUrl}&refund=1`;
    confirmBtn.textContent = "Refund & Delete";

    if (ackCheckbox) {
      ackCheckbox.checked = false;
      confirmBtn.classList.add("opacity-50", "pointer-events-none");
      ackCheckbox.onchange = function () {
        if (this.checked) {
          confirmBtn.classList.remove("opacity-50", "pointer-events-none");
        } else {
          confirmBtn.classList.add("opacity-50", "pointer-events-none");
        }
      };
    }
  } else {
    if (warningBox) warningBox.classList.add("hidden");
    if (confirmBtn) {
      confirmBtn.href = deleteUrl;
      confirmBtn.textContent = "Yes, Delete";
      confirmBtn.classList.remove("opacity-50", "pointer-events-none");
    }
  }

  if (modal) {
    modal.classList.remove("hidden");
    modal.classList.add("flex");
  }
};

window.closeHostedDeleteModal = function () {
  const modal = document.getElementById("deleteHostedModal");
  if (modal) {
    modal.classList.add("hidden");
    modal.classList.remove("flex");
  }
};
