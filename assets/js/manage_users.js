/**
 * EventPulse — User Accounts Directory Controller
 */

let activeUserRoleFilter = "all";

function applyUserDirectoryFilters() {
  const query = (document.getElementById("userSearchInput")?.value || "")
    .trim()
    .toLowerCase();

  let visible = 0;
  document.querySelectorAll(".user-directory-row").forEach((row) => {
    const haystack = row.dataset.search || "";
    const role = row.dataset.role || "user";

    const matchesSearch = !query || haystack.includes(query);
    const matchesRole =
      activeUserRoleFilter === "all" || role === activeUserRoleFilter;

    const show = matchesSearch && matchesRole;
    row.classList.toggle("hidden", !show);
    if (show) visible++;
  });

  const counter = document.getElementById("visibleUserCount");
  if (counter) {
    counter.textContent = `${visible} Account${visible === 1 ? "" : "s"}`;
  }
}

function filterUserRows(role, btn) {
  activeUserRoleFilter = role;

  document.querySelectorAll(".user-filter-btn").forEach((b) => {
    b.className =
      "user-filter-btn px-3 py-1 rounded-lg text-slate-400 hover:text-white transition";
  });

  if (btn) {
    btn.className =
      "user-filter-btn px-3 py-1 rounded-lg bg-sky-500/20 text-sky-300 border border-sky-500/30 transition";
  }

  applyUserDirectoryFilters();
}

function copyUserEmail(email, btn) {
  if (!navigator.clipboard) return;
  navigator.clipboard.writeText(email).then(() => {
    const originalHTML = btn.innerHTML;
    btn.innerHTML =
      '<span class="text-[10px] font-bold text-emerald-400 px-1">Copied</span>';
    setTimeout(() => {
      btn.innerHTML = originalHTML;
    }, 1200);
  });
}

document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.getElementById("userSearchInput");
  if (searchInput) {
    searchInput.addEventListener("input", applyUserDirectoryFilters);
  }
});
