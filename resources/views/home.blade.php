
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="EL Zard Digital — Jasa Pembuatan Website Terpercaya Sejak 2018. Gratis pemanduan, garansi keamanan, 300+ klien aktif di seluruh dunia.">
  <meta name="theme-color" content="#070b14">
  <title>EL Zard Digital — Jasa Pembuatan Website Terpercaya Sejak 2018</title>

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
</head>
<body>
  <div class="noise"></div>
  <div class="scroll-progress"></div>

  <header class="navbar" id="navbar">
    <a href="#home" class="brand" aria-label="EL Zard Digital">
      <img src="{{ asset('img/logo.png') }}" alt="EL Zard Digital" class="brand-logo">
      <span>EL ZARD <b>DIGITAL</b></span>
    </a>

    <nav class="desktop-nav" aria-label="Navigasi utama">
      <a href="#home">Beranda</a>
      <a href="#produk">Produk</a>
      <a href="#layanan">Layanan</a>
      <a href="#mengapa">Mengapa Kami</a>
      <a href="#profil">Profil</a>
      <a href="#contact">Kontak</a>
    </nav>

    <div class="nav-actions">
      <button class="theme-toggle" id="themeToggle" aria-label="Ganti tema">
        <i class="ri-moon-line"></i>
      </button>
      <a class="btn btn-small magnetic" href="#contact">Mulai Sekarang <i class="ri-arrow-up-right-line"></i></a>
      <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">
        <span></span><span></span>
      </button>
    </div>
  </header>

  <div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-inner">
      <div class="mobile-menu-top">
        <span>NAVIGASI</span>
        <button id="menuClose" aria-label="Tutup menu"><i class="ri-close-line"></i></button>
      </div>
      <nav>
        <a href="#home"><span>01</span>Beranda<i class="ri-arrow-right-up-line"></i></a>
        <a href="#produk"><span>02</span>Produk<i class="ri-arrow-right-up-line"></i></a>
        <a href="#layanan"><span>03</span>Layanan<i class="ri-arrow-right-up-line"></i></a>
        <a href="#mengapa"><span>04</span>Mengapa Kami<i class="ri-arrow-right-up-line"></i></a>
        <a href="#profil"><span>05</span>Profil Kami<i class="ri-arrow-right-up-line"></i></a>
        <a href="#contact"><span>06</span>Kontak<i class="ri-arrow-right-up-line"></i></a>
      </nav>
      <div class="mobile-menu-footer">
        <span>Membangun pengalaman digital yang lebih baik.</span>
        <span>© 2026</span>
      </div>
    </div>
  </div>

  <main>
    <!-- HERO -->
    <section class="hero" id="home">
      <div class="hero-grid"></div>
      <div class="orb orb-a"></div>
      <div class="orb orb-b"></div>
      <div class="orb orb-c"></div>
      <div class="hero-beam"></div>
      <div class="hero-particles" id="particles"></div>

      <div class="container hero-content">
        <div class="eyebrow reveal"><span class="eyebrow-dot"></span> Jasa Pembuatan Website Terpercaya</div>

        <h1 class="hero-title">
          <span class="line split-line">Jasa Pembuatan</span>
          <span class="line split-line gradient-text">Website Terpercaya</span>
          <span class="line split-line outline-text">Sejak 2018</span>
        </h1>

        <div class="hero-bottom">
          <p class="hero-copy">
            Gratis pemanduan, garansi keamanan dari hacker, virus &amp; malware.
            Telah dipercaya <strong>300+ klien aktif</strong> di seluruh dunia.
            Berdiri sejak 2018.
          </p>
          <div class="hero-cta">
            <a href="#contact" class="btn magnetic">Mulai Sekarang <i class="ri-arrow-up-right-line"></i></a>
            <a href="#produk" class="btn btn-ghost magnetic">Jelajahi Produk <i class="ri-arrow-down-line"></i></a>
          </div>
        </div>
      </div>

      <div class="hero-float float-card card-one">
        <span class="mini-label">SEJAK 2018</span>
        <strong>300+ Klien Aktif</strong>
        <small>Di seluruh dunia</small>
      </div>
      <div class="hero-float float-card card-two">
        <i class="ri-shield-check-line"></i>
        <span>Garansi Aman</span>
      </div>
    </section>

    <!-- STATS -->
    <section class="stats section">
      <div class="container stats-grid">
        <div class="stat reveal"><strong data-count="300">0</strong><span>Klien Aktif</span></div>
        <div class="stat reveal"><strong data-count="8">0</strong><span>Tahun Pengalaman</span></div>
        <div class="stat reveal"><strong data-count="500">0</strong><span>Project Selesai</span></div>
        <div class="stat reveal"><strong data-count="24">0</strong><span>Support / 7</span></div>
      </div>
    </section>

    <!-- STATEMENT -->
    <section class="statement section">
      <div class="container statement-wrap">
        <span class="section-kicker reveal">/ FILOSOFI KAMI</span>
        <h2 class="statement-title reveal">Transformasi digital <em>dimulai</em> dari ide yang lebih baik.</h2>
        <p class="statement-copy reveal">Kami percaya teknologi terbaik bukan yang paling rumit, melainkan yang membuat segalanya terasa lebih sederhana, cepat, dan bermakna.</p>
      </div>
    </section>

    <!-- PRODUK -->
    <section class="products section" id="produk">
      <div class="container">
        <div class="product-intro">
          <div class="product-heading">
            <span class="section-kicker">/ 01 — PRODUK DIGITAL</span>
            <h2>Produk digital<br><em>dengan sudut pandang yang jelas.</em></h2>
          </div>
          <div class="product-intro-side">
            <p>Jelajahi produk digital yang dirancang dengan struktur rapi, visual kuat, dan pengalaman yang terasa modern.</p>
          </div>
        </div>

        <div class="product-showcase">
          <div class="product-feature">
            <div class="product-image-wrap">
              <img src="{{ asset('img/e_commerce.png') }}" alt="E-Commerce Premium" loading="lazy">
              <div class="image-shade"></div>
              <div class="image-grid"></div>
              <div class="floating-ui ui-one"><span>01</span><b>E-Commerce</b></div>
              <div class="floating-ui ui-two"><i class="ri-arrow-up-right-line"></i><span>Jelajahi</span></div>
            </div>
            <div class="feature-info">
              <div>
                <span class="product-number">01 / 10</span>
                <h3>E-Commerce</h3>
                <p>Toko online lengkap dengan katalog, checkout, dan manajemen pesanan yang rapi serta modern.</p>
              </div>
              <a href="{{ route('produk.index') }}" class="product-link"><span>Lihat detail</span><i class="ri-arrow-up-right-line"></i></a>
            </div>
          </div>

          <div class="product-stack">
            <article class="product-tile" data-product="1">
              <div class="tile-image">
                <img src="{{ asset('img/compay_profile.png') }}" alt="Company Profile" loading="lazy">
                <span class="tile-overlay"></span>
              </div>
              <div class="tile-info"><span>02</span><div><h3>Company Profile</h3><p>Profil perusahaan yang membangun kredibilitas brand.</p></div><i class="ri-arrow-up-right-line"></i></div>
            </article>

            <article class="product-tile" data-product="2">
              <div class="tile-image">
                <img src="{{ asset('img/web_e_learning.png') }}" alt="E-Learning" loading="lazy">
                <span class="tile-overlay"></span>
              </div>
              <div class="tile-info"><span>03</span><div><h3>E-Learning</h3><p>Platform pembelajaran online dengan tracking progress.</p></div><i class="ri-arrow-up-right-line"></i></div>
            </article>

            <article class="product-tile" data-product="3">
              <div class="tile-image">
                <img src="{{ asset('img/web_sistem_informasi_desa.png') }}" alt="Sistem Informasi Desa" loading="lazy">
                <span class="tile-overlay"></span>
              </div>
              <div class="tile-info"><span>04</span><div><h3>Sistem Info Desa</h3><p>Layanan digital desa yang transparan dan terintegrasi.</p></div><i class="ri-arrow-up-right-line"></i></div>
            </article>

            <article class="product-tile" data-product="4">
              <div class="tile-image">
                <img src="{{ asset('img/kasir_pos.png') }}" alt="Kasir POS" loading="lazy">
                <span class="tile-overlay"></span>
              </div>
              <div class="tile-info"><span>05</span><div><h3>Kasir POS</h3><p>Sistem kasir modern untuk retail &amp; resto.</p></div><i class="ri-arrow-up-right-line"></i></div>
            </article>

            <article class="product-tile" data-product="5">
              <div class="tile-image">
                <img src="{{ asset('img/web_sekolah.png') }}" alt="Website Sekolah" loading="lazy">
                <span class="tile-overlay"></span>
              </div>
              <div class="tile-info"><span>06</span><div><h3>Website Sekolah</h3><p>Portal resmi sekolah dengan PPDB online.</p></div><i class="ri-arrow-up-right-line"></i></div>
            </article>
          </div>
        </div>

        <div class="product-cta-row reveal">
          <a href="{{ route('produk.index') }}" class="btn magnetic">Lihat Semua Produk Digital <i class="ri-arrow-right-up-line"></i></a>
        </div>
      </div>
    </section>

    <!-- LAYANAN -->
    <section class="services section" id="layanan">
      <div class="container">
        <div class="section-head reveal">
          <div>
            <span class="section-kicker">/ 02 — LAYANAN</span>
            <h2>Solusi digital<br><em>untuk berbagai kebutuhan.</em></h2>
          </div>
        </div>

        <div class="service-layout">
          <div class="service-list">
            <button class="service-item active" data-service="web"><span>01</span><b>Pengembangan Web</b><i class="ri-arrow-right-up-line"></i></button>
            <button class="service-item" data-service="ui"><span>02</span><b>Desain UI/UX</b><i class="ri-arrow-right-up-line"></i></button>
            <button class="service-item" data-service="mobile"><span>03</span><b>Pengembangan Mobile</b><i class="ri-arrow-right-up-line"></i></button>
            <button class="service-item" data-service="system"><span>04</span><b>Pengembangan Sistem</b><i class="ri-arrow-right-up-line"></i></button>
            <button class="service-item" data-service="backend"><span>05</span><b>Database & Backend</b><i class="ri-arrow-right-up-line"></i></button>
            <button class="service-item" data-service="api"><span>06</span><b>Pengembangan API</b><i class="ri-arrow-right-up-line"></i></button>
            <button class="service-item" data-service="consult"><span>07</span><b>Konsultasi Digital</b><i class="ri-arrow-right-up-line"></i></button>
          </div>
          <div class="service-preview">
            <div class="service-orb"></div>
            <div class="service-orb service-orb-2"></div>

            <div class="service-photo-area">
              <div class="service-photo-ring">
                <div class="service-photo-inner">
                  <img src="{{ asset('img/orang1.png') }}" alt="Ahli profesional" id="servicePhoto" class="service-photo">
                </div>
              </div>
              <div class="service-photo-badge">
                <i class="ri-verified-badge-fill"></i>
                <span>Ahli</span>
              </div>
            </div>

            <div class="service-content">
              <div class="service-content-top">
                <div class="service-icon" id="serviceIcon"><i class="ri-code-box-line"></i></div>
                <span id="serviceNumber">01</span>
              </div>
              <h3 id="serviceTitle">Pengembangan Web</h3>
              <p id="serviceDesc">Website cepat, responsif, scalable, dan dirancang dengan perhatian pada detail visual serta pengalaman pengguna.</p>
              <div class="service-tags" id="serviceTags"><span>HTML</span><span>CSS</span><span>JavaScript</span><span>Laravel</span></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- MENGAPA KAMI -->
    <section class="why section" id="mengapa">
      <div class="container">
        <div class="section-head reveal">
          <div>
            <span class="section-kicker">/ 03 — MENGAPA KAMI</span>
            <h2>Alasan mengapa<br><em>ratusan klien mempercayai kami.</em></h2>
          </div>
          <p>Kami tidak hanya membuat website, kami membangun kepercayaan jangka panjang dengan keamanan, dukungan, dan hasil yang profesional.</p>
        </div>

        <div class="why-grid why-grid-6">
          <article class="why-card reveal">
            <span>01</span>
            <i class="ri-user-star-line"></i>
            <h3>300+ Klien Aktif</h3>
            <p>Mempunyai lebih dari 300 klien aktif di seluruh dunia yang terus menggunakan layanan kami.</p>
          </article>
          <article class="why-card reveal">
            <span>02</span>
            <i class="ri-calendar-check-line"></i>
            <h3>Pengalaman 6+ Tahun</h3>
            <p>Berpengalaman lebih dari 6 tahun (sejak 2018) dalam pembuatan website profesional.</p>
          </article>
          <article class="why-card reveal">
            <span>03</span>
            <i class="ri-shield-check-line"></i>
            <h3>Garansi Keamanan</h3>
            <p>Garansi dari hacker, virus, dan malware. Jaminan keamanan website Anda setiap saat.</p>
          </article>
          <article class="why-card reveal">
            <span>04</span>
            <i class="ri-customer-service-2-line"></i>
            <h3>Gratis Pemanduan</h3>
            <p>Gratis support tanya-jawab / pemanduan jika kurang jelas dalam mengedit website.</p>
          </article>
          <article class="why-card reveal">
            <span>05</span>
            <i class="ri-price-tag-3-line"></i>
            <h3>Harga Terjangkau</h3>
            <p>Harga website terjangkau dengan kualitas profesional yang tidak diragukan.</p>
          </article>
          <article class="why-card reveal">
            <span>06</span>
            <i class="ri-building-2-line"></i>
            <h3>Dipercaya Lembaga Besar</h3>
            <p>Dipercaya militer, pemerintahan, pejabat, universitas, sekolah, perusahaan, CV, hotel berbintang, dan organisasi politik.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- PROFIL KAMI -->
    <section class="profil section" id="profil">
      <div class="container">
        <div class="profil-grid">
          <div class="profil-content reveal">
            <span class="section-kicker">/ 04 — PROFIL KAMI</span>
            <h2>Tentang<br><em>EL Zard Digital</em></h2>
            <p>
              EL Zard Digital adalah perusahaan yang telah berpengalaman sejak 2018 dalam menyediakan layanan pembuatan website profesional. Kami berkomitmen untuk memberikan solusi digital berkualitas tinggi dengan fokus pada kebutuhan klien.
            </p>
            <p>
              Tim kami terdiri dari para ahli di bidang desain, pengembangan, dan pemasaran digital, yang siap membantu bisnis Anda tumbuh dan berkembang di era digital.
            </p>
            <div class="profil-highlights">
              <div class="ph-item">
                <i class="ri-verified-badge-fill"></i>
                <div>
                  <strong>Berdiri Sejak 2018</strong>
                  <span>Lebih dari 6 tahun pengalaman</span>
                </div>
              </div>
              <div class="ph-item">
                <i class="ri-global-line"></i>
                <div>
                  <strong>300+ Klien Aktif</strong>
                  <span>Di seluruh dunia</span>
                </div>
              </div>
              <div class="ph-item">
                <i class="ri-shield-star-line"></i>
                <div>
                  <strong>Garansi Keamanan</strong>
                  <span>Anti hacker, virus &amp; malware</span>
                </div>
              </div>
            </div>
          </div>
          <div class="profil-visual reveal">
            <div class="profil-card">
              <div class="profil-card-glow"></div>
              <i class="ri-building-4-line"></i>
              <h3>EL Zard Digital</h3>
              <p>Solusi digital modern untuk bisnis, pendidikan, dan kebutuhan personal.</p>
              <div class="profil-stats-mini">
                <div><strong>2018</strong><span>Berdiri</span></div>
                <div><strong>300+</strong><span>Klien</span></div>
                <div><strong>500+</strong><span>Project</span></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- JOKI / BANTUAN PROJECT -->
    <section class="joki section" id="joki">
      <div class="joki-bg"></div>
      <div class="container">
        <div class="joki-shell reveal">
          <div class="code-float code-a">const masaDepan = await bangun(ide);</div>
          <div class="code-float code-b">npm run deploy</div>
          <div class="code-float code-c">&lt;PengalamanDigital /&gt;</div>

          <div class="joki-copy">
            <span class="section-kicker">/ 05 — BANTUAN PROJECT</span>
            <h2>Deadline semakin <em>dekat?</em></h2>
            <p>Serahkan bagian teknisnya kepada kami. Bantuan project profesional untuk membantu tugas, portfolio, dan kebutuhan digital Anda.</p>
            <a href="#contact" class="btn magnetic">Konsultasikan Tugasmu <i class="ri-arrow-up-right-line"></i></a>
          </div>

          <div class="terminal">
            <div class="terminal-top"><span></span><span></span><span></span><small>el-zard-digital / project</small></div>
            <div class="terminal-body">
              <p><b>01</b> &nbsp; menyiapkan workspace...</p>
              <p><b>02</b> &nbsp; menganalisis kebutuhan<span class="dots">...</span></p>
              <p><b>03</b> &nbsp; membangun pengalaman<span class="cursor"></span></p>
              <div class="terminal-result"><i class="ri-checkbox-circle-fill"></i> project siap</div>
            </div>
          </div>
        </div>

        <div class="tech-list reveal">
          <span>HTML</span><span>CSS</span><span>JavaScript</span><span>PHP</span><span>Laravel</span><span>MySQL</span><span>Python</span><span>Dokumentasi</span><span>Presentasi</span>
        </div>
      </div>
    </section>

    <!-- PROCESS -->
    <section class="process section">
      <div class="container">
        <div class="section-head reveal">
          <div><span class="section-kicker">/ 06 — PROSES KERJA</span><h2>Bagaimana kami<br><em>bekerja.</em></h2></div>
        </div>
        <div class="timeline">
          <div class="timeline-line"><span></span></div>
          <div class="process-step reveal"><span class="step-no">01</span><div><h3>Konsultasi</h3><p>Mendengarkan tujuan, kebutuhan, dan konteks project.</p></div></div>
          <div class="process-step reveal"><span class="step-no">02</span><div><h3>Analisis</h3><p>Menerjemahkan ide menjadi struktur dan prioritas yang jelas.</p></div></div>
          <div class="process-step reveal"><span class="step-no">03</span><div><h3>Desain</h3><p>Merancang visual, interaksi, dan pengalaman yang sesuai.</p></div></div>
          <div class="process-step reveal"><span class="step-no">04</span><div><h3>Pengembangan</h3><p>Membangun produk dengan kode yang rapi dan mudah dikembangkan.</p></div></div>
          <div class="process-step reveal"><span class="step-no">05</span><div><h3>Pengujian</h3><p>Memastikan fungsi, responsif, dan detail berjalan baik.</p></div></div>
          <div class="process-step reveal"><span class="step-no">06</span><div><h3>Peluncuran</h3><p>Produk siap digunakan dan dikembangkan lebih lanjut.</p></div></div>
        </div>
      </div>
    </section>

    <!-- KONTAK -->
    <section class="contact section" id="contact">
      <div class="contact-glow"></div>
      <div class="container">
        <div class="contact-grid">
          <div class="contact-intro reveal">
            <span class="section-kicker">/ 07 — KONTAK</span>
            <h2>Punya<br><em>Ide Besar?</em></h2>
            <p>Mari kita wujudkan bersama menjadi pengalaman digital yang benar-benar berarti.</p>
            <div class="contact-links">
              <a href="mailto:muhammadlabib895@gmail.com"><span>Email</span><b>muhammadlabib895@gmail.com</b><i class="ri-arrow-up-right-line"></i></a>
              <a href="https://wa.me/628381882551" target="_blank" rel="noopener"><span>WhatsApp</span><b>+62 838 1882 551</b><i class="ri-arrow-up-right-line"></i></a>
              <a href="https://www.instagram.com/bibzz_0" aria-label="Instagram"><span>Instagram</span><b>BIBzz_0</b><i class="ri-arrow-up-right-line"></i></a>
              <a href="https://github.com/BIBzzDev" aria-label="GitHub"><span>GitHub</span><b>BIBzzDev</b><i class="ri-arrow-up-right-line"></i></a>
            </div>
          </div>

          <form class="contact-form reveal" id="contactForm" method="POST" action="{{ route('contact.store') }}">
            @csrf
            @if (session('success'))<p class="form-note" style="color:var(--accent)">{{ session('success') }}</p>@endif
            @if ($errors->any())<p class="form-note" style="color:#ff7777">{{ $errors->first() }}</p>@endif
            <div class="field"><input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder=" "><label for="name">Nama lengkap</label></div>
            <div class="field"><input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder=" "><label for="email">Alamat email</label></div>
            <div class="field"><input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder=" "><label for="phone">Nomor WhatsApp</label></div>
            <div class="field">
              <select id="need" name="need" required>
                <option value="" selected disabled></option>
                <option>Website Premium</option>
                <option>Pengembangan Sistem</option>
                <option>Bantuan Project / Tugas</option>
                <option>Desain UI/UX</option>
                <option>API / Backend</option>
                <option>Konsultasi</option>
              </select>
              <label for="need">Kebutuhan</label>
            </div>
            <div class="field field-textarea"><textarea id="message" name="message" required placeholder=" "></textarea><label for="message">Ceritakan project Anda</label></div>
            <button class="btn submit-btn magnetic" type="submit">Kirim Pesan <i class="ri-arrow-up-right-line"></i></button>
            <p class="form-note" id="formNote">Pesan Anda akan tersimpan dan dapat ditindaklanjuti oleh tim kami.</p>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container">
      <div class="footer-top">
        <a href="#home" class="brand"><img src="{{ asset('img/logo.png') }}" alt="EL Zard Digital" class="brand-logo"><span>EL ZARD <b>DIGITAL</b></span></a>
        <p>Membangun pengalaman digital yang lebih baik sejak 2018.</p>
        <a href="#home" class="back-top" aria-label="Kembali ke atas"><i class="ri-arrow-up-line"></i></a>
      </div>
      <div class="footer-bottom">
        <div><span>© 2026 EL Zard Digital.</span><span>Hak cipta dilindungi.</span></div>
        <div>
          <a href="#home">Beranda</a>
          <a href="#produk">Produk</a>
          <a href="#layanan">Layanan</a>
          <a href="#mengapa">Mengapa Kami</a>
          <a href="#contact">Kontak</a>
        </div>
      </div>
    </div>
  </footer>

  <canvas class="cursor-trail" id="cursorTrail" aria-hidden="true"></canvas>
  <div class="cursor-dot" id="cursorDot"></div>
  <div class="cursor-ring" id="cursorRing"></div>

  <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/lenis@1.3.11/dist/lenis.min.js"></script>
  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
