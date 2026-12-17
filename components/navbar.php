<?php
$activePage = $activePage ?? 'beranda';

$navLinks = [
    ['id' => 'beranda', 'label' => 'Beranda', 'href' => 'index.php'],
    ['id' => 'prodi', 'label' => 'Program Studi', 'href' => 'prodi.php'],
    ['id' => 'pmb', 'label' => 'PMB', 'href' => 'pmb.php'],
    ['id' => 'berita', 'label' => 'Berita', 'href' => 'index.php#berita-agenda'],
    ['id' => 'kontak', 'label' => 'Kontak', 'href' => '#kontak-footer'],
];
?>
  <!-- 1. Top Utility Bar -->
  <div class="bg-deep-navy text-pure-white border-b border-navy-elevated">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-gutter-lg lg:px-gutter-xl min-h-[2.5rem] py-1.5 flex flex-wrap items-center justify-between gap-gutter-sm">
      <div class="flex items-center gap-gutter-sm">
        <span class="material-symbols-outlined text-body-md text-warm-gold shrink-0" aria-hidden="true">verified</span>
        <span class="font-label text-label-sm text-dark-on-surface-variant">
          Portal Resmi Pendidikan Tinggi Vokasi Negeri Kalimantan Selatan
        </span>
      </div>

      <div class="flex items-center gap-gutter-md lg:gap-gutter-lg ml-auto">
        <nav aria-label="Tautan cepat portal akademik" class="hidden sm:flex items-center gap-gutter-md">
          <a href="#siakad" class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-dark-on-surface-variant hover:text-pure-white transition-colors duration-state-change">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">badge</span>
            <span>SIAKAD</span>
          </a>
          <span class="text-navy-elevated" aria-hidden="true">|</span>
          <a href="#elearning" class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-dark-on-surface-variant hover:text-pure-white transition-colors duration-state-change">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">laptop_chromebook</span>
            <span>E-Learning</span>
          </a>
          <span class="text-navy-elevated" aria-hidden="true">|</span>
          <a href="#perpustakaan" class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-dark-on-surface-variant hover:text-pure-white transition-colors duration-state-change">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">local_library</span>
            <span>Perpustakaan</span>
          </a>
        </nav>

        <!-- Language Switcher (ID / EN) -->
        <div class="inline-flex items-center rounded-sm bg-navy-surface border border-navy-elevated p-0.5" role="group" aria-label="Pengubah bahasa">
          <button type="button" data-lang-btn="id" aria-pressed="true" class="px-2 py-0.5 rounded-sm bg-warm-gold text-on-warm-gold font-label text-label-sm transition-colors duration-state-change">ID</button>
          <button type="button" data-lang-btn="en" aria-pressed="false" class="px-2 py-0.5 rounded-sm bg-transparent text-dark-on-surface-variant hover:text-pure-white font-label text-label-sm transition-colors duration-state-change">EN</button>
        </div>
      </div>
    </div>
  </div>

  <!-- 2. Sticky Main Navbar -->
  <header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant shadow-sm">
    <div class="max-w-7xl mx-auto px-gutter-md sm:px-gutter-lg lg:px-gutter-xl h-20 flex items-center justify-between gap-gutter-lg">
      <!-- University Logo -->
      <a href="index.php" class="flex items-center gap-3 shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded-sm">
        <div class="w-11 h-11 rounded-md bg-deep-navy flex items-center justify-center shadow-sm shrink-0">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 2L3 6.5V12.5C3 17.75 6.84 22.64 12 24C17.16 22.64 21 17.75 21 12.5V6.5L12 2Z" stroke="#D97706" stroke-width="1.8" fill="#131B2E"></path>
            <path d="M12 6.5L7 9.2V12.2C7 15.2 9.15 17.95 12 18.8C14.85 17.95 17 15.2 17 12.2V9.2L12 6.5Z" fill="#D97706"></path>
            <circle cx="12" cy="12" r="2" fill="#0F172A"></circle>
          </svg>
        </div>
        <div class="flex flex-col">
          <span class="font-title text-title-md text-light-on-surface leading-tight">
            Politeknik Negeri Banjarmasin
          </span>
          <span class="font-label text-label-sm text-warm-gold-text tracking-wide hidden sm:block">
            UNGGUL • VOKASI • BERDAYA SAING
          </span>
        </div>
      </a>

      <!-- Center Desktop Navigation -->
      <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-gutter-xl">
        <?php foreach ($navLinks as $link): ?>
          <?php $isActive = ($activePage === $link['id']); ?>
          <a
            href="<?= htmlspecialchars($link['href'], ENT_QUOTES, 'UTF-8'); ?>"
            <?= $isActive ? 'aria-current="page"' : ''; ?>
            class="font-label text-label-lg transition-colors duration-state-change <?= $isActive ? 'text-light-primary border-b-2 border-warm-gold py-1' : 'text-light-on-surface-variant hover:text-light-primary'; ?>"
          >
            <?= htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8'); ?>
          </a>
        <?php endforeach; ?>
      </nav>

      <!-- Right CTA & Mobile Menu Toggle -->
      <div class="flex items-center gap-gutter-sm sm:gap-gutter-md shrink-0">
        <a
          href="pmb.php"
          data-component-id="button-primary"
          data-component-type="button"
          data-component-variant="primary"
          class="hidden sm:inline-flex items-center justify-center gap-gutter-sm rounded-md bg-warm-gold text-on-warm-gold px-gutter-lg py-3 font-label text-label-lg shadow-sm transition-colors duration-state-change ease-state-change hover:bg-warm-gold-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 active:opacity-90"
        >
          <span>Daftar PMB</span>
        </a>

        <button
          type="button"
          id="mobile-menu-toggle"
          aria-expanded="false"
          aria-controls="mobile-menu"
          aria-label="Buka menu navigasi"
          data-component-id="button-icon"
          data-component-type="button"
          data-component-variant="icon"
          class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"
        >
          <span id="mobile-menu-icon" class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
        </button>
      </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-menu" hidden class="md:hidden border-t border-light-outline-variant bg-light-surface">
      <nav aria-label="Navigasi seluler" class="max-w-7xl mx-auto px-gutter-md py-gutter-md flex flex-col gap-gutter-xs">
        <?php foreach ($navLinks as $link): ?>
          <?php $isActive = ($activePage === $link['id']); ?>
          <a
            href="<?= htmlspecialchars($link['href'], ENT_QUOTES, 'UTF-8'); ?>"
            <?= $isActive ? 'aria-current="page"' : ''; ?>
            class="px-gutter-md py-2.5 rounded-sm font-label text-label-lg transition-colors duration-state-change <?= $isActive ? 'bg-light-primary-container text-light-on-primary-container' : 'text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-primary'; ?>"
          >
            <?= htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8'); ?>
          </a>
        <?php endforeach; ?>
        <div class="pt-gutter-sm mt-gutter-xs border-t border-light-surface-container-high">
          <a
            href="pmb.php"
            class="w-full inline-flex items-center justify-center gap-gutter-sm rounded-md bg-warm-gold text-on-warm-gold px-gutter-lg py-3 font-label text-label-lg shadow-sm transition-colors duration-state-change ease-state-change hover:bg-warm-gold-hover"
          >
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">how_to_reg</span>
            <span>Daftar PMB</span>
          </a>
        </div>
      </nav>
    </div>
  </header>
