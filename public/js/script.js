document.addEventListener("DOMContentLoaded", () => {
  const gsapReady = typeof gsap !== "undefined";
  if (!gsapReady) {
    console.error("[PT Jagat Digital Indonesia] GSAP gagal dimuat.");
    return;
  }

  gsap.registerPlugin(ScrollTrigger);

  const body = document.body;
  const root = document.documentElement;
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  if (!window.location.hash && "scrollRestoration" in history) {
    history.scrollRestoration = "manual";
  }

  const themeToggle = document.getElementById("themeToggle");
  const navbar = document.getElementById("navbar");
  const progress = document.querySelector(".scroll-progress");
  const mobileMenu = document.getElementById("mobileMenu");
  const menuToggle = document.getElementById("menuToggle");
  const menuClose = document.getElementById("menuClose");

  const savedTheme = localStorage.getItem("digital-indonesia-theme");
  const prefersDark = window.matchMedia("(prefers-color-scheme: dark)").matches;
  const initialTheme = savedTheme || (prefersDark ? "dark" : "light");

  function setTheme(theme) {
    root.dataset.theme = theme;
    localStorage.setItem("digital-indonesia-theme", theme);

    if (themeToggle) {
      themeToggle.innerHTML = theme === "dark"
        ? '<i class="ri-sun-line"></i>'
        : '<i class="ri-moon-line"></i>';
      themeToggle.setAttribute(
        "aria-label",
        theme === "dark" ? "Aktifkan light mode" : "Aktifkan dark mode"
      );
    }
  }

  setTheme(initialTheme);

  const mm = gsap.matchMedia();

  function closeMenu() {
    if (!mobileMenu) return;

    if (!mobileMenu.classList.contains("open")) {
      body.classList.remove("menu-open");
      return;
    }

    if (reduceMotion) {
      mobileMenu.classList.remove("open");
      body.classList.remove("menu-open");
      return;
    }

    gsap.timeline({
      onComplete: () => {
        mobileMenu.classList.remove("open");
        body.classList.remove("menu-open");
      }
    })
      .to(".mobile-menu nav a", {
        y: -15,
        opacity: 0,
        duration: .25,
        stagger: .035,
        ease: "power2.in"
      })
      .to(mobileMenu, {
        autoAlpha: 0,
        duration: .25,
        ease: "power2.in"
      }, "-=.1");
  }

  function openMenu() {
    if (!mobileMenu) return;

    mobileMenu.classList.add("open");
    body.classList.add("menu-open");

    if (reduceMotion) return;

    gsap.set(mobileMenu, {autoAlpha: 1});
    gsap.fromTo(
      ".mobile-menu nav a",
      {y: 35, opacity: 0},
      {
        y: 0,
        opacity: 1,
        duration: .6,
        stagger: .07,
        ease: "power3.out",
        clearProps: "transform"
      }
    );
  }

  themeToggle?.addEventListener("click", () => {
    const next = root.dataset.theme === "dark" ? "light" : "dark";

    if (reduceMotion) {
      setTheme(next);
      return;
    }

    gsap.timeline()
      .to(body, {opacity: .94, duration: .12, ease: "power1.out"})
      .call(() => setTheme(next))
      .to(body, {opacity: 1, duration: .32, ease: "power2.out"});
  });

  menuToggle?.addEventListener("click", openMenu);
  menuClose?.addEventListener("click", closeMenu);
  mobileMenu?.querySelectorAll("a").forEach(link => link.addEventListener("click", closeMenu));

  /*
   * Lenis + GSAP:
   * Satu render loop dipakai untuk menghindari dua RAF yang saling berlomba.
   */
  let lenis = null;

  if (typeof Lenis !== "undefined" && !reduceMotion) {
    lenis = new Lenis({
      duration: 1.05,
      smoothWheel: true,
      syncTouch: false,
      touchMultiplier: 1
    });

    lenis.on("scroll", ScrollTrigger.update);

    gsap.ticker.add(time => {
      lenis.raf(time * 1000);
    });

    gsap.ticker.lagSmoothing(500, 33);
  }

  const scrollToTarget = target => {
    if (!target) return;

    if (lenis && !reduceMotion) {
      lenis.scrollTo(target, {
        offset: -70,
        duration: 1.05,
        easing: t => 1 - Math.pow(1 - t, 4)
      });
    } else {
      target.scrollIntoView({behavior: reduceMotion ? "auto" : "smooth", block: "start"});
    }
  };

  document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener("click", event => {
      const href = link.getAttribute("href");
      if (!href || href === "#") return;

      let target = null;
      try {
        target = document.querySelector(href);
      } catch (_) {
        return;
      }

      if (!target) return;

      event.preventDefault();
      closeMenu();
      scrollToTarget(target);
    });
  });

  function updateNav(scrollY = window.scrollY) {
    navbar?.classList.toggle("scrolled", scrollY > 35);

    if (progress) {
      const doc = document.documentElement;
      const max = Math.max(1, doc.scrollHeight - window.innerHeight);
      progress.style.width = `${Math.min(100, Math.max(0, scrollY / max * 100))}%`;
    }
  }

  if (lenis) {
    lenis.on("scroll", ({scroll, limit}) => {
      navbar?.classList.toggle("scrolled", scroll > 35);
      if (progress) {
        progress.style.width = `${limit ? Math.min(100, Math.max(0, scroll / limit * 100)) : 0}%`;
      }
    });
  } else {
    updateNav();
    window.addEventListener("scroll", () => updateNav(), {passive: true});
  }

  if (!reduceMotion) {
    const particleLayer = document.getElementById("particles");

    if (particleLayer) {
      const particleCount = window.matchMedia("(max-width: 600px)").matches ? 20 : 38;

      for (let i = 0; i < particleCount; i++) {
        const p = document.createElement("span");
        p.className = "particle";
        p.style.left = `${Math.random() * 100}%`;
        p.style.top = `${Math.random() * 100}%`;
        p.style.opacity = `${0.08 + Math.random() * 0.18}`;
        particleLayer.appendChild(p);

        gsap.to(p, {
          x: gsap.utils.random(-30, 30),
          y: gsap.utils.random(-40, 40),
          duration: gsap.utils.random(4, 9),
          repeat: -1,
          yoyo: true,
          ease: "sine.inOut",
          delay: Math.random() * 2
        });
      }
    }
  }

  if (reduceMotion) {
    gsap.set([
      ".hero-title .line",
      ".hero-copy",
      ".hero-cta",
      ".card-one",
      ".card-two",
      ".reveal",
      ".product-card",
      ".process-step"
    ], {clearProps: "all"});
  } else {
    /* HERO: tiap kelompok punya ritme masuk yang berbeda. */
    const intro = gsap.timeline({defaults: {ease: "power4.out"}});

    intro
      .from(".navbar", {
        y: -28,
        opacity: 0,
        duration: .75
      })
      .from(".eyebrow", {
        y: 20,
        opacity: 0,
        duration: .6
      }, "-=.3")
      .from(".hero-title .line", {
        yPercent: 105,
        opacity: 0,
        filter: "blur(12px)",
        duration: .95,
        stagger: .14
      }, "-=.28")
      .from(".hero-copy", {
        x: -24,
        opacity: 0,
        duration: .7
      }, "-=.38")
      .from(".hero-cta", {
        y: 22,
        opacity: 0,
        scale: .97,
        duration: .65
      }, "-=.42")
      .from(".card-one", {
        x: 45,
        y: 18,
        opacity: 0,
        rotate: 2,
        duration: .8
      }, "-=.45")
      .from(".card-two", {
        x: 25,
        y: -18,
        opacity: 0,
        scale: .9,
        duration: .7
      }, "-=.55")
      .from(".scroll-hint", {
        y: 10,
        opacity: 0,
        duration: .45
      }, "-=.3");

    gsap.to(".orb-a", {
      x: 70,
      y: 35,
      duration: 8,
      repeat: -1,
      yoyo: true,
      ease: "sine.inOut"
    });

    gsap.to(".orb-b", {
      x: 55,
      y: -40,
      duration: 10,
      repeat: -1,
      yoyo: true,
      ease: "sine.inOut"
    });

    gsap.to(".orb-c", {
      x: -35,
      y: 25,
      duration: 7,
      repeat: -1,
      yoyo: true,
      ease: "sine.inOut"
    });

    gsap.to(".card-one", {
      y: -14,
      duration: 4.8,
      repeat: -1,
      yoyo: true,
      ease: "sine.inOut"
    });

    gsap.to(".card-two", {
      y: 10,
      duration: 3.8,
      repeat: -1,
      yoyo: true,
      ease: "sine.inOut"
    });

    /* HERO DEPTH: layer bergerak berbeda saat scroll. */
    gsap.to(".hero-grid", {
      yPercent: 10,
      ease: "none",
      scrollTrigger: {
        trigger: ".hero",
        start: "top top",
        end: "bottom top",
        scrub: 1.2
      }
    });

    gsap.to(".hero-beam", {
      yPercent: 18,
      rotation: 26,
      ease: "none",
      scrollTrigger: {
        trigger: ".hero",
        start: "top top",
        end: "bottom top",
        scrub: 1.5
      }
    });

    gsap.to(".orb-a", {
      y: 90,
      ease: "none",
      scrollTrigger: {
        trigger: ".hero",
        start: "top top",
        end: "bottom top",
        scrub: 1.4
      }
    });

    gsap.to(".orb-b", {
      y: -60,
      ease: "none",
      scrollTrigger: {
        trigger: ".hero",
        start: "top top",
        end: "bottom top",
        scrub: 1.7
      }
    });

    /* SECTION REVEAL: bukan satu efek untuk semua komponen. */
    gsap.utils.toArray(".section-head").forEach(el => {
      gsap.from(el, {
        y: 38,
        opacity: 0,
        duration: .9,
        ease: "power3.out",
        scrollTrigger: {trigger: el, start: "top 84%", once: true}
      });
    });

    gsap.utils.toArray(".statement-title").forEach(el => {
      gsap.from(el, {
        yPercent: 18,
        opacity: 0,
        clipPath: "inset(0 0 18% 0)",
        duration: 1.05,
        ease: "power4.out",
        scrollTrigger: {trigger: el, start: "top 82%", once: true}
      });
    });

    gsap.utils.toArray(".statement-copy").forEach(el => {
      gsap.from(el, {
        x: 35,
        opacity: 0,
        duration: .85,
        ease: "power3.out",
        scrollTrigger: {trigger: el, start: "top 86%", once: true}
      });
    });

    gsap.utils.toArray(".stat").forEach((el, i) => {
      gsap.from(el, {
        y: 18,
        opacity: 0,
        duration: .7,
        delay: i * .06,
        ease: "power2.out",
        scrollTrigger: {trigger: el, start: "top 88%", once: true}
      });
    });

    gsap.utils.toArray(".product-card").forEach((card, i) => {
      gsap.from(card, {
        y: 48 + (i % 2) * 16,
        opacity: 0,
        scale: .975,
        rotateX: i % 2 ? 1.2 : -1.2,
        duration: .85,
        delay: i * .055,
        ease: "power3.out",
        scrollTrigger: {trigger: card, start: "top 88%", once: true}
      });

      gsap.from(card.querySelector(".card-content"), {
        y: 18,
        opacity: 0,
        duration: .65,
        delay: i * .055 + .15,
        ease: "power2.out",
        scrollTrigger: {trigger: card, start: "top 84%", once: true}
      });
    });

    /* Product hover: tilt hanya pointer fine agar mobile tetap ringan. */
    if (window.matchMedia("(pointer: fine)").matches) {
      document.querySelectorAll(".product-card").forEach(card => {
        const onMove = event => {
          const rect = card.getBoundingClientRect();
          const px = (event.clientX - rect.left) / rect.width - .5;
          const py = (event.clientY - rect.top) / rect.height - .5;

          gsap.to(card, {
            rotationY: px * 3.2,
            rotationX: py * -3.2,
            transformPerspective: 900,
            duration: .35,
            ease: "power2.out",
            overwrite: "auto"
          });
        };

        const onLeave = () => {
          gsap.to(card, {
            rotationX: 0,
            rotationY: 0,
            duration: .55,
            ease: "power3.out",
            overwrite: "auto"
          });
        };

        card.addEventListener("pointermove", onMove, {passive: true});
        card.addEventListener("pointerleave", onLeave);
      });
    }

    /* Service list: content swap tidak menumpuk tween lama. */
    /* Setiap service memakai foto berbeda: orang1–orang7 */
    const serviceData = {
      web: {icon:"ri-code-box-line", title:"Pengembangan Web", desc:"Website cepat, responsif, scalable, dan dirancang dengan perhatian pada detail visual serta pengalaman pengguna.", tags:["HTML","CSS","JavaScript","Laravel"], photo:"img/orang1.png"},
      ui: {icon:"ri-palette-line", title:"Desain UI/UX", desc:"Antarmuka yang bersih, intuitif, dan memiliki bahasa visual yang konsisten untuk membangun pengalaman yang mudah diingat.", tags:["Figma","Design System","Prototype","UX"], photo:"img/orang2.png"},
      mobile: {icon:"ri-smartphone-line", title:"Pengembangan Mobile", desc:"Pengalaman mobile yang responsif dan fokus pada kebutuhan pengguna, dari konsep hingga aplikasi siap digunakan.", tags:["Mobile","UI","API","Performance"], photo:"img/orang3.png"},
      system: {icon:"ri-git-repository-line", title:"Pengembangan Sistem", desc:"Sistem informasi custom untuk membantu proses kerja menjadi lebih terstruktur, terukur, dan efisien.", tags:["Arsitektur","CRUD","Role","Workflow"], photo:"img/orang4.png"},
      backend: {icon:"ri-database-2-line", title:"Database & Backend", desc:"Fondasi backend dan database yang terstruktur untuk aplikasi yang aman, cepat, dan mudah dikembangkan.", tags:["MySQL","PHP","Laravel","Keamanan"], photo:"img/orang5.png"},
      api: {icon:"ri-node-tree", title:"Pengembangan API", desc:"API yang rapi untuk menghubungkan website, aplikasi, database, dan layanan digital lainnya secara efisien.", tags:["REST API","JSON","Auth","Integrasi"], photo:"img/orang6.png"},
      consult: {icon:"ri-lightbulb-flash-line", title:"Konsultasi Digital", desc:"Membantu memetakan ide, kebutuhan teknologi, dan langkah implementasi agar project bergerak dengan arah yang jelas.", tags:["Strategi","Perencanaan","Teknologi","Roadmap"], photo:"img/orang7.png"}
    };

    const serviceItems = document.querySelectorAll(".service-item");
    const servicePreview = document.querySelector(".service-preview");

    function updateService(item) {
      if (!item || !servicePreview) return;

      const data = serviceData[item.dataset.service];
      if (!data) return;

      serviceItems.forEach(el => el.classList.toggle("active", el === item));

      const animTargets = ".service-preview .service-photo-area, .service-preview .service-content-top, .service-preview h3, .service-preview p, .service-preview .service-tags";

      gsap.killTweensOf(animTargets);

      gsap.to(animTargets, {
        opacity: 0,
        y: 14,
        duration: .13,
        stagger: .015,
        overwrite: true,
        onComplete: () => {
          const icon = document.getElementById("serviceIcon");
          const number = document.getElementById("serviceNumber");
          const title = document.getElementById("serviceTitle");
          const desc = document.getElementById("serviceDesc");
          const tags = document.getElementById("serviceTags");
          const photo = document.getElementById("servicePhoto");

          if (!icon || !number || !title || !desc || !tags) return;

          icon.innerHTML = `<i class="${data.icon}"></i>`;
          number.textContent = item.querySelector("span")?.textContent || "";
          title.textContent = data.title;
          desc.textContent = data.desc;
          tags.innerHTML = data.tags.map(tag => `<span>${tag}</span>`).join("");
          if (photo && data.photo) {
            photo.src = data.photo;
            photo.alt = data.title + " expert";
          }

          gsap.fromTo(
            animTargets,
            {opacity: 0, y: 16},
            {
              opacity: 1,
              y: 0,
              duration: .5,
              stagger: .045,
              ease: "power3.out",
              overwrite: true
            }
          );
        }
      });
    }

    serviceItems.forEach(item => {
      item.addEventListener("mouseenter", () => updateService(item));
      item.addEventListener("focus", () => updateService(item));
      item.addEventListener("click", () => updateService(item));
    });

    /* Numbers: count-up hanya sekali ketika masuk viewport. */
    document.querySelectorAll("[data-count]").forEach(el => {
      const value = Number(el.dataset.count);

      ScrollTrigger.create({
        trigger: el,
        start: "top 88%",
        once: true,
        onEnter: () => {
          const counter = {value: 0};

          gsap.to(counter, {
            value,
            duration: 1.7,
            ease: "power2.out",
            onUpdate: () => {
              el.textContent = Math.floor(counter.value);
            },
            onComplete: () => {
              el.textContent = value;
            }
          });
        }
      });
    });

    /* Process: line scrub + step reveal memiliki ritme berbeda. */
    gsap.to(".timeline-line span", {
      height: "100%",
      ease: "none",
      scrollTrigger: {
        trigger: ".timeline",
        start: "top 65%",
        end: "bottom 70%",
        scrub: 1
      }
    });

    gsap.utils.toArray(".process-step").forEach((step, i) => {
      gsap.from(step, {
        x: i % 2 ? 22 : -22,
        opacity: 0,
        duration: .75,
        delay: i * .06,
        ease: "power3.out",
        scrollTrigger: {
          trigger: step,
          start: "top 88%",
          once: true
        }
      });
    });

    gsap.from(".tech-list span", {
      y: 16,
      opacity: 0,
      stagger: .055,
      duration: .55,
      ease: "power2.out",
      scrollTrigger: {
        trigger: ".tech-list",
        start: "top 88%",
        once: true
      }
    });

    gsap.from(".terminal", {
      x: 28,
      opacity: 0,
      rotateY: -8,
      duration: 1,
      ease: "power3.out",
      scrollTrigger: {
        trigger: ".terminal",
        start: "top 84%",
        once: true
      }
    });

    gsap.to(".joki-bg", {
      x: -80,
      y: 70,
      ease: "none",
      scrollTrigger: {
        trigger: ".joki",
        start: "top bottom",
        end: "bottom top",
        scrub: 1.2
      }
    });

    gsap.to(".code-a", {
      y: -22,
      rotate: 2,
      ease: "none",
      scrollTrigger: {
        trigger: ".joki",
        start: "top bottom",
        end: "bottom top",
        scrub: 1.5
      }
    });

    gsap.to(".code-b", {
      y: 30,
      x: 12,
      ease: "none",
      scrollTrigger: {
        trigger: ".joki",
        start: "top bottom",
        end: "bottom top",
        scrub: 1.8
      }
    });

    gsap.utils.toArray(".why-card").forEach((card, i) => {
      gsap.from(card, {
        y: 30,
        opacity: 0,
        duration: .72,
        delay: i * .07,
        ease: "power3.out",
        scrollTrigger: {
          trigger: card,
          start: "top 88%",
          once: true
        }
      });

      const icon = card.querySelector("i");
      if (icon) {
        gsap.from(icon, {
          scale: .7,
          rotate: i % 2 ? -8 : 8,
          opacity: 0,
          duration: .55,
          delay: i * .07 + .18,
          ease: "back.out(1.6)",
          scrollTrigger: {
            trigger: card,
            start: "top 86%",
            once: true
          }
        });
      }
    });

    gsap.from(".contact-intro", {
      x: -30,
      opacity: 0,
      duration: .9,
      ease: "power3.out",
      scrollTrigger: {
        trigger: ".contact-intro",
        start: "top 84%",
        once: true
      }
    });

    gsap.from(".contact-links a", {
      x: 22,
      opacity: 0,
      duration: .55,
      stagger: .08,
      ease: "power2.out",
      scrollTrigger: {
        trigger: ".contact-links",
        start: "top 88%",
        once: true
      }
    });

    gsap.from(".contact-form", {
      y: 34,
      opacity: 0,
      scale: .985,
      duration: .9,
      ease: "power3.out",
      scrollTrigger: {
        trigger: ".contact-form",
        start: "top 84%",
        once: true
      }
    });

    gsap.from(".footer-top", {
      y: 18,
      opacity: 0,
      duration: .7,
      ease: "power3.out",
      scrollTrigger: {
        trigger: ".footer",
        start: "top 92%",
        once: true
      }
    });

    gsap.from(".footer-bottom", {
      clipPath: "inset(0 0 100% 0)",
      opacity: 0,
      duration: .8,
      ease: "power3.out",
      scrollTrigger: {
        trigger: ".footer-bottom",
        start: "top 94%",
        once: true
      }
    });

    /* Subtle service preview depth. */
    gsap.to(".service-orb", {
      x: 45,
      y: -35,
      duration: 7,
      repeat: -1,
      yoyo: true,
      ease: "sine.inOut"
    });

    gsap.to(".service-orb", {
      y: 50,
      ease: "none",
      scrollTrigger: {
        trigger: ".services",
        start: "top bottom",
        end: "bottom top",
        scrub: 1.5
      }
    });

    /* Pointer effects hanya di desktop: cursor + glow trail ringan. */
    if (window.matchMedia("(pointer: fine)").matches) {
      const cursorDot = document.getElementById("cursorDot");
      const cursorRing = document.getElementById("cursorRing");
      const cursorTrail = document.getElementById("cursorTrail");

      if (cursorDot && cursorRing && cursorTrail) {
        const cursorX = gsap.quickTo(cursorDot, "x", {duration: .08, ease: "power2.out"});
        const cursorY = gsap.quickTo(cursorDot, "y", {duration: .08, ease: "power2.out"});
        const ringX = gsap.quickTo(cursorRing, "x", {duration: .22, ease: "power3.out"});
        const ringY = gsap.quickTo(cursorRing, "y", {duration: .22, ease: "power3.out"});
        const trailCtx = cursorTrail.getContext("2d");
        const points = [];
        const maxPoints = 28;
        const mouse = {x: innerWidth / 2, y: innerHeight / 2, active: false};
        let trailWidth = innerWidth;
        let trailHeight = innerHeight;

        function resizeCursorTrail() {
          const dpr = Math.min(window.devicePixelRatio || 1, 2);
          trailWidth = innerWidth;
          trailHeight = innerHeight;
          cursorTrail.width = Math.round(trailWidth * dpr);
          cursorTrail.height = Math.round(trailHeight * dpr);
          cursorTrail.style.width = trailWidth + "px";
          cursorTrail.style.height = trailHeight + "px";
          trailCtx.setTransform(dpr, 0, 0, dpr, 0, 0);
        }

        function cssColor(name) {
          return getComputedStyle(document.documentElement).getPropertyValue(name).trim();
        }

        function colorToRgb(value) {
          if (value.startsWith("#")) {
            const hex = value.slice(1);
            const full = hex.length === 3 ? hex.split("").map(v => v + v).join("") : hex;
            return {r: parseInt(full.slice(0, 2), 16), g: parseInt(full.slice(2, 4), 16), b: parseInt(full.slice(4, 6), 16)};
          }
          const match = value.match(/rgba?\(([^)]+)\)/);
          if (match) {
            const p = match[1].split(",").map(Number);
            return {r: p[0] || 0, g: p[1] || 0, b: p[2] || 0};
          }
          return {r: 119, g: 133, b: 255};
        }

        function addTrailPoint(x, y) {
          points.unshift({x, y, life: 1, size: 1});
          if (points.length > maxPoints) points.pop();
        }

        function drawCursorTrail() {
          trailCtx.clearRect(0, 0, trailWidth, trailHeight);
          const accent = colorToRgb(cssColor("--accent"));
          const accent2 = colorToRgb(cssColor("--accent-2"));

          for (let i = points.length - 1; i >= 0; i--) {
            const p = points[i];
            p.life *= .91;
            p.size += .06;
            if (i > 0) {
              p.x += (points[i - 1].x - p.x) * .08;
              p.y += (points[i - 1].y - p.y) * .08;
            }
            if (p.life < .025) { points.splice(i, 1); continue; }

            const t = i / Math.max(points.length - 1, 1);
            const r = Math.round(accent.r + (accent2.r - accent.r) * t);
            const g = Math.round(accent.g + (accent2.g - accent.g) * t);
            const b = Math.round(accent.b + (accent2.b - accent.b) * t);
            const alpha = Math.pow(p.life, 1.7) * .42;
            const radius = Math.max(1.2, (1 - t) * 4.2 + p.size * .35);
            const glow = trailCtx.createRadialGradient(p.x, p.y, 0, p.x, p.y, radius * 5);
            glow.addColorStop(0, `rgba(${r},${g},${b},${alpha})`);
            glow.addColorStop(1, `rgba(${r},${g},${b},0)`);
            trailCtx.fillStyle = glow;
            trailCtx.beginPath();
            trailCtx.arc(p.x, p.y, radius * 5, 0, Math.PI * 2);
            trailCtx.fill();

            trailCtx.fillStyle = `rgba(${r},${g},${b},${alpha * .8})`;
            trailCtx.beginPath();
            trailCtx.arc(p.x, p.y, radius, 0, Math.PI * 2);
            trailCtx.fill();
          }

          if (mouse.active) {
            const glow = trailCtx.createRadialGradient(mouse.x, mouse.y, 0, mouse.x, mouse.y, 22);
            glow.addColorStop(0, `rgba(${accent.r},${accent.g},${accent.b},.24)`);
            glow.addColorStop(.35, `rgba(${accent2.r},${accent2.g},${accent2.b},.1)`);
            glow.addColorStop(1, `rgba(${accent2.r},${accent2.g},${accent2.b},0)`);
            trailCtx.fillStyle = glow;
            trailCtx.beginPath();
            trailCtx.arc(mouse.x, mouse.y, 22, 0, Math.PI * 2);
            trailCtx.fill();
          }

          requestAnimationFrame(drawCursorTrail);
        }

        resizeCursorTrail();
        window.addEventListener("resize", resizeCursorTrail, {passive: true});
        window.addEventListener("pointermove", event => {
          mouse.x = event.clientX;
          mouse.y = event.clientY;
          mouse.active = true;
          cursorX(event.clientX);
          cursorY(event.clientY);
          ringX(event.clientX);
          ringY(event.clientY);
          addTrailPoint(event.clientX, event.clientY);
        }, {passive: true});

        window.addEventListener("pointerleave", () => { mouse.active = false; }, {passive: true});

        document.querySelectorAll("a, button, .product-card").forEach(el => {
          el.addEventListener("mouseenter", () => {
            gsap.to(cursorRing, {scale: 1.7, opacity: .55, duration: .2, overwrite: true});
          });
          el.addEventListener("mouseleave", () => {
            gsap.to(cursorRing, {scale: 1, opacity: .35, duration: .2, overwrite: true});
          });
        });

        drawCursorTrail();
      }

      document.querySelectorAll(".magnetic").forEach(button => {
        const moveX = gsap.quickTo(button, "x", {duration: .3, ease: "power3.out"});
        const moveY = gsap.quickTo(button, "y", {duration: .3, ease: "power3.out"});

        button.addEventListener("pointermove", event => {
          const rect = button.getBoundingClientRect();
          moveX((event.clientX - rect.left - rect.width / 2) * .12);
          moveY((event.clientY - rect.top - rect.height / 2) * .12);
        }, {passive: true});

        button.addEventListener("pointerleave", () => {
          gsap.to(button, {
            x: 0,
            y: 0,
            duration: .55,
            ease: "elastic.out(1,.5)",
            overwrite: true
          });
        });
      });
    }

    /* Resize aman: ScrollTrigger dihitung ulang setelah layout stabil. */
    let resizeTimer;
    window.addEventListener("resize", () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => {
        ScrollTrigger.refresh();
      }, 180);
    }, {passive: true});
  }

  window.addEventListener("load", () => {
    ScrollTrigger.refresh();

    if (!window.location.hash && lenis) {
      lenis.scrollTo(0, {immediate: true});
    } else if (!window.location.hash) {
      window.scrollTo({top: 0, left: 0, behavior: "auto"});
    }
  }, {once: true});

  requestAnimationFrame(() => ScrollTrigger.refresh());

  /* Prevent accidental horizontal overflow caused by transformed decorative layers. */
  body.style.overflowX = "hidden";
});

