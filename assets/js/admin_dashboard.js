/**
 * assets/js/admin_dashboard.js — Admin Control Center Controller
 */

let activeDashboardStatus = "all";

window.openDashboardDeleteModal = function (
  deleteUrl,
  eventTitle = "",
  ticketCount = 0,
  refundableAmount = 0,
) {
  window.configureEventDeleteModal({
    modalId: "deleteModal",
    titleId: "deleteEventTitle",
    confirmBtnId: "confirmDeleteBtn",
    confirmLabelId: "confirmDeleteBtnLabel",
    warningBoxId: "deleteEventTicketWarning",
    summaryId: "deleteEventTicketSummary",
    checkboxId: "acknowledgeRefundCheckbox",
    deleteUrl,
    eventTitle,
    ticketsSold: ticketCount,
    totalRevenue: refundableAmount,
    defaultConfirmText: "Delete Event",
    refundConfirmText: "Refund & Delete Event",
    quoteTitle: true,
  });
};

window.closeDeleteModal = function () {
  window.closeEventDeleteModalById("deleteModal");
};

function applyDashboardEventFilters() {
  const query = (document.getElementById("dashboardEventSearch")?.value || "")
    .trim()
    .toLowerCase();

  let visibleCount = 0;

  document.querySelectorAll(".dashboard-event-row").forEach((row) => {
    const haystack = (
      row.dataset.search ||
      row.textContent ||
      ""
    ).toLowerCase();
    const status = row.dataset.status || "upcoming";

    const matchesSearch = !query || haystack.includes(query);
    const matchesStatus =
      activeDashboardStatus === "all" || status === activeDashboardStatus;

    const show = matchesSearch && matchesStatus;
    row.style.display = show ? "" : "none";
    if (show) visibleCount++;
  });

  const countBadge = document.getElementById("dashboardRecordCount");
  if (countBadge) {
    countBadge.textContent = `${visibleCount} ${visibleCount === 1 ? "Record" : "Records"}`;
  }

  const emptyRow = document.getElementById("dashboardNoResultsRow");
  if (emptyRow) {
    emptyRow.style.display = visibleCount === 0 ? "" : "none";
  }
}

document.addEventListener("input", (e) => {
  if (e.target && e.target.id === "dashboardEventSearch") {
    applyDashboardEventFilters();
  }
});

document.addEventListener("click", (e) => {
  const btn = e.target.closest(".dash-filter-btn");
  if (!btn) return;

  activeDashboardStatus = btn.dataset.filter || "all";

  document.querySelectorAll(".dash-filter-btn").forEach((b) => {
    b.className =
      "dash-filter-btn px-3 py-1 rounded-lg text-slate-400 hover:text-white transition";
  });
  btn.className =
    "dash-filter-btn px-3 py-1 rounded-lg bg-sky-500/20 text-sky-300 border border-sky-500/30 transition";

  applyDashboardEventFilters();
});
