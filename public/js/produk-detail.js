document.addEventListener("DOMContentLoaded", () => {
  const products = {
    "company-profile": {
      no: "01",
      title: "Company Profile",
      tag: "Profile",
      badge: "Website",
      category: "website",
      image: "img/compay_profile.png",
      price: "Rp 2.500.000",
      desc: "Website profil perusahaan profesional untuk membangun kredibilitas brand dan kehadiran digital yang kuat. Tampilan modern, cepat, dan mudah dikelola.",
      wa: "Halo%2C%20saya%20tertarik%20dengan%20produk%20Company%20Profile"
    },
    "e-commerce": {
      no: "02",
      title: "E-Commerce",
      tag: "Online Store",
      badge: "E-Commerce",
      category: "ecommerce",
      image: "img/e_commerce.png",
      price: "Rp 4.500.000",
      desc: "Toko online lengkap dengan katalog produk, keranjang, checkout, dan manajemen pesanan yang rapi serta modern.",
      wa: "Halo%2C%20saya%20tertarik%20dengan%20produk%20E-Commerce"
    },
    "toko-online": {
      no: "03",
      title: "Toko Online",
      tag: "Marketplace Ready",
      badge: "E-Commerce",
      category: "ecommerce",
      image: "img/toko_online.png",
      price: "Rp 3.200.000",
      desc: "Solusi toko online yang ringkas namun powerful — cocok untuk UMKM yang ingin mulai berjualan online dengan cepat.",
      wa: "Halo%2C%20saya%20tertarik%20dengan%20produk%20Toko%20Online"
    },
    "kasir-pos": {
      no: "04",
      title: "Kasir POS",
      tag: "Point of Sale",
      badge: "Sistem",
      category: "sistem",
      image: "img/kasir_pos.png",
      price: "Rp 5.500.000",
      desc: "Sistem kasir modern untuk retail dan resto — stok, transaksi, laporan, dan multi-user dalam satu platform.",
      wa: "Halo%2C%20saya%20tertarik%20dengan%20produk%20Kasir%20POS"
    },
    "website-berita": {
      no: "05",
      title: "Website Berita",
      tag: "Portal Berita",
      badge: "Website",
      category: "website",
      image: "img/web_berita.png",
      price: "Rp 3.800.000",
      desc: "Portal berita responsif dengan manajemen konten, kategori, dan performa loading yang dioptimasi untuk pembaca.",
      wa: "Halo%2C%20saya%20tertarik%20dengan%20produk%20Website%20Berita"
    },
    "e-learning": {
      no: "06",
      title: "E-Learning",
      tag: "Online Course",
      badge: "Edukasi",
      category: "edukasi",
      image: "img/web_e_learning.png",
      price: "Rp 6.500.000",
      desc: "Platform pembelajaran online dengan tracking progress, materi, dan pengalaman belajar yang interaktif.",
      wa: "Halo%2C%20saya%20tertarik%20dengan%20produk%20E-Learning"
    },
    "lms": {
      no: "07",
      title: "Learning Management System",
      tag: "LMS",
      badge: "Edukasi",
      category: "edukasi",
      image: "img/web_lms.png",
      price: "Rp 7.500.000",
      desc: "Sistem manajemen pembelajaran lengkap untuk institusi atau kursus — kelas, materi, quiz, dan laporan.",
      wa: "Halo%2C%20saya%20tertarik%20dengan%20produk%20LMS"
    },
    "website-sekolah": {
      no: "08",
      title: "Website Sekolah",
      tag: "Education Site",
      badge: "Website",
      category: "website",
      image: "img/web_sekolah.png",
      price: "Rp 3.500.000",
      desc: "Website resmi sekolah yang profesional, informatif, dan mudah dikelola oleh admin sekolah.",
      wa: "Halo%2C%20saya%20tertarik%20dengan%20produk%20Website%20Sekolah"
    },
    "website-koperasi": {
      no: "09",
      title: "Website Koperasi",
      tag: "Cooperative",
      badge: "Sistem",
      category: "sistem",
      image: "img/web_koperasi.png",
      price: "Rp 5.800.000",
      desc: "Sistem informasi koperasi digital untuk anggota, simpan-pinjam, dan laporan yang transparan.",
      wa: "Halo%2C%20saya%20tertarik%20dengan%20produk%20Website%20Koperasi"
    },
    "sistem-desa": {
      no: "10",
      title: "Sistem Informasi Desa",
      tag: "Village System",
      badge: "Sistem",
      category: "sistem",
      image: "img/web_sistem_informasi_desa.png",
      price: "Rp 6.200.000",
      desc: "Layanan digital desa yang transparan dan terintegrasi — data warga, surat, dan pelayanan publik.",
      wa: "Halo%2C%20saya%20tertarik%20dengan%20produk%20Sistem%20Informasi%20Desa"
    }
  };

  // Get product id from URL
  const params = new URLSearchParams(window.location.search);
  const id = params.get("id") || "company-profile";
  const product = products[id] || products["company-profile"];

  // Fill the page
  const set = (id, text) => {
    const el = document.getElementById(id);
    if (el) el.textContent = text;
  };

  set("breadcrumbName", product.title);
  set("detailNo", product.no);
  set("detailTag", product.tag);
  set("detailTitle", product.title);
  set("detailDesc", product.desc);
  set("detailPrice", product.price);
  set("detailBadge", product.badge);

  const img = document.getElementById("detailImage");
  if (img) {
    img.src = product.image;
    img.alt = product.title;
  }

  const waUrl = `https://wa.me/6280000000000?text=${product.wa}`;
  const wa1 = document.getElementById("detailWhatsapp");
  const wa2 = document.getElementById("detailWhatsapp2");
  if (wa1) wa1.href = waUrl;
  if (wa2) wa2.href = waUrl;

  document.title = `${product.title} — PT Jagat Digital Indonesia`;

  // Animations
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  if (typeof gsap === "undefined" || reduceMotion) return;

  gsap.registerPlugin(ScrollTrigger);

  gsap.from(".detail-breadcrumb, .detail-meta, .detail-title, .detail-desc, .detail-price-box, .detail-features", {
    y: 36,
    opacity: 0,
    duration: 0.85,
    stagger: 0.08,
    ease: "power3.out",
    delay: 0.1
  });

  gsap.from(".detail-media", {
    x: -40,
    opacity: 0,
    duration: 1,
    ease: "power3.out",
    delay: 0.15
  });

  gsap.from(".detail-extra-card", {
    y: 40,
    opacity: 0,
    duration: 0.75,
    stagger: 0.1,
    ease: "power3.out",
    scrollTrigger: {
      trigger: ".detail-extra",
      start: "top 85%",
      once: true
    }
  });

  gsap.from(".detail-cta", {
    y: 40,
    opacity: 0,
    duration: 0.85,
    ease: "power3.out",
    scrollTrigger: {
      trigger: ".detail-cta",
      start: "top 88%",
      once: true
    }
  });
});
