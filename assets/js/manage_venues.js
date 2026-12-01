/**
 * EventPulse — Venue Management Card Grid, Search/Filter, Edit & Delete Modals
 */

let adminMapDebounceTimer = null;
let editMapDebounceTimer = null;
let activeStatusFilter = "all";
let currentEditingVenue = null;

function buildMapEmbedUrl(name, address, lat, lng) {
  let query = "Davao City, Philippines";
  if (lat && lng) {
    query = `${lat},${lng}`;
  } else if (name && address) {
    query = `${name}, ${address}`;
  } else if (address) {
    query = address;
  } else if (name) {
    query = name;
  }
  return (
    "https://maps.google.com/maps?q=" +
    encodeURIComponent(query) +
    "&z=17&output=embed"
  );
}

function updateAdminVenueMapPreview() {
  const iframe = document.getElementById("adminVenueMapPreview");
  const label = document.getElementById("adminVenueMapLabel");
  if (!iframe) return;

  const name = (document.getElementById("adminVenueName")?.value || "").trim();
  const addr = (
    document.getElementById("adminVenueAddress")?.value || ""
  ).trim();
  const lat = (document.getElementById("adminVenueLat")?.value || "").trim();
  const lng = (document.getElementById("adminVenueLng")?.value || "").trim();

  if (label) {
    label.textContent = name || addr || "Davao City, Philippines";
  }

  clearTimeout(adminMapDebounceTimer);
  adminMapDebounceTimer = setTimeout(() => {
    iframe.src = buildMapEmbedUrl(name, addr, lat, lng);
  }, 400);
}

function updateEditVenueMapPreview() {
  const iframe = document.getElementById("editVenueMapPreview");
  if (!iframe) return;

  const name = (document.getElementById("editVenueName")?.value || "").trim();
  const addr = (
    document.getElementById("editVenueAddress")?.value || ""
  ).trim();
  const lat = (document.getElementById("editVenueLat")?.value || "").trim();
  const lng = (document.getElementById("editVenueLng")?.value || "").trim();

  clearTimeout(editMapDebounceTimer);
  editMapDebounceTimer = setTimeout(() => {
    iframe.src = buildMapEmbedUrl(name, addr, lat, lng);
  }, 350);
}

function openEditVenueModal(venue) {
  currentEditingVenue = venue;

  const idInput = document.getElementById("editVenueId");
  const nameInput = document.getElementById("editVenueName");
  const addrInput = document.getElementById("editVenueAddress");
  const statusSelect = document.getElementById("editVenueStatus");
  const capInput = document.getElementById("editVenueCapacity");
  const contactInput = document.getElementById("editVenueContact");
  const latInput = document.getElementById("editVenueLat");
  const lngInput = document.getElementById("editVenueLng");
  const iframe = document.getElementById("editVenueMapPreview");
  const switchDeleteBtn = document.getElementById("modalSwitchToDeleteBtn");

  if (idInput) idInput.value = venue.venue_id || "";
  if (nameInput) nameInput.value = venue.name || "";
  if (addrInput) addrInput.value = venue.clean_address || "";
  if (statusSelect) statusSelect.value = String(venue.is_active ?? 1);
  if (capInput) capInput.value = venue.capacity || 300;
  if (contactInput) contactInput.value = venue.contact_number || "";
  if (latInput) latInput.value = venue.lat || "";
  if (lngInput) lngInput.value = venue.lng || "";

  if (switchDeleteBtn) {
    switchDeleteBtn.onclick = () => {
      closeModal("editVenueModal");
      openDeleteVenueModal(venue);
    };
  }

  if (iframe) {
    iframe.src = buildMapEmbedUrl(
      venue.name || "",
      venue.clean_address || "",
      venue.lat || "",
      venue.lng || "",
    );
  }

  if (typeof openModal === "function") {
    openModal("editVenueModal");
  } else {
    const modal = document.getElementById("editVenueModal");
    if (modal) {
      modal.classList.remove("hidden");
      modal.classList.add("flex");
    }
  }
}

function openDeleteVenueModal(venue) {
  const idInput = document.getElementById("deleteVenueId");
  const titleEl = document.getElementById("deleteVenueTitle");
  const warnBox = document.getElementById("deleteVenueWarningBox");
  const confirmBtn = document.getElementById("confirmDeleteVenueBtn");

  if (idInput) idInput.value = venue.venue_id || "";
  if (titleEl) titleEl.textContent = venue.name || "this venue";

  const linkedEvents = parseInt(venue.event_count || "0", 10);
  if (warnBox && confirmBtn) {
    if (linkedEvents > 0) {
      warnBox.textContent = `This venue is currently linked to ${linkedEvents} event(s) and cannot be deleted. Set its status to Under Maintenance / Inactive instead.`;
      warnBox.classList.remove("hidden");
      confirmBtn.disabled = true;
      confirmBtn.classList.add("opacity-40", "cursor-not-allowed");
    } else {
      warnBox.classList.add("hidden");
      confirmBtn.disabled = false;
      confirmBtn.classList.remove("opacity-40", "cursor-not-allowed");
    }
  }

  if (typeof openModal === "function") {
    openModal("deleteVenueModal");
  } else {
    const modal = document.getElementById("deleteVenueModal");
    if (modal) {
      modal.classList.remove("hidden");
      modal.classList.add("flex");
    }
  }
}

function applyVenueCardFilters() {
  const searchVal = (document.getElementById("venueSearchInput")?.value || "")
    .trim()
    .toLowerCase();

  document.querySelectorAll(".venue-card").forEach((card) => {
    const haystack = card.dataset.search || "";
    const status = card.dataset.status || "active";

    const matchesSearch = !searchVal || haystack.includes(searchVal);
    const matchesStatus =
      activeStatusFilter === "all" || status === activeStatusFilter;

    card.classList.toggle("hidden", !(matchesSearch && matchesStatus));
  });
}

function filterVenueCards(status, btn) {
  activeStatusFilter = status;

  document.querySelectorAll(".venue-filter-btn").forEach((b) => {
    b.className =
      "venue-filter-btn px-3 py-1 rounded-lg text-slate-400 hover:text-white transition";
  });

  if (btn) {
    btn.className =
      "venue-filter-btn px-3 py-1 rounded-lg bg-sky-500/20 text-sky-300 border border-sky-500/30 transition";
  }

  applyVenueCardFilters();
}

document.addEventListener("DOMContentLoaded", () => {
  [
    "adminVenueName",
    "adminVenueAddress",
    "adminVenueLat",
    "adminVenueLng",
  ].forEach((id) => {
    const el = document.getElementById(id);
    if (el) el.addEventListener("input", updateAdminVenueMapPreview);
  });

  ["editVenueLat", "editVenueLng"].forEach((id) => {
    const el = document.getElementById(id);
    if (el) el.addEventListener("input", updateEditVenueMapPreview);
  });

  const searchInput = document.getElementById("venueSearchInput");
  if (searchInput) {
    searchInput.addEventListener("input", applyVenueCardFilters);
  }
});
