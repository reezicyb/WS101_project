/**
 * assets/js/delete_event_modal.js — Shared Event Deletion & Refund Warning Helper
 */

window.configureEventDeleteModal = function ({
  modalId,
  titleId,
  confirmBtnId,
  confirmLabelId = null,
  warningBoxId,
  summaryId,
  checkboxId,
  deleteUrl,
  eventTitle = "",
  ticketsSold = 0,
  totalRevenue = 0,
  defaultConfirmText = "Delete Event",
  refundConfirmText = "Refund & Delete",
  quoteTitle = false,
}) {
  const modal = document.getElementById(modalId);
  const titleEl = document.getElementById(titleId);
  const confirmBtn = document.getElementById(confirmBtnId);
  const confirmLabel = confirmLabelId
    ? document.getElementById(confirmLabelId)
    : null;
  const warningBox = document.getElementById(warningBoxId);
  const summaryEl = document.getElementById(summaryId);
  const ackCheckbox = document.getElementById(checkboxId);

  if (titleEl) {
    titleEl.textContent = eventTitle
      ? quoteTitle
        ? `"${eventTitle}"`
        : eventTitle
      : "this event record";
  }

  const tickets = Number(ticketsSold) || 0;
  const refund = Number(totalRevenue) || 0;
  const setBtnText = (txt) => {
    if (confirmLabel) confirmLabel.textContent = txt;
    else if (confirmBtn) confirmBtn.textContent = txt;
  };

  if (tickets > 0 && warningBox && summaryEl && confirmBtn) {
    const formattedRefund = refund.toLocaleString("en-PH", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    });

    summaryEl.innerHTML = `<strong>${tickets}</strong> ${
      tickets === 1 ? "ticket has" : "tickets have"
    } already been claimed/purchased${
      refund > 0 ? ` totaling <strong>₱${formattedRefund}</strong>` : ""
    }. Deleting this event will cancel attendee passes and require issuing refunds.`;

    warningBox.classList.remove("hidden");
    confirmBtn.href = `${deleteUrl}&refund=1`;
    setBtnText(refundConfirmText);

    if (ackCheckbox) {
      ackCheckbox.checked = false;
      confirmBtn.classList.add("opacity-50", "pointer-events-none");
      ackCheckbox.onchange = function () {
        confirmBtn.classList.toggle("opacity-50", !this.checked);
        confirmBtn.classList.toggle("pointer-events-none", !this.checked);
      };
    }
  } else {
    if (warningBox) warningBox.classList.add("hidden");
    if (confirmBtn) {
      confirmBtn.href = deleteUrl;
      confirmBtn.classList.remove("opacity-50", "pointer-events-none");
    }
    setBtnText(defaultConfirmText);
  }

  if (modal) {
    modal.classList.remove("hidden");
    modal.classList.add("flex");
  }
};

window.closeEventDeleteModalById = function (modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.classList.add("hidden");
    modal.classList.remove("flex");
  }
};
