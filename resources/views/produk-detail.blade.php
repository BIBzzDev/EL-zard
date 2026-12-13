
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Detail produk digital EL Zard Digital — fitur lengkap, harga, dan keunggulan paket.">
  <meta name="theme-color" content="#070b14">
  <title>Detail Produk — EL Zard Digital</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css" rel="stylesheet">

  <script>
    (() => {
      try {
        const saved = localStorage.getItem("digital-indonesia-theme");
        const systemDark = window.matchMedia("(prefers-color-scheme: dark)").matches;
        document.documentElement.dataset.theme = saved || (systemDark ? "dark" : "light");
      } catch (_) {}
    })();
  </script>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/produk.css') }}">
  <link rel="stylesheet" href="{{ asset('css/produk-detail.css') }}">
</head>
<body class="produk-page detail-page">
  <div class="noise"></div>
  <div class="scroll-progress"></div>

  <header class="navbar" id="navbar">
    <a href="{{ route('home') }}" class="brand" aria-label="EL Zard Digital">
      <img src="{{ asset('img/logo.png') }}" alt="EL Zard Digital" class="brand-logo">
      <span>EL ZARD <b>DIGITAL</b></span>
    </a>

    <nav class="desktop-nav" aria-label="Navigasi utama">
      <a href="{{ route('home') }}#home">Home</a>
      <a href="{{ route('home') }}#produk">Produk</a>
      <a href="{{ route('home') }}#layanan">Layanan</a>
      <a href="{{ route('home') }}#joki">Joki Tugas</a>
      <a href="{{ route('home') }}#contact">Contact</a>
    </nav>

    <div class="nav-actions">
      <button class="theme-toggle" id="themeToggle" aria-label="Ganti tema">
        <i class="ri-moon-line"></i>
      </button>
      <a class="btn btn-small magnetic" href="{{ route('home') }}#contact">Mulai Sekarang <i class="ri-arrow-up-right-line"></i></a>
      <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">
        <span></span><span></span>
      </button>
    </div>
  </header>

  <div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-inner">
      <div class="mobile-menu-top">
        <span>NAVIGATION</span>
        <button id="menuClose" aria-label="Tutup menu"><i class="ri-close-line"></i></button>
      </div>
      <nav>
        <a href="{{ route('home') }}#home"><span>01</span>Home<i class="ri-arrow-right-up-line"></i></a>
        <a href="{{ route('home') }}#produk"><span>02</span>Produk<i class="ri-arrow-right-up-line"></i></a>
        <a href="{{ route('home') }}#layanan"><span>03</span>Layanan<i class="ri-arrow-right-up-line"></i></a>
        <a href="{{ route('home') }}#joki"><span>04</span>Joki Tugas<i class="ri-arrow-right-up-line"></i></a>
        <a href="{{ route('home') }}#contact"><span>05</span>Contact<i class="ri-arrow-right-up-line"></i></a>
      </nav>
      <div class="mobile-menu-footer">
        <span>Building better digital experiences.</span>
        <span>© 2026</span>
      </div>
    </div>
  </div>

  <main>
    <section class="detail-hero">
      <div class="orb orb-a"></div>
      <div class="orb orb-b"></div>
      <div class="container">
        <div class="detail-breadcrumb reveal">
          <span id="breadcrumbName">Detail</span>
        </div>
      </div>
    </section>

    <section class="detail-main section">
      <div class="container">
        <div class="detail-grid">
          <!-- Left: Image -->
          <div class="detail-media reveal">
            <div class="detail-media-frame">
              <img id="detailImage" src="{{ asset('img/compay_profile.png') }}" alt="Product preview">
              <div class="detail-media-badge" id="detailBadge">Website</div>
            </div>
            <div class="detail-media-glow"></div>
          </div>

          <!-- Right: Info -->
          <div class="detail-info">
            <div class="detail-meta reveal">
              <span class="detail-no" id="detailNo">01</span>
              <span class="detail-tag" id="detailTag">Profile</span>
            </div>
            <h1 class="detail-title reveal" id="detailTitle">Company Profile</h1>
            <p class="detail-desc reveal" id="detailDesc">Website profil perusahaan profesional untuk membangun kredibilitas brand dan kehadiran digital yang kuat.</p>

            <div class="detail-price-box reveal">
              <div>
                <small>Mulai dari</small>
                <strong id="detailPrice">Rp 2.500.000</strong>
              </div>
              <a id="detailWhatsapp" href="https://wa.me/6280000000000" class="btn magnetic" target="_blank" rel="noopener">
                Pesan Sekarang <i class="ri-whatsapp-line"></i>
              </a>
            </div>

            <div class="detail-features reveal">
              <h3>Yang Kamu Dapatkan</h3>
              <ul class="feature-list" id="featureList">
                <li><i class="ri-checkbox-circle-fill"></i><span>Gratis Domain 1 Tahun</span></li>
                <li><i class="ri-checkbox-circle-fill"></i><span>Hosting 150MB</span></li>
                <li><i class="ri-checkbox-circle-fill"></i><span>Bandwidth 17GB / Bulan</span></li>
                <li><i class="ri-checkbox-circle-fill"></i><span>Panduan Edit Web</span></li>
                <li><i class="ri-checkbox-circle-fill"></i><span>Garansi Error 6 Bulan</span></li>
                <li><i class="ri-checkbox-circle-fill"></i><span>Gratis Tanya Jawab &amp; Pendampingan</span></li>
                <li><i class="ri-checkbox-circle-fill"></i><span>Perpanjangan Domain: Rp 150.000</span></li>
                <li><i class="ri-checkbox-circle-fill"></i><span>Maintenance Setiap 3 Bulan</span></li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Extra description / why this product -->
        <div class="detail-extra reveal">
          <div class="detail-extra-card">
            <div class="extra-icon"><i class="ri-flashlight-line"></i></div>
            <h4>Siap Pakai &amp; Custom</h4>
            <p>Produk sudah siap digunakan, sekaligus bisa disesuaikan penuh dengan kebutuhan brand dan alur bisnis kamu.</p>
          </div>
          <div class="detail-extra-card">
            <div class="extra-icon"><i class="ri-shield-check-line"></i></div>
            <h4>Garansi &amp; Support</h4>
            <p>Garansi error 6 bulan + pendampingan tanya-jawab agar kamu tidak sendirian setelah website live.</p>
          </div>
          <div class="detail-extra-card">
            <div class="extra-icon"><i class="ri-rocket-line"></i></div>
            <h4>Cepat Launch</h4>
            <p>Proses dari konsultasi, revisi, hingga live dilakukan dengan alur yang rapi dan timeline yang jelas.</p>
          </div>
        </div>

        <div class="detail-cta reveal">
          <div>
            <h3>Mau diskusikan custom kebutuhanmu?</h3>
            <p>Ceritakan ide atau requirement-mu. Kami bantu susun solusi yang paling pas.</p>
          </div>
          <div class="detail-cta-actions">
            <a href="{{ route('produk.index') }}" class="btn btn-ghost magnetic"><i class="ri-arrow-left-line"></i> Kembali ke Katalog</a>
            <a id="detailWhatsapp2" href="https://wa.me/6280000000000" class="btn magnetic" target="_blank" rel="noopener">
              Chat WhatsApp <i class="ri-whatsapp-line"></i>
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container">
      <div class="footer-top">
        <a href="{{ route('home') }}" class="brand">
          <img src="{{ asset('img/logo.png') }}" alt="EL Zard Digital" class="brand-logo">
          <span>EL ZARD <b>DIGITAL</b></span>
        </a>
        <p>Building better digital experiences for Indonesia.</p>
        <a href="#top" class="back-top" aria-label="Kembali ke atas"><i class="ri-arrow-up-line"></i></a>
      </div>
      <div class="footer-bottom">
        <span>© 2026 EL Zard Digital. All rights reserved.</span>
        <div>
          <a href="{{ route('home') }}#home">Home</a>
          <a href="{{ route('home') }}#produk">Produk</a>
          <a href="{{ route('home') }}#layanan">Layanan</a>
          <a href="{{ route('home') }}#contact">Contact</a>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@studio-freight/lenis@1.0.42/bundled/lenis.min.js"></script>
  <script src="{{ asset('js/script.js') }}"></script>
  <script src="{{ asset('js/produk-detail.js') }}"></script>
</body>
</html>
