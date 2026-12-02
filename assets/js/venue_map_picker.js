// assets/js/venue_map_picker.js — Interactive Free-Roam Map Pin Picker (Admin & Users)

function initVenueMapPicker({
  mapId,
  latInputId,
  lngInputId,
  addressInputId,
  defaultLat = 7.0731,
  defaultLng = 125.6128,
}) {
  const mapEl = document.getElementById(mapId);
  if (!mapEl || typeof L === "undefined") return;

  const latInput = document.getElementById(latInputId);
  const lngInput = document.getElementById(lngInputId);
  const addrInput = document.getElementById(addressInputId);

  const startLat = parseFloat(latInput?.value) || defaultLat;
  const startLng = parseFloat(lngInput?.value) || defaultLng;

  const map = L.map(mapEl).setView([startLat, startLng], 15);
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution: "&copy; OpenStreetMap",
  }).addTo(map);

  const marker = L.marker([startLat, startLng], { draggable: true }).addTo(map);

  const updatePin = async (lat, lng, shouldReverseGeocode = true) => {
    const fixedLat = lat.toFixed(7);
    const fixedLng = lng.toFixed(7);
    if (latInput) latInput.value = fixedLat;
    if (lngInput) lngInput.value = fixedLng;

    if (shouldReverseGeocode && addrInput) {
      try {
        const res = await fetch(
          `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${fixedLat}&lon=${fixedLng}`,
        );
        const data = await res.json();
        if (data.display_name) addrInput.value = data.display_name;
      } catch {
        // Keep manual address if offline
      }
    }
  };

  map.on("click", (e) => {
    marker.setLatLng(e.latlng);
    updatePin(e.latlng.lat, e.latlng.lng);
  });

  marker.on("dragend", () => {
    const pos = marker.getLatLng();
    updatePin(pos.lat, pos.lng);
  });

  return { map, marker, updatePin };
}
