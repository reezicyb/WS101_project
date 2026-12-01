/**
 * EventPulse — Event Creation & Live Venue Map / Seat Allocation Controller
 */

let isNewVenueMode = false;
let mapDebounceTimer = null;

function toggleTicketBox(tier) {
  const checkbox = document.getElementById(`${tier}_enabled`);
  const detailsBox = document.getElementById(`${tier}_details`);
  if (!checkbox || !detailsBox) return;

  if (checkbox.checked) {
    detailsBox.classList.remove("hidden");
    detailsBox.classList.add("grid");
  } else {
    detailsBox.classList.add("hidden");
    detailsBox.classList.remove("grid");
  }

  detailsBox.querySelectorAll("input").forEach((input) => {
    if (!input.hasAttribute("data-locked")) {
      input.disabled = !checkbox.checked;
      input.readOnly = false;
    }
  });
}

function syncCapacityWithVenue() {
  const capInput = document.getElementById("inputCapacity");
  if (!capInput) return;

  if (!isNewVenueMode) {
    const select = document.getElementById("existingVenueSelect");
    const opt =
      select && select.selectedOptions.length > 0
        ? select.selectedOptions[0]
        : null;
    const venueCap = parseInt(opt?.dataset?.capacity || "0", 10);

    if (venueCap > 0) {
      capInput.max = String(venueCap);
      capInput.value = String(venueCap);
    } else {
      capInput.removeAttribute("max");
    }
  } else {
    const newCapInput = document.querySelector(
      'input[name="new_venue_capacity"]',
    );
    const newCap = parseInt(newCapInput?.value || "0", 10);
    if (newCap > 0) {
      capInput.max = String(newCap);
      capInput.value = String(newCap);
    } else {
      capInput.removeAttribute("max");
    }
  }

  updateSeatAllocation();
}

function handleVenueModeChange(isNew) {
  isNewVenueMode = isNew;
  if (typeof toggleVenueFields === "function") {
    toggleVenueFields(isNew);
  } else {
    const existingBox = document.getElementById("existing_venue_box");
    const newBox = document.getElementById("new_venue_box");
    if (existingBox && newBox) {
      existingBox.classList.toggle("hidden", isNew);
      newBox.classList.toggle("hidden", !isNew);
    }
  }
  syncCapacityWithVenue();
  updateVenuePreview();
}

function updateVenuePreview() {
  const mapIframe = document.getElementById("createVenueMapPreview");
  const mapLabel = document.getElementById("venueMapLabel");

  let vName = "";
  let mapQuery = "";

  if (!isNewVenueMode) {
    const select = document.getElementById("existingVenueSelect");
    if (select && select.selectedOptions.length > 0) {
      const opt = select.selectedOptions[0];
      vName = (opt.dataset.name || "Selected Venue").trim();
      const addr = (opt.dataset.address || "").trim();
      const coords = (opt.dataset.coords || "").trim();

      if (coords) {
        mapQuery = coords;
      } else if (vName && addr) {
        mapQuery = `${vName}, ${addr}`;
      } else {
        mapQuery = addr || vName;
      }
    }
  } else {
    const nameInput = document.getElementById("newVenueName");
    const addrInput = document.getElementById("newVenueAddress");
    const latInput = document.getElementById("newVenueLat");
    const lngInput = document.getElementById("newVenueLng");

    vName =
      nameInput && nameInput.value.trim()
        ? nameInput.value.trim()
        : "Custom Venue";
    const addr = addrInput ? addrInput.value.trim() : "";
    const lat = latInput ? latInput.value.trim() : "";
    const lng = lngInput ? lngInput.value.trim() : "";

    if (lat && lng) {
      mapQuery = `${lat},${lng}`;
    } else if (nameInput && nameInput.value.trim() && addr) {
      mapQuery = `${vName}, ${addr}`;
    } else if (addr) {
      mapQuery = addr;
    } else {
      mapQuery = vName;
    }
  }

  if (mapLabel) mapLabel.textContent = vName;

  if (mapIframe && mapQuery) {
    clearTimeout(mapDebounceTimer);
    mapDebounceTimer = setTimeout(() => {
      mapIframe.src =
        "https://maps.google.com/maps?q=" +
        encodeURIComponent(mapQuery) +
        "&z=17&output=embed";
    }, 400);
  }
}

