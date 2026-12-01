/**
 * EventPulse — Edit Event Venue Availability Controller
 */
function syncEditVenueAvailability() {
  const dateInput = document.getElementById("editEventDateTime");
  const venueSelect = document.getElementById("editVenueSelect");
  if (!dateInput || !venueSelect) return;

  const selectedDate = (dateInput.value || "").split("T")[0];
  let bookedMap = {};
  try {
    bookedMap = JSON.parse(venueSelect.dataset.booked || "{}");
  } catch (e) {
    bookedMap = {};
  }

  Array.from(venueSelect.options).forEach((opt) => {
    const baseLabel = opt.dataset.baseLabel || opt.textContent;
    const bookings = bookedMap[opt.value] || [];
    const match = selectedDate
      ? bookings.find((b) => b.date === selectedDate)
      : null;

    if (match) {
      opt.disabled = true;
      opt.textContent = `${baseLabel} — [BOOKED: ${match.title}]`;
    } else {
      opt.disabled = false;
      opt.textContent = baseLabel;
    }
  });
}

document.addEventListener("DOMContentLoaded", () => {
  const dateInput = document.getElementById("editEventDateTime");
  if (dateInput) {
    dateInput.addEventListener("change", syncEditVenueAvailability);
    syncEditVenueAvailability();
  }
});
