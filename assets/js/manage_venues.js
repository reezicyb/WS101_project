/**
 * assets/js/manage_venues.js — Venue Card Grid, Search/Filter, Free-Roam Map Picker & Modals
 */

let editMapDebounceTimer = null;
let activeStatusFilter = "all";
let currentEditingVenue = null;
let adminVenuePicker = null;
let editVenuePicker = null;

function buildMapEmbedUrl(name, address, lat, lng) {
  let query = "Davao City, Philippines";
  if (lat && lng) query = `${lat},${lng}`;
  else if (name && address) query = `${name}, ${address}`;
  else if (address) query = address;
  else if (name) query = name;
  return (
    "https://maps.google.com/maps?q=" +
    encodeURIComponent(query) +
    "&z=17&output=embed"
  );
}

function updateEditVenueMapPreview() {
  const lat = parseFloat(document.getElementById("editVenueLat")?.value);
  const lng = parseFloat(document.getElementById("editVenueLng")?.value);

  if (editVenuePicker && !Number.isNaN(lat) && !Number.isNaN(lng)) {
    editVenuePicker.marker.setLatLng([lat, lng]);
    editVenuePicker.map.setView([lat, lng], 16);
    return;
  }

  const iframe = document.getElementById("editVenueMapPreview");
  if (!iframe) return;

  const name = (document.getElementById("editVenueName")?.value || "").trim();
  const addr = (
    document.getElementById("editVenueAddress")?.value || ""
  ).trim();
  const rawLat = (document.getElementById("editVenueLat")?.value || "").trim();
  const rawLng = (document.getElementById("editVenueLng")?.value || "").trim();

  clearTimeout(editMapDebounceTimer);
  editMapDebounceTimer = setTimeout(() => {
    iframe.src = buildMapEmbedUrl(name, addr, rawLat, rawLng);
  }, 350);
}

function openEditVenueModal(venue) {
  currentEditingVenue = venue;

  const fields = {
    editVenueId: venue.venue_id || "",
    editVenueName: venue.name || "",
    editVenueAddress: venue.clean_address || "",
    editVenueStatus: String(venue.is_active ?? 1),
    editVenueCapacity: venue.capacity || 300,
    editVenueContact: venue.contact_number || "",
    editVenueLat: venue.lat || "",
    editVenueLng: venue.lng || "",
  };

  Object.entries(fields).forEach(([id, val]) => {
    const el = document.getElementById(id);
    if (el) el.value = val;
  });

  const switchDeleteBtn = document.getElementById("modalSwitchToDeleteBtn");
  if (switchDeleteBtn) {
    switchDeleteBtn.onclick = () => {
      closeModal("editVenueModal");
      openDeleteVenueModal(venue);
    };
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

  // Sync interactive Leaflet pin or fallback iframe after modal becomes visible
  const lat = parseFloat(venue.lat);
  const lng = parseFloat(venue.lng);
  if (
    document.getElementById("editVenueMap") &&
    typeof initVenueMapPicker === "function"
  ) {
    if (!editVenuePicker) {
      editVenuePicker = initVenueMapPicker({
        mapId: "editVenueMap",
        latInputId: "editVenueLat",
        lngInputId: "editVenueLng",
        addressInputId: "editVenueAddress",
        defaultLat: !Number.isNaN(lat) ? lat : 7.0731,
        defaultLng: !Number.isNaN(lng) ? lng : 125.6128,
      });
    } else if (!Number.isNaN(lat) && !Number.isNaN(lng)) {
      editVenuePicker.marker.setLatLng([lat, lng]);
      editVenuePicker.map.setView([lat, lng], 16);
    }
    setTimeout(() => editVenuePicker?.map.invalidateSize(), 60);
  } else {
    const iframe = document.getElementById("editVenueMapPreview");
    if (iframe) {
      iframe.src = buildMapEmbedUrl(
        venue.name || "",
        venue.clean_address || "",
        venue.lat || "",
        venue.lng || "",
      );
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
  if (typeof initVenueMapPicker === "function") {
    adminVenuePicker = initVenueMapPicker({
      mapId: "adminVenueMap",
      latInputId: "adminVenueLat",
      lngInputId: "adminVenueLng",
      addressInputId: "adminVenueAddress",
    });
  }

  ["adminVenueLat", "adminVenueLng"].forEach((id) => {
    document.getElementById(id)?.addEventListener("input", () => {
      const lat = parseFloat(document.getElementById("adminVenueLat")?.value);
      const lng = parseFloat(document.getElementById("adminVenueLng")?.value);
      if (adminVenuePicker && !Number.isNaN(lat) && !Number.isNaN(lng)) {
        adminVenuePicker.marker.setLatLng([lat, lng]);
        adminVenuePicker.map.setView([lat, lng], 16);
      }
    });
  });

  ["editVenueLat", "editVenueLng"].forEach((id) => {
    document
      .getElementById(id)
      ?.addEventListener("input", updateEditVenueMapPreview);
  });

  document
    .getElementById("venueSearchInput")
    ?.addEventListener("input", applyVenueCardFilters);
});
