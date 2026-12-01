/**
 * EventPulse — Forgot Password Submit Controller
 */

document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("forgotPasswordForm");
  const submitBtn = document.getElementById("sendRecoveryBtn");

  if (form && submitBtn) {
    form.addEventListener("submit", () => {
      submitBtn.disabled = true;
      submitBtn.textContent = "Sending Recovery Link...";
    });
  }
});
