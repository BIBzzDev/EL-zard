document.addEventListener("DOMContentLoaded", () => {
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const gsapReady = typeof gsap !== "undefined";

  /* ===== FILTER ===== */
  const filterBtns = document.querySelectorAll(".filter-btn");
  const cards = document.querySelectorAll(".produk-card");

  filterBtns.forEach(btn => {
    btn.addEventListener("click", () => {
      filterBtns.forEach(b => b.classList.remove("active"));
      btn.classList.add("active");

      const filter = btn.dataset.filter;

      cards.forEach(card => {
        const cat = card.dataset.category;
        const show = filter === "all" || cat === filter;

        if (show) {
          card.classList.remove("is-hidden");
          if (gsapReady && !reduceMotion) {
            gsap.fromTo(card,
              { opacity: 0, y: 28, scale: 0.97 },
              { opacity: 1, y: 0, scale: 1, duration: 0.55, ease: "power3.out", clearProps: "transform" }
            );
          }
        } else {
          card.classList.add("is-hidden");
        }
      });

      if (typeof ScrollTrigger !== "undefined") {
        setTimeout(() => ScrollTrigger.refresh(), 80);
      }
    });
  });

  /* ===== ANIMATIONS ===== */
  if (!gsapReady || reduceMotion) return;

  gsap.registerPlugin(ScrollTrigger);

  // Hero
  gsap.from(".produk-hero .reveal", {
    y: 40,
    opacity: 0,
    duration: 0.9,
    stagger: 0.12,
    ease: "power4.out",
    delay: 0.15
  });

  // Cards stagger on scroll
  gsap.from(".produk-card", {
    y: 60,
    opacity: 0,
    scale: 0.96,
    duration: 0.85,
    stagger: 0.08,
    ease: "power3.out",
    scrollTrigger: {
      trigger: ".produk-grid",
      start: "top 82%",
      once: true
    }
  });

  // CTA
  gsap.from(".produk-cta-box", {
    y: 50,
    opacity: 0,
    duration: 0.9,
    ease: "power3.out",
    scrollTrigger: {
      trigger: ".produk-cta-box",
      start: "top 88%",
      once: true
    }
  });

  // Magnetic buttons already handled in script.js
  // Card hover tilt for fine pointer
  if (window.matchMedia("(pointer:fine)").matches) {
    cards.forEach(card => {
      const media = card.querySelector(".produk-card-media img");
      card.addEventListener("pointermove", e => {
        const r = card.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - 0.5;
        const y = (e.clientY - r.top) / r.height - 0.5;
        gsap.to(card, {
          rotationY: x * 3,
          rotationX: y * -3,
          transformPerspective: 1000,
          duration: 0.4,
          ease: "power3.out",
          overwrite: true
        });
        if (media) {
          gsap.to(media, { x: x * 10, y: y * 8, duration: 0.5, ease: "power3.out", overwrite: true });
        }
      }, { passive: true });

      card.addEventListener("pointerleave", () => {
        gsap.to(card, { rotationX: 0, rotationY: 0, duration: 0.7, ease: "power3.out", overwrite: true });
        if (media) gsap.to(media, { x: 0, y: 0, duration: 0.7, ease: "power3.out", overwrite: true });
      });
    });
  }
});
