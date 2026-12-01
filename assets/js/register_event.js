/**
 * EventPulse — Ticket Card Selection, Free Tier Toggle & Summary
 */

function splitClasses(str) {
  return (str || "").trim().split(/\s+/).filter(Boolean);
}

function getAllCardStyleTokens() {
  const tokens = new Set(["is-selected"]);
  document.querySelectorAll(".ticket-choice-btn").forEach((btn) => {
    splitClasses(btn.dataset.selectedClasses).forEach((c) => tokens.add(c));
    splitClasses(btn.dataset.idleClasses).forEach((c) => tokens.add(c));
  });
  return Array.from(tokens);
}

function getAllSummaryTokens() {
  const tokens = new Set();
  document.querySelectorAll(".ticket-choice-btn").forEach((btn) => {
    splitClasses(btn.dataset.summaryClass).forEach((c) => tokens.add(c));
  });
  return Array.from(tokens);
}

function applyCardVisualState() {
  const allTokens = getAllCardStyleTokens();

  document
    .querySelectorAll(".ticket-choice-btn:not(:disabled)")
    .forEach((btn) => {
      const isSelected = btn.classList.contains("is-selected");
      const targetClasses = isSelected
        ? splitClasses(btn.dataset.selectedClasses)
        : splitClasses(btn.dataset.idleClasses);

      btn.classList.remove("hidden", ...allTokens);
      if (isSelected) btn.classList.add("is-selected");
      btn.classList.add(...targetClasses);
    });
}

function selectTicketTierButton(btn) {
  if (!btn || btn.disabled) return;

  document
    .querySelectorAll(".ticket-choice-btn:not(:disabled)")
    .forEach((b) => {
      b.classList.toggle("is-selected", b === btn);
    });

  applyCardVisualState();

  const hiddenInput = document.getElementById("ticket_type_id_input");
  if (hiddenInput) hiddenInput.value = btn.dataset.ticketId || "";

  checkFreeTicket();
}

function checkFreeTicket() {
  const activeBtn =
    document.querySelector(".ticket-choice-btn.is-selected:not(:disabled)") ||
    document.querySelector(".ticket-choice-btn:not(:disabled)");

  const paymentBox = document.getElementById("payment_method_box");
  const freeNotice = document.getElementById("free_tier_notice");
  const summaryTier = document.getElementById("summary_tier_name");
  const summaryTotal = document.getElementById("summary_total_amount");

  document
    .querySelectorAll(".ticket-choice-btn")
    .forEach((b) => b.classList.remove("hidden"));
  if (!activeBtn) return;

  const price = parseFloat(activeBtn.dataset.price || "0");
  const tierName = activeBtn.dataset.tierName || "Ticket";
  const isFree = price <= 0;

  if (paymentBox) {
    paymentBox.classList.toggle("hidden", isFree);
    const paymentSelect = paymentBox.querySelector("select");
    if (paymentSelect) paymentSelect.disabled = isFree;
  }

  if (freeNotice) freeNotice.classList.toggle("hidden", !isFree);
  if (summaryTier) summaryTier.textContent = tierName;

  if (summaryTotal) {
    summaryTotal.classList.remove(...getAllSummaryTokens());
    if (isFree) {
      summaryTotal.textContent = "FREE";
    } else {
      summaryTotal.textContent = `₱${price.toLocaleString("en-PH", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      })}`;
    }
    const summaryClasses = splitClasses(activeBtn.dataset.summaryClass);
    if (summaryClasses.length) summaryTotal.classList.add(...summaryClasses);
  }
}

document.addEventListener("DOMContentLoaded", () => {
  const buttons = Array.from(
    document.querySelectorAll(".ticket-choice-btn:not(:disabled)"),
  );
  buttons.forEach((btn) =>
    btn.addEventListener("click", () => selectTicketTierButton(btn)),
  );

  const initial =
    document.querySelector(".ticket-choice-btn.is-selected:not(:disabled)") ||
    buttons[0];
  if (initial) {
    selectTicketTierButton(initial);
  } else {
    applyCardVisualState();
    checkFreeTicket();
  }
});
