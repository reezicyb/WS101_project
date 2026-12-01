/**
 * EventPulse — Admin Control Center Controller
 */

let activeDashboardStatus = "all";

function confirmDeletion(deleteUrl, eventTitle = "") {
  const modal = document.getElementById("deleteModal");
  const confirmBtn = document.getElementById("confirmDeleteBtn");
  const titleEl = document.getElementById("deleteEventTitle");

  if (confirmBtn) confirmBtn.href = deleteUrl;
  if (titleEl)
    titleEl.textContent = eventTitle ? `"${eventTitle}"` : "this event record";

  if (modal) {
    modal.classList.remove("hidden");
    modal.classList.add("flex");
  }
}

function closeDeleteModal() {
  const modal = document.getElementById("deleteModal");
  if (modal) {
    modal.classList.add("hidden");
    modal.classList.remove("flex");
  }
}

function applyDashboardEventFilters() {
  const query = (document.getElementById("dashboardEventSearch")?.value || "")
    .trim()
    .toLowerCase();

  document.querySelectorAll(".dashboard-event-row").forEach((row) => {
    const haystack = row.dataset.search || "";
    const status = row.dataset.status || "upcoming";

    const matchesSearch = !query || haystack.includes(query);
    const matchesStatus =
      activeDashboardStatus === "all" || status === activeDashboardStatus;

    row.classList.toggle("hidden", !(matchesSearch && matchesStatus));
  });
}

function filterDashboardEvents(status, btn) {
  activeDashboardStatus = status;

  document.querySelectorAll(".dash-filter-btn").forEach((b) => {
    b.className =
      "dash-filter-btn px-3 py-1 rounded-lg text-slate-400 hover:text-white transition";
  });

  if (btn) {
    btn.className =
      "dash-filter-btn px-3 py-1 rounded-lg bg-sky-500/20 text-sky-300 border border-sky-500/30 transition";
  }

  applyDashboardEventFilters();
}

document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.getElementById("dashboardEventSearch");
  if (searchInput) {
    searchInput.addEventListener("input", applyDashboardEventFilters);
  }

  const deleteModal = document.getElementById("deleteModal");
  if (deleteModal) {
    deleteModal.addEventListener("click", (e) => {
      if (e.target === deleteModal) closeDeleteModal();
    });
  }
});