/* ===== PRODUCT SHOWCASE MOTION ===== */
(function initProductShowcase(){
  if (typeof gsap === "undefined") return;
  const cards = gsap.utils.toArray(".product-tile");
  const feature = document.querySelector(".product-feature");
  const showcase = document.querySelector(".product-showcase");
  if (!showcase) return;

  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  // Make tiles clickable → produk.html
  cards.forEach(card => {
    card.style.cursor = "pointer";
    card.addEventListener("click", () => {
      window.location.href = "produk.html";
    });
  });

  if (typeof ScrollTrigger !== "undefined" && !reduceMotion) {
    gsap.from(".product-heading h2", {
      yPercent: 18,
      opacity: 0,
      clipPath: "inset(0 0 22% 0)",
      duration: 1.25,
      ease: "power4.out",
      scrollTrigger: {trigger: ".product-heading", start: "top 82%", once: true}
    });

    gsap.from(".product-intro-side", {
      x: 38,
      opacity: 0,
      duration: 1,
      ease: "power3.out",
      scrollTrigger: {trigger: ".product-intro-side", start: "top 84%", once: true}
    });

    gsap.from(feature, {
      y: 80,
      opacity: 0,
      rotateX: 5,
      transformPerspective: 1400,
      duration: 1.25,
      ease: "power4.out",
      scrollTrigger: {trigger: showcase, start: "top 82%", once: true}
    });

    gsap.from(cards, {
      x: 70,
      opacity: 0,
      stagger: 0.1,
      duration: 0.9,
      ease: "power3.out",
      scrollTrigger: {trigger: ".product-stack", start: "top 84%", once: true}
    });

    gsap.from(".product-cta-row", {
      y: 30,
      opacity: 0,
      duration: 0.8,
      ease: "power3.out",
      scrollTrigger: {trigger: ".product-cta-row", start: "top 92%", once: true}
    });

    gsap.to(".product-image-wrap img", {
      yPercent: 10,
      scale: 1.12,
      ease: "none",
      scrollTrigger: {
        trigger: feature,
        start: "top bottom",
        end: "bottom top",
        scrub: 1.6
      }
    });

    gsap.to(".image-grid", {
      yPercent: -18,
      ease: "none",
      scrollTrigger: {
        trigger: feature,
        start: "top bottom",
        end: "bottom top",
        scrub: 2
      }
    });

    // Floating UI subtle motion
    gsap.to(".floating-ui.ui-one", {
      y: -12,
      duration: 3.5,
      repeat: -1,
      yoyo: true,
      ease: "sine.inOut"
    });
    gsap.to(".floating-ui.ui-two", {
      y: 10,
      x: 6,
      duration: 4.2,
      repeat: -1,
      yoyo: true,
      ease: "sine.inOut",
      delay: 0.6
    });
  }

  if (window.matchMedia("(pointer:fine)").matches && !reduceMotion) {
    cards.forEach(card => {
      const img = card.querySelector("img");
      const onMove = e => {
        const r = card.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - 0.5;
        const y = (e.clientY - r.top) / r.height - 0.5;
        gsap.to(card, {
          rotationY: x * 3,
          rotationX: y * -3,
          transformPerspective: 1000,
          duration: 0.5,
          ease: "power3.out",
          overwrite: true
        });
        if (img) gsap.to(img, { x: x * 9, y: y * 9, duration: 0.6, ease: "power3.out", overwrite: true });
      };
      const onLeave = () => {
        gsap.to(card, { rotationX: 0, rotationY: 0, duration: 0.75, ease: "power3.out", overwrite: true });
        if (img) gsap.to(img, { x: 0, y: 0, duration: 0.8, ease: "power3.out", overwrite: true });
      };
      card.addEventListener("pointermove", onMove, { passive: true });
      card.addEventListener("pointerleave", onLeave);
    });
  }
})();
