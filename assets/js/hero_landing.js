// assets/js/hero_landing.js — CSS-Variable 3D Stage, Constellation & Symmetrical Scroll Glide

document.addEventListener("DOMContentLoaded", () => {
  const hero = document.getElementById("heroLandingSection");
  const flipper = document.getElementById("hero3dFlipper");
  const shockwave = document.getElementById("hero3dShockwave");
  if (!hero) return;

  let mouseX = -9999;
  let mouseY = -9999;

  const setVars = (vars) => {
    Object.entries(vars).forEach(([k, v]) => hero.style.setProperty(k, v));
  };

  // 1. Feed Cursor Coordinates into CSS Custom Properties
  hero.addEventListener("mousemove", (e) => {
    const r = hero.getBoundingClientRect();
    mouseX = e.clientX - r.left;
    mouseY = e.clientY - r.top;
    const nx = mouseX / r.width - 0.5;
    const ny = mouseY / r.height - 0.5;

    setVars({
      "--rx": `${nx * 26}deg`,
      "--ry": `${-ny * 22}deg`,
      "--px": `${(nx + 0.5) * 100}%`,
      "--py": `${(ny + 0.5) * 100}%`,
      "--holo-angle": `${115 + nx * 90}deg`,
      "--glare-op": "1",
      "--holo-op": "0.38",
    });
  });

  hero.addEventListener("mouseleave", () => {
    mouseX = -9999;
    mouseY = -9999;
    setVars({ "--rx": "-11deg", "--ry": "7deg", "--glare-op": "0", "--holo-op": "0" });
  });

  // 2. Attribute-Driven 180° Card Flip + Shockwave
  if (flipper) {
    flipper.addEventListener("click", () => {
      flipper.dataset.flipped = flipper.dataset.flipped === "1" ? "0" : "1";
      if (shockwave) {
        shockwave.classList.remove("ep-shockwave-active");
        void shockwave.offsetWidth;
        shockwave.classList.add("ep-shockwave-active");
      }
    });
  }

  // 3. Attribute-Driven Tier Switcher
  const tierBadge = document.getElementById("heroPassCode");
  const tierPerk = document.getElementById("heroPassPerk");
  const tierMeta = {
    free: ["#EP-FREE", "Open Campus & Community Access"],
    standard: ["#EP-STD", "Reserved Main Hall Seating"],
    vip: ["#EP-2026", "Front-Row VIP + Fast-Track Pass"],
  };

  document.querySelectorAll(".ep-pass-tier-btn").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.stopPropagation();
      const key = btn.dataset.tier;
      if (!tierMeta[key]) return;
      if (flipper) flipper.dataset.activeTier = key;
      document.querySelectorAll(".ep-pass-tier-btn").forEach((b) => b.classList.toggle("is-active", b === btn));
      if (tierBadge) tierBadge.textContent = tierMeta[key][0];
      if (tierPerk) tierPerk.textContent = tierMeta[key][1];
    });
  });

  // 4. CSS-Variable Micro-Tilt on Mini Stat Cards
  document.querySelectorAll(".ep-stat-3d").forEach((card) => {
    card.addEventListener("mousemove", (e) => {
      const r = card.getBoundingClientRect();
      card.style.setProperty("--sx", `${((e.clientX - r.left) / r.width - 0.5) * 18}deg`);
      card.style.setProperty("--sy", `${-((e.clientY - r.top) / r.height - 0.5) * 18}deg`);
      card.style.setProperty("--sz", "-3px");
    });
    card.addEventListener("mouseleave", () => {
      card.style.setProperty("--sx", "0deg");
      card.style.setProperty("--sy", "0deg");
      card.style.setProperty("--sz", "0px");
    });
  });

  // 5. Lightweight 3D Depth Particle Constellation Canvas
  const canvas = document.getElementById("hero3dCanvas");
  if (canvas && canvas.getContext) {
    const ctx = canvas.getContext("2d");
    let w = (canvas.width = hero.offsetWidth);
    let h = (canvas.height = hero.offsetHeight);
    window.addEventListener("resize", () => {
      w = canvas.width = hero.offsetWidth;
      h = canvas.height = hero.offsetHeight;
    });

    const nodes = Array.from({ length: 34 }, () => ({
      x: Math.random() * w,
      y: Math.random() * h,
      z: 0.4 + Math.random() * 0.8,
      vx: (Math.random() - 0.5) * 0.35,
      vy: (Math.random() - 0.5) * 0.35,
    }));

    const render = () => {
      ctx.clearRect(0, 0, w, h);
      for (let i = 0; i < nodes.length; i++) {
        const a = nodes[i];
        a.x += a.vx * a.z;
        a.y += a.vy * a.z;
        if (a.x < 0 || a.x > w) a.vx *= -1;
        if (a.y < 0 || a.y > h) a.vy *= -1;

        const dm = Math.hypot(a.x - mouseX, a.y - mouseY);
        if (dm < 140 && dm > 0) {
          a.x += ((a.x - mouseX) / dm) * 1.1;
          a.y += ((a.y - mouseY) / dm) * 1.1;
        }

        for (let j = i + 1; j < nodes.length; j++) {
          const b = nodes[j];
          const dist = Math.hypot(a.x - b.x, a.y - b.y);
          if (dist < 130) {
            ctx.strokeStyle = `rgba(56, 189, 248, ${(1 - dist / 130) * 0.16})`;
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(a.x, a.y);
            ctx.lineTo(b.x, b.y);
            ctx.stroke();
          }
        }
        ctx.fillStyle = `rgba(125, 211, 252, ${0.35 * a.z})`;
        ctx.beginPath();
        ctx.arc(a.x, a.y, 1.6 * a.z, 0, Math.PI * 2);
        ctx.fill();
      }
      requestAnimationFrame(render);
    };
    render();
  }

  // 6. Symmetrical Scroll-Down & Scroll-Up 3D Reveals (Hero + Events)
  const heroTargets = [hero.querySelector(".lg\\:col-span-7"), hero.querySelector(".lg\\:col-span-5")].filter(Boolean);
  const revealEls = document.querySelectorAll("#discoverEventsSection > div, #eventCardsGrid > div");

  heroTargets.forEach((el, idx) => {
    el.classList.add("ep-hero-scroll-target");
    el.style.transitionDelay = `${idx * 90}ms`;
  });

  revealEls.forEach((el, idx) => {
    el.classList.add("ep-scroll-reveal");
    el.style.transitionDelay = `${Math.min((idx % 6) * 65, 325)}ms`;
  });

  const syncScrollReveals = () => {
    const p = Math.min(Math.max(window.scrollY / (hero.offsetHeight || 700), 0), 1);
    hero.style.setProperty("--scroll-p", p.toFixed(3));
    heroTargets.forEach((el) => el.classList.toggle("ep-hero-away", p > 0.35));

    const triggerY = window.innerHeight * 0.92;
    revealEls.forEach((el) => {
      const rect = el.getBoundingClientRect();
      if (rect.top < triggerY && rect.bottom > 0) {
        el.classList.add("ep-in-view");
      }
    });
  };

  if ("IntersectionObserver" in window && revealEls.length) {
    const obs = new IntersectionObserver(
      (entries) => entries.forEach((e) => e.target.classList.toggle("ep-in-view", e.isIntersecting)),
      { threshold: 0.12, rootMargin: "0px 0px -40px 0px" },
    );
    revealEls.forEach((el) => obs.observe(el));
  }

  let ticking = false;
  window.addEventListener("scroll", () => {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(() => {
      syncScrollReveals();
      ticking = false;
    });
  }, { passive: true });
  syncScrollReveals();

  // 7. Custom Slow Cinematic Section Glide (Hero <-> Discover Events)
  const discoverSection = document.getElementById("discoverEventsSection");
  let isSnapping = false;
  let touchStartY = 0;

  const slowGlideTo = (targetY, duration = 1100, hash = null) => {
    if (isSnapping) return;
    isSnapping = true;
    const startY = window.scrollY;
    const distance = targetY - startY;
    const startTime = performance.now();
    const htmlEl = document.documentElement;
    const prevBehavior = htmlEl.style.scrollBehavior;
    htmlEl.style.scrollBehavior = "auto";
    const ease = (t) => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);

    const step = (now) => {
      const progress = Math.min((now - startTime) / duration, 1);
      window.scrollTo(0, startY + distance * ease(progress));
      if (progress < 1) requestAnimationFrame(step);
      else {
        htmlEl.style.scrollBehavior = prevBehavior;
        if (targetY === 0) heroTargets.forEach((el) => el.classList.remove("ep-hero-away"));
        syncScrollReveals();
        if (hash) {
          history.replaceState(null, "", hash);
          if (typeof syncGuestNavPill === "function") syncGuestNavPill(hash);
        }
        isSnapping = false;
      }
    };
    requestAnimationFrame(step);
  };

  if (discoverSection) {
    const getDiscoverTop = () => discoverSection.getBoundingClientRect().top + window.scrollY - 64;

    document.querySelectorAll('a[href*="#discoverEventsSection"], a[href*="#top"]').forEach((link) => {
      link.addEventListener("click", (e) => {
        const hash = "#" + link.getAttribute("href").split("#")[1];
        e.preventDefault();
        e.stopImmediatePropagation();
        slowGlideTo(hash === "#top" ? 0 : getDiscoverTop(), 1100, hash);
      }, true);
    });

    const handleSnap = (deltaY, preventFn) => {
      if (isSnapping) { if (preventFn) preventFn(); return; }
      if (Math.abs(deltaY) < 8) return;
      const top = getDiscoverTop();
      if (deltaY > 0 && window.scrollY < top - 20) {
        if (preventFn) preventFn();
        slowGlideTo(top, 1100, "#discoverEventsSection");
      } else if (deltaY < 0 && window.scrollY > 10 && window.scrollY <= top + 55) {
        if (preventFn) preventFn();
        slowGlideTo(0, 1100, "#top");
      }
    };

    window.addEventListener("wheel", (e) => handleSnap(e.deltaY, () => e.preventDefault()), { passive: false });
    window.addEventListener("touchstart", (e) => { touchStartY = e.touches[0].clientY; }, { passive: true });
    window.addEventListener("touchmove", (e) => handleSnap(touchStartY - e.touches[0].clientY, () => e.preventDefault()), { passive: false });
    window.addEventListener("keydown", (e) => {
      const active = document.activeElement;
      const tag = active?.tagName;
      if (tag === "INPUT" || tag === "TEXTAREA" || tag === "SELECT" || active?.isContentEditable) return;
      if (e.key === "ArrowDown") {
        handleSnap(40, () => e.preventDefault());
      } else if (e.key === "ArrowUp") {
        handleSnap(-40, () => e.preventDefault());
      }
    });
  }
});