function syncVenueAvailabilityByDate() {
  const dateInput = document.querySelector('input[name="date_time"]');
  const venueSelect = document.getElementById("existingVenueSelect");
  if (!dateInput || !venueSelect) return;

  const selectedDate = (dateInput.value || "").split("T")[0];
  let bookedMap = {};
  try {
    bookedMap = JSON.parse(venueSelect.dataset.booked || "{}");
  } catch (e) {
    bookedMap = {};
  }

  Array.from(venueSelect.options).forEach((opt) => {
    if (!opt.value) return;
    const baseName = opt.dataset.name || opt.textContent;
    const cap = opt.dataset.capacity || "";
    const bookings = bookedMap[opt.value] || [];
    const match = selectedDate
      ? bookings.find((b) => b.date === selectedDate)
      : null;

    if (match) {
      opt.disabled = true;
      opt.textContent = `${baseName} — [BOOKED: ${match.title}]`;
      if (venueSelect.value === opt.value) {
        venueSelect.value = "";
      }
    } else {
      opt.disabled = false;
      opt.textContent = cap
        ? `${baseName} (Max: ${Number(cap).toLocaleString()})`
        : baseName;
    }
  });

  syncCapacityWithVenue();
  updateVenuePreview();
}

function updateSeatAllocation() {
  const capInput = document.getElementById("inputCapacity");
  let maxCap = Math.max(1, parseInt(capInput?.value || "1000", 10));

  if (!isNewVenueMode) {
    const select = document.getElementById("existingVenueSelect");
    const opt =
      select && select.selectedOptions.length > 0
        ? select.selectedOptions[0]
        : null;
    const venueCap = parseInt(opt?.dataset?.capacity || "0", 10);
    if (venueCap > 0 && maxCap > venueCap) {
      maxCap = venueCap;
      if (capInput) capInput.value = String(venueCap);
    }
  }

  let totalAllocated = 0;

  if (document.getElementById("free_enabled")?.checked) {
    totalAllocated += Math.max(
      0,
      parseInt(document.getElementById("free_quantity")?.value || "0", 10),
    );
  }
  if (document.getElementById("standard_enabled")?.checked) {
    totalAllocated += Math.max(
      0,
      parseInt(document.getElementById("standard_quantity")?.value || "0", 10),
    );
  }
  if (document.getElementById("vip_enabled")?.checked) {
    totalAllocated += Math.max(
      0,
      parseInt(document.getElementById("vip_quantity")?.value || "0", 10),
    );
  }

  const allocBadge = document.getElementById("allocationBadge");
  const allocText = document.getElementById("allocatedSeatsText");
  const capText = document.getElementById("maxCapText");
  const publishBtn = document.getElementById("publishEventBtn");

  if (allocText) allocText.textContent = totalAllocated.toLocaleString();
  if (capText) capText.textContent = maxCap.toLocaleString();

  if (allocBadge) {
    if (totalAllocated === 0) {
      allocBadge.className =
        "inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-amber-500/15 border border-amber-500/40 text-amber-300 text-[11px] font-bold";
    } else if (totalAllocated > maxCap) {
      allocBadge.className =
        "inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-rose-500/15 border border-rose-500/40 text-rose-300 text-[11px] font-bold";
    } else {
      allocBadge.className =
        "inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-[11px] font-bold";
    }
  }

  if (publishBtn) {
    const isInvalid = totalAllocated === 0 || totalAllocated > maxCap;
    publishBtn.disabled = isInvalid;
    publishBtn.classList.toggle("opacity-50", isInvalid);
    publishBtn.classList.toggle("cursor-not-allowed", isInvalid);
  }
}

document.addEventListener("DOMContentLoaded", () => {
  ["free", "standard", "vip"].forEach((tier) => toggleTicketBox(tier));

  const capInput = document.getElementById("inputCapacity");
  if (capInput) capInput.addEventListener("input", updateSeatAllocation);

  const newCapInput = document.querySelector(
    'input[name="new_venue_capacity"]',
  );
  if (newCapInput) newCapInput.addEventListener("input", syncCapacityWithVenue);

  document.querySelectorAll(".tier-qty-input").forEach((el) => {
    el.addEventListener("input", updateSeatAllocation);
  });

  const venueSelect = document.getElementById("existingVenueSelect");
  if (venueSelect) {
    venueSelect.addEventListener("change", () => {
      syncCapacityWithVenue();
      updateVenuePreview();
    });
  }

  const dateInput = document.querySelector('input[name="date_time"]');
  if (dateInput) {
    dateInput.addEventListener("change", syncVenueAvailabilityByDate);
    syncVenueAvailabilityByDate();
  }

  ["newVenueName", "newVenueAddress", "newVenueLat", "newVenueLng"].forEach(
    (id) => {
      const el = document.getElementById(id);
      if (el) el.addEventListener("input", updateVenuePreview);
    },
  );

  syncCapacityWithVenue();
  updateSeatAllocation();
});
