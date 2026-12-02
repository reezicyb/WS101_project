/**
 * EventPulse — Event Discovery Search, Tier Filter, Sort & Card Modal Controller
 */

document.addEventListener("DOMContentLoaded", () => {
  const grid = document.getElementById("eventCardsGrid");
  const searchInput = document.getElementById("eventSearchInput");
  const sortSelect = document.getElementById("eventSortSelect");
  const filterPills = document.querySelectorAll(".ep-tier-tab");
  const cards = Array.from(document.querySelectorAll(".event-card-item"));
  const emptyState = document.getElementById("noFilterMatches");
  const countBadge = document.getElementById("visibleEventCount");
  const resetBtn = document.getElementById("resetFiltersBtn");

  let activeFilter = "all";

  function applySort() {
    if (!grid || !sortSelect) return;
    const mode = sortSelect.value;

    const sorted = [...cards].sort((a, b) => {
      if (mode === "price-asc") {
        return (
          parseFloat(a.dataset.price || 0) - parseFloat(b.dataset.price || 0)
        );
      }
      if (mode === "seats-desc") {
        return (
          parseInt(b.dataset.seats || 0, 10) -
          parseInt(a.dataset.seats || 0, 10)
        );
      }
      return (
        parseInt(a.dataset.date || 0, 10) - parseInt(b.dataset.date || 0, 10)
      );
    });

    sorted.forEach((card) => grid.appendChild(card));
  }

  function applyFilters() {
    const query = (searchInput ? searchInput.value : "").trim().toLowerCase();
    let visible = 0;

    cards.forEach((card) => {
      const text = card.dataset.search || "";
      const tiers = (card.dataset.tiers || "").split(",").map((t) => t.trim());
      const matchesSearch = !query || text.includes(query);
      const matchesTier =
        activeFilter === "all" || tiers.includes(activeFilter);

      if (matchesSearch && matchesTier) {
        card.classList.remove("hidden");
        visible++;
      } else {
        card.classList.add("hidden");
      }
    });

    if (countBadge) countBadge.textContent = visible;
    if (emptyState) {
      emptyState.classList.toggle("hidden", visible > 0 || cards.length === 0);
    }
  }

  if (searchInput) {
    searchInput.addEventListener("input", applyFilters);
  }

  if (sortSelect) {
    sortSelect.addEventListener("change", () => {
      applySort();
      applyFilters();
    });
  }

  const activeClasses = [
    "bg-gradient-to-b",
    "from-sky-500",
    "to-blue-600",
    "border-t",
    "border-white/25",
    "text-white",
    "font-bold",
    "shadow-[0_2px_0_#1e40af,0_6px_14px_rgba(37,99,235,0.28)]",
  ];
  const inactiveClasses = [
    "text-slate-400",
    "font-semibold",
    "hover:text-white",
    "hover:bg-slate-800/60",
  ];

  filterPills.forEach((pill) => {
    const activate = (e) => {
      e.preventDefault();
      e.stopPropagation();
      activeFilter = pill.dataset.epTier;

      filterPills.forEach((p) => {
        p.style.setProperty("display", "inline-flex", "important");
        p.classList.remove("hidden", ...activeClasses);
        p.classList.add(...inactiveClasses);
      });

      pill.style.setProperty("display", "inline-flex", "important");
      pill.classList.remove("hidden", ...inactiveClasses);
      pill.classList.add(...activeClasses);
      applyFilters();
    };

    pill.addEventListener("click", activate);
    pill.addEventListener("keydown", (e) => {
      if (e.key === "Enter" || e.key === " ") activate(e);
    });
  });

  if (resetBtn) {
    resetBtn.addEventListener("click", () => {
      if (searchInput) searchInput.value = "";
      if (sortSelect) sortSelect.value = "date-asc";
      activeFilter = "all";
      applySort();
      if (filterPills[0]) filterPills[0].click();
    });
  }

  // Delegated Event Card Clicks & Image Fallback
  if (grid) {
    grid.addEventListener("click", (e) => {
      const reserveAction = e.target.closest(".card-reserve-action");
      if (reserveAction) {
        e.stopPropagation();
        if (
          reserveAction.classList.contains("card-login-trigger") &&
          typeof triggerLoginModal === "function"
        ) {
          triggerLoginModal();
        }
        return;
      }

      const card = e.target.closest(".event-card-item");
      if (!card || !card.dataset.modal) return;

      try {
        const modalData = JSON.parse(card.dataset.modal);
        const isOrganizer =
          Boolean(modalData.is_organizer) || card.dataset.isOrganizer === "1";

        const modalImg = document.getElementById("modalBannerImg");
        if (modalImg && modalData.banner_url) {
          modalImg.src = modalData.banner_url;
          modalImg.style.display = "block";
        }

        if (typeof openEventDetailsModal === "function") {
          openEventDetailsModal(modalData);
        }

        // Enforce organizer restriction inside Event Details Modal
        const modalReserveBtn = document.getElementById("modalReserveBtn");
        if (modalReserveBtn && isOrganizer) {
          modalReserveBtn.textContent = "Manage Your Event";
          modalReserveBtn.disabled = false;
          modalReserveBtn.onclick = () => {
            window.location.href = "my_hosted_events.php";
          };
        }
      } catch (err) {
        console.error("Failed to parse event modal payload:", err);
      }
    });
  }

  document.querySelectorAll(".event-card-banner-img").forEach((img) => {
    img.addEventListener("error", () => {
      img.style.display = "none";
    });
  });
});
