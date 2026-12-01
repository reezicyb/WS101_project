/**
 * EventPulse — Reset Password Validation & Visibility Controller
 */

document.addEventListener("DOMContentLoaded", () => {
  const newPassInput = document.getElementById("newPasswordInput");
  const confirmPassInput = document.getElementById("confirmPasswordInput");
  const reqLength = document.getElementById("reqLength");
  const reqLetter = document.getElementById("reqLetter");
  const reqNumber = document.getElementById("reqNumber");
  const matchBadge = document.getElementById("passwordMatchBadge");

  const validClasses = [
    "bg-emerald-500/10",
    "border-emerald-500/30",
    "text-emerald-400",
  ];
  const neutralClasses = ["bg-slate-950", "border-slate-800", "text-slate-500"];

  function setRuleState(el, passed) {
    if (!el) return;
    el.classList.remove(...(passed ? neutralClasses : validClasses));
    el.classList.add(...(passed ? validClasses : neutralClasses));
  }

  function evaluatePassword() {
    if (!newPassInput) return;
    const val = newPassInput.value;

    setRuleState(reqLength, val.length >= 8);
    setRuleState(reqLetter, /[A-Za-z]/.test(val));
    setRuleState(reqNumber, /[0-9]/.test(val));

    evaluateMatch();
  }

  function evaluateMatch() {
    if (!newPassInput || !confirmPassInput || !matchBadge) return;
    const p1 = newPassInput.value;
    const p2 = confirmPassInput.value;

    if (!p2) {
      matchBadge.classList.add("hidden");
      return;
    }

    matchBadge.classList.remove("hidden");
    if (p1 === p2) {
      matchBadge.textContent = "Passwords match";
      matchBadge.className = "text-[10px] font-bold text-emerald-400";
    } else {
      matchBadge.textContent = "Does not match";
      matchBadge.className = "text-[10px] font-bold text-rose-400";
    }
  }

  if (newPassInput) {
    newPassInput.addEventListener("input", evaluatePassword);
  }
  if (confirmPassInput) {
    confirmPassInput.addEventListener("input", evaluateMatch);
  }

  document.querySelectorAll(".toggle-password-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      const targetId = btn.getAttribute("data-toggle-target");
      const input = document.getElementById(targetId);
      if (!input) return;

      const isPassword = input.type === "password";
      input.type = isPassword ? "text" : "password";
      btn.classList.toggle("text-sky-400", isPassword);
      btn.classList.toggle("text-slate-500", !isPassword);
    });
  });
});
