
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Katalog produk digital EL Zard Digital — website, sistem informasi, e-commerce, dan solusi siap pakai.">
  <meta name="theme-color" content="#070b14">
  <title>Produk Digital — EL Zard Digital</title>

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
</head>
<body class="produk-page">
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
    <section class="produk-hero">
      <div class="orb orb-a"></div>
      <div class="orb orb-b"></div>
      <div class="container">
        <div class="produk-hero-content">
          <h1 class="reveal">Semua produk<br><em>siap pakai</em> &amp; siap custom.</h1>
          <p class="reveal">Pilih solusi digital yang sesuai kebutuhanmu. Setiap produk bisa disesuaikan, dikembangkan, dan diluncurkan dengan cepat.</p>
          <div class="produk-filter reveal">
            <button class="filter-btn active" data-filter="all">Semua</button>
            <button class="filter-btn" data-filter="website">Website</button>
            <button class="filter-btn" data-filter="sistem">Sistem</button>
            <button class="filter-btn" data-filter="ecommerce">E-Commerce</button>
            <button class="filter-btn" data-filter="edukasi">Edukasi</button>
          </div>
        </div>
      </div>
    </section>

    <section class="produk-catalog section">
      <div class="container">
        <div class="produk-grid" id="produkGrid">

          <!-- 01 Company Profile -->
          <article class="produk-card reveal" data-category="website">
            <div class="produk-card-media">
              <img src="{{ asset('img/compay_profile.png') }}" alt="Company Profile Website" loading="lazy">
              <div class="produk-card-badge">Website</div>
              <a href="{{ route('produk.detail') }}?id=company-profile" class="produk-card-overlay">
                <span>Lihat detail</span>
                <i class="ri-arrow-up-right-line"></i>
              </a>
            </div>
            <div class="produk-card-body">
              <div class="produk-card-meta">
                <span class="produk-card-no">01</span>
                <span class="produk-card-tag">Profile</span>
              </div>
              <h3>Company Profile</h3>
              <p>Website profil perusahaan profesional untuk membangun kredibilitas brand dan kehadiran digital yang kuat.</p>
              <div class="produk-card-footer">
                <div class="produk-price">
                  <small>Mulai dari</small>
                  <strong>Rp 2.500.000</strong>
                </div>
                <a href="https://wa.me/6280000000000?text=Halo%2C%20saya%20tertarik%20dengan%20produk%20Company%20Profile" class="btn btn-order magnetic" target="_blank" rel="noopener">
                  Pesan Sekarang <i class="ri-whatsapp-line"></i>
                </a>
              </div>
            </div>
          </article>

          <!-- 02 E-Commerce -->
          <article class="produk-card reveal" data-category="ecommerce">
            <div class="produk-card-media">
              <img src="{{ asset('img/e_commerce.png') }}" alt="E-Commerce Website" loading="lazy">
              <div class="produk-card-badge">E-Commerce</div>
              <a href="{{ route('produk.detail') }}?id=e-commerce" class="produk-card-overlay">
                <span>Lihat detail</span>
                <i class="ri-arrow-up-right-line"></i>
              </a>
            </div>
            <div class="produk-card-body">
              <div class="produk-card-meta">
                <span class="produk-card-no">02</span>
                <span class="produk-card-tag">Online Store</span>
              </div>
              <h3>E-Commerce</h3>
              <p>Toko online lengkap dengan katalog produk, keranjang, checkout, dan manajemen pesanan yang rapi.</p>
              <div class="produk-card-footer">
                <div class="produk-price">
                  <small>Mulai dari</small>
                  <strong>Rp 4.500.000</strong>
                </div>
                <a href="https://wa.me/6280000000000?text=Halo%2C%20saya%20tertarik%20dengan%20produk%20E-Commerce" class="btn btn-order magnetic" target="_blank" rel="noopener">
                  Pesan Sekarang <i class="ri-whatsapp-line"></i>
                </a>
              </div>
            </div>
          </article>

          <!-- 03 Toko Online -->
          <article class="produk-card reveal" data-category="ecommerce">
            <div class="produk-card-media">
              <img src="{{ asset('img/toko_online.png') }}" alt="Toko Online" loading="lazy">
              <div class="produk-card-badge">E-Commerce</div>
              <a href="{{ route('produk.detail') }}?id=toko-online" class="produk-card-overlay">
                <span>Lihat detail</span>
                <i class="ri-arrow-up-right-line"></i>
              </a>
            </div>
            <div class="produk-card-body">
              <div class="produk-card-meta">
                <span class="produk-card-no">03</span>
                <span class="produk-card-tag">Marketplace Ready</span>
              </div>
              <h3>Toko Online</h3>
              <p>Solusi toko online ringan dan cepat, cocok untuk UMKM yang ingin mulai berjualan digital.</p>
              <div class="produk-card-footer">
                <div class="produk-price">
                  <small>Mulai dari</small>
                  <strong>Rp 3.200.000</strong>
                </div>
                <a href="https://wa.me/6280000000000?text=Halo%2C%20saya%20tertarik%20dengan%20produk%20Toko%20Online" class="btn btn-order magnetic" target="_blank" rel="noopener">
                  Pesan Sekarang <i class="ri-whatsapp-line"></i>
                </a>
              </div>
            </div>
          </article>

          <!-- 04 Kasir POS -->
          <article class="produk-card reveal" data-category="sistem">
            <div class="produk-card-media">
              <img src="{{ asset('img/kasir_pos.png') }}" alt="Sistem Kasir POS" loading="lazy">
              <div class="produk-card-badge">Sistem</div>
              <a href="{{ route('produk.detail') }}?id=kasir-pos" class="produk-card-overlay">
                <span>Lihat detail</span>
                <i class="ri-arrow-up-right-line"></i>
              </a>
            </div>
            <div class="produk-card-body">
              <div class="produk-card-meta">
                <span class="produk-card-no">04</span>
                <span class="produk-card-tag">Point of Sale</span>
              </div>
              <h3>Kasir POS</h3>
              <p>Sistem kasir modern untuk retail dan resto — stok, transaksi, laporan, dan multi-user dalam satu platform.</p>
              <div class="produk-card-footer">
                <div class="produk-price">
                  <small>Mulai dari</small>
                  <strong>Rp 5.500.000</strong>
                </div>
                <a href="https://wa.me/6280000000000?text=Halo%2C%20saya%20tertarik%20dengan%20produk%20Kasir%20POS" class="btn btn-order magnetic" target="_blank" rel="noopener">
                  Pesan Sekarang <i class="ri-whatsapp-line"></i>
                </a>
              </div>
            </div>
          </article>

          <!-- 05 Website Berita -->
          <article class="produk-card reveal" data-category="website">
            <div class="produk-card-media">
              <img src="{{ asset('img/web_berita.png') }}" alt="Website Berita" loading="lazy">
              <div class="produk-card-badge">Website</div>
              <a href="{{ route('produk.detail') }}?id=website-berita" class="produk-card-overlay">
                <span>Lihat detail</span>
                <i class="ri-arrow-up-right-line"></i>
              </a>
            </div>
            <div class="produk-card-body">
              <div class="produk-card-meta">
                <span class="produk-card-no">05</span>
                <span class="produk-card-tag">Portal Berita</span>
              </div>
              <h3>Website Berita</h3>
              <p>Portal berita responsif dengan manajemen konten, kategori, dan performa loading yang dioptimasi.</p>
              <div class="produk-card-footer">
                <div class="produk-price">
                  <small>Mulai dari</small>
                  <strong>Rp 3.800.000</strong>
                </div>
                <a href="https://wa.me/6280000000000?text=Halo%2C%20saya%20tertarik%20dengan%20produk%20Website%20Berita" class="btn btn-order magnetic" target="_blank" rel="noopener">
                  Pesan Sekarang <i class="ri-whatsapp-line"></i>
                </a>
              </div>
            </div>
          </article>

          <!-- 06 E-Learning -->
          <article class="produk-card reveal" data-category="edukasi">
            <div class="produk-card-media">
              <img src="{{ asset('img/web_e_learning.png') }}" alt="Platform E-Learning" loading="lazy">
              <div class="produk-card-badge">Edukasi</div>
              <a href="{{ route('produk.detail') }}?id=e-learning" class="produk-card-overlay">
                <span>Lihat detail</span>
                <i class="ri-arrow-up-right-line"></i>
              </a>
            </div>
            <div class="produk-card-body">
              <div class="produk-card-meta">
                <span class="produk-card-no">06</span>
                <span class="produk-card-tag">Online Course</span>
              </div>
              <h3>E-Learning</h3>
              <p>Platform pembelajaran online dengan materi, kuis, progress tracking, dan dashboard siswa/guru.</p>
              <div class="produk-card-footer">
                <div class="produk-price">
                  <small>Mulai dari</small>
                  <strong>Rp 6.500.000</strong>
                </div>
                <a href="https://wa.me/6280000000000?text=Halo%2C%20saya%20tertarik%20dengan%20produk%20E-Learning" class="btn btn-order magnetic" target="_blank" rel="noopener">
                  Pesan Sekarang <i class="ri-whatsapp-line"></i>
                </a>
              </div>
            </div>
          </article>

          <!-- 07 LMS -->
          <article class="produk-card reveal" data-category="edukasi">
            <div class="produk-card-media">
              <img src="{{ asset('img/web_lms.png') }}" alt="Learning Management System" loading="lazy">
              <div class="produk-card-badge">Edukasi</div>
              <a href="{{ route('produk.detail') }}?id=lms" class="produk-card-overlay">
                <span>Lihat detail</span>
                <i class="ri-arrow-up-right-line"></i>
              </a>
            </div>
            <div class="produk-card-body">
              <div class="produk-card-meta">
                <span class="produk-card-no">07</span>
                <span class="produk-card-tag">LMS</span>
              </div>
              <h3>Learning Management System</h3>
              <p>LMS lengkap untuk sekolah, kampus, atau lembaga pelatihan dengan manajemen kelas dan penilaian.</p>
              <div class="produk-card-footer">
                <div class="produk-price">
                  <small>Mulai dari</small>
                  <strong>Rp 7.500.000</strong>
                </div>
                <a href="https://wa.me/6280000000000?text=Halo%2C%20saya%20tertarik%20dengan%20produk%20LMS" class="btn btn-order magnetic" target="_blank" rel="noopener">
                  Pesan Sekarang <i class="ri-whatsapp-line"></i>
                </a>
              </div>
            </div>
          </article>

          <!-- 08 Website Sekolah -->
          <article class="produk-card reveal" data-category="website">
            <div class="produk-card-media">
              <img src="{{ asset('img/web_sekolah.png') }}" alt="Website Sekolah" loading="lazy">
              <div class="produk-card-badge">Website</div>
              <a href="{{ route('produk.detail') }}?id=website-sekolah" class="produk-card-overlay">
                <span>Lihat detail</span>
                <i class="ri-arrow-up-right-line"></i>
              </a>
            </div>
            <div class="produk-card-body">
              <div class="produk-card-meta">
                <span class="produk-card-no">08</span>
                <span class="produk-card-tag">Pendidikan</span>
              </div>
              <h3>Website Sekolah</h3>
              <p>Website resmi sekolah dengan profil, berita, galeri, PPDB online, dan informasi akademik.</p>
              <div class="produk-card-footer">
                <div class="produk-price">
                  <small>Mulai dari</small>
                  <strong>Rp 3.500.000</strong>
                </div>
                <a href="https://wa.me/6280000000000?text=Halo%2C%20saya%20tertarik%20dengan%20produk%20Website%20Sekolah" class="btn btn-order magnetic" target="_blank" rel="noopener">
                  Pesan Sekarang <i class="ri-whatsapp-line"></i>
                </a>
              </div>
            </div>
          </article>

          <!-- 09 Website Koperasi -->
          <article class="produk-card reveal" data-category="sistem">
            <div class="produk-card-media">
              <img src="{{ asset('img/web_koperasi.png') }}" alt="Website Koperasi" loading="lazy">
              <div class="produk-card-badge">Sistem</div>
              <a href="{{ route('produk.detail') }}?id=website-koperasi" class="produk-card-overlay">
                <span>Lihat detail</span>
                <i class="ri-arrow-up-right-line"></i>
              </a>
            </div>
            <div class="produk-card-body">
              <div class="produk-card-meta">
                <span class="produk-card-no">09</span>
                <span class="produk-card-tag">Koperasi</span>
              </div>
              <h3>Website Koperasi</h3>
              <p>Sistem informasi koperasi untuk simpan pinjam, anggota, laporan keuangan, dan transparansi data.</p>
              <div class="produk-card-footer">
                <div class="produk-price">
                  <small>Mulai dari</small>
                  <strong>Rp 5.800.000</strong>
                </div>
                <a href="https://wa.me/6280000000000?text=Halo%2C%20saya%20tertarik%20dengan%20produk%20Website%20Koperasi" class="btn btn-order magnetic" target="_blank" rel="noopener">
                  Pesan Sekarang <i class="ri-whatsapp-line"></i>
                </a>
              </div>
            </div>
          </article>

          <!-- 10 Sistem Informasi Desa -->
          <article class="produk-card reveal" data-category="sistem">
            <div class="produk-card-media">
              <img src="{{ asset('img/web_sistem_informasi_desa.png') }}" alt="Sistem Informasi Desa" loading="lazy">
              <div class="produk-card-badge">Sistem</div>
              <a href="{{ route('produk.detail') }}?id=sistem-desa" class="produk-card-overlay">
                <span>Lihat detail</span>
                <i class="ri-arrow-up-right-line"></i>
              </a>
            </div>
            <div class="produk-card-body">
              <div class="produk-card-meta">
                <span class="produk-card-no">10</span>
                <span class="produk-card-tag">Pemerintahan</span>
              </div>
              <h3>Sistem Informasi Desa</h3>
              <p>Platform digital desa untuk layanan surat, data penduduk, berita desa, dan transparansi anggaran.</p>
              <div class="produk-card-footer">
                <div class="produk-price">
                  <small>Mulai dari</small>
                  <strong>Rp 6.200.000</strong>
                </div>
                <a href="https://wa.me/6280000000000?text=Halo%2C%20saya%20tertarik%20dengan%20produk%20Sistem%20Informasi%20Desa" class="btn btn-order magnetic" target="_blank" rel="noopener">
                  Pesan Sekarang <i class="ri-whatsapp-line"></i>
                </a>
              </div>
            </div>
          </article>

        </div>
      </div>
    </section>

    <section class="produk-cta section">
      <div class="container">
        <div class="produk-cta-box reveal">
          <div>
            <span class="section-kicker">BUTUH YANG LEBIH CUSTOM?</span>
            <h2>Ceritakan ide kamu.<br><em>Kami bangun solusinya.</em></h2>
          </div>
          <a href="{{ route('home') }}#contact" class="btn magnetic">Konsultasi Gratis <i class="ri-arrow-up-right-line"></i></a>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container">
      <div class="footer-top">
        <a href="{{ route('home') }}" class="brand"><img src="{{ asset('img/logo.png') }}" alt="EL Zard Digital" class="brand-logo"><span>EL ZARD <b>DIGITAL</b></span></a>
        <p>Building better digital experiences.</p>
        <a href="{{ route('produk.index') }}" class="back-top" aria-label="Kembali ke atas"><i class="ri-arrow-up-line"></i></a>
      </div>
      <div class="footer-bottom">
        <div><span>© 2026 EL Zard Digital.</span><span>All rights reserved.</span></div>
        <div><a href="#home">Home</a><a href="#produk">Produk</a><a href="#layanan">Layanan</a><a href="#joki">Joki Tugas</a><a href="#contact">Contact</a></div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@studio-freight/lenis@1.0.42/dist/lenis.min.js"></script>
  <script src="{{ asset('js/script.js') }}"></script>
  <script src="{{ asset('js/produk.js') }}"></script>
</body>
</html>
