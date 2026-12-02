/**
 * assets/js/manage_users.js — User Accounts Directory Controller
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
    const isBanned = row.dataset.banned === "1";

    const matchesSearch = !query || haystack.includes(query);
    const matchesRole =
      activeUserRoleFilter === "all" ||
      (activeUserRoleFilter === "banned" && isBanned) ||
      (activeUserRoleFilter !== "banned" && role === activeUserRoleFilter);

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
      role === "banned"
        ? "user-filter-btn px-3 py-1 rounded-lg bg-rose-500/20 text-rose-300 border border-rose-500/30 transition"
        : "user-filter-btn px-3 py-1 rounded-lg bg-sky-500/20 text-sky-300 border border-sky-500/30 transition";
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

function openBanUserModal(
  userId,
  fullName,
  email,
  existingReason = "",
  isEditingReason = false,
) {
  const modal = document.getElementById("banUserModal");
  const idInput = document.getElementById("banModalUserId");
  const nameEl = document.getElementById("banModalUserName");
  const titleEl = document.getElementById("banModalTitle");
  const subtitleEl = document.getElementById("banModalSubtitle");
  const submitBtn = document.getElementById("banModalSubmitBtn");
  const reasonInput = document.getElementById("banModalReasonInput");

  if (idInput) idInput.value = userId;
  if (nameEl) nameEl.textContent = `${fullName} (${email})`;
  if (reasonInput) reasonInput.value = existingReason || "";

  if (titleEl) {
    titleEl.textContent = isEditingReason
      ? "Suspension Reason"
      : "Suspend & Ban Account?";
  }
  if (subtitleEl) {
    subtitleEl.textContent = isEditingReason
      ? "Review or update the suspension reason shown to this user when they attempt to sign in."
      : "This user will be immediately blocked from logging in or booking tickets until unbanned.";
  }
  if (submitBtn) {
    submitBtn.textContent = isEditingReason ? "Save Reason" : "Confirm Ban";
  }

  if (modal) {
    modal.classList.remove("hidden");
    modal.classList.add("flex");
  }
}

function closeBanUserModal() {
  const modal = document.getElementById("banUserModal");
  if (modal) {
    modal.classList.add("hidden");
    modal.classList.remove("flex");
  }
}

document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.getElementById("userSearchInput");
  if (searchInput) {
    searchInput.addEventListener("input", applyUserDirectoryFilters);
  }
});
