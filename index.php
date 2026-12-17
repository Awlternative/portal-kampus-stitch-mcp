<?php
require_once __DIR__ . '/data/kampus_data.php';

$pageTitle = 'Beranda — Politeknik Negeri Banjarmasin';
$pageDescription = 'Portal resmi Politeknik Negeri Banjarmasin (Poliban). Jelajahi 22 program studi vokasi D2, D3, dan Sarjana Terapan serta informasi PMB 2026/2027.';
$activePage = 'beranda';
$bodyClass = 'bg-light-surface text-light-on-surface';

$totalSemua = count($programStudi);
$totalUnggulan = count(array_filter($programStudi, fn($p) => !empty($p['unggulan'])));
$totalD4 = count(array_filter($programStudi, fn($p) => $p['jenjang'] === 'D4'));
$totalD3 = count(array_filter($programStudi, fn($p) => $p['jenjang'] === 'D3'));
$totalD2 = count(array_filter($programStudi, fn($p) => $p['jenjang'] === 'D2'));

$activeFilter = $_GET['jenjang'] ?? 'unggulan';
$allowedFilters = ['unggulan', 'D4', 'D3', 'D2', 'semua'];
if (!in_array($activeFilter, $allowedFilters, true)) {
    $activeFilter = 'unggulan';
}

$beritaUtama = null;
$beritaLainnya = [];
foreach ($beritaKampus as $berita) {
    if (!empty($berita['utama']) && $beritaUtama === null) {
        $beritaUtama = $berita;
    } else {
        $beritaLainnya[] = $berita;
    }
}

include __DIR__ . '/components/header.php';
include __DIR__ . '/components/navbar.php';
?>

  <main id="top" class="flex-1">

    <!-- 3. Full-Width Hero Section -->
    <section id="pmb" class="relative bg-deep-navy overflow-hidden">
      <div class="absolute inset-0">
        <img
          src="assets/images/hero_campus.jpg"
          alt="Gedung utama kampus modern Politeknik Negeri Banjarmasin"
          class="w-full h-full object-cover object-center"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-deep-navy via-deep-navy/85 to-deep-navy/45"></div>
      </div>

      <div class="relative z-10 max-w-7xl mx-auto px-gutter-md sm:px-gutter-lg lg:px-gutter-xl pt-section-sm md:pt-section-lg pb-28 md:pb-36">
        <div class="max-w-2xl flex flex-col gap-gutter-lg">
          <div class="inline-flex items-center gap-gutter-sm rounded-full bg-navy-elevated border border-dark-outline-variant px-gutter-md py-1.5 w-fit">
            <span
              data-component-id="badge-dot"
              data-component-type="badge"
              data-component-variant="dot"
              role="status"
              aria-label="Pendaftaran aktif"
              class="inline-block w-2.5 h-2.5 rounded-full bg-warm-gold shrink-0"
            ></span>
            <span class="font-label text-label-sm sm:text-label-md text-pure-white">
              Penerimaan Mahasiswa Baru Tahun Akademik 2026/2027 Dibuka
            </span>
          </div>

          <h1
            data-component-id="typography-display"
            data-component-type="typography"
            data-component-variant="display"
            class="font-display text-display-lg-mobile md:text-display-lg text-pure-white text-balance"
          >
            Membangun Generasi Inovatif &amp; Berdaya Saing Global
          </h1>

          <p
            data-component-id="typography-body"
            data-component-type="typography"
            data-component-variant="body"
            class="font-body text-body-md md:text-body-lg text-dark-on-surface-variant text-pretty max-w-prose"
          >
            Politeknik Negeri Banjarmasin menyelenggarakan pendidikan tinggi vokasi unggul berbasis praktik industri, riset terapan, dan sertifikasi kompetensi untuk mencetak talenta siap berkarya di tingkat nasional maupun global.
          </p>

          <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-sm">
            <a
              href="pmb.php"
              data-component-id="button-with-icon"
              data-component-type="button"
              data-component-variant="with-icon"
              class="inline-flex items-center justify-center gap-gutter-sm rounded-md bg-warm-gold text-on-warm-gold px-gutter-lg py-3.5 font-label text-label-lg shadow-md transition-colors duration-state-change ease-state-change hover:bg-warm-gold-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pure-white focus-visible:ring-offset-2"
            >
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">how_to_reg</span>
              <span>Daftar Sekarang</span>
            </a>

            <a
              href="prodi.php"
              data-component-id="button-secondary"
              data-component-type="button"
              data-component-variant="secondary"
              class="inline-flex items-center justify-center gap-gutter-sm rounded-md bg-navy-surface border border-dark-outline text-pure-white px-gutter-lg py-3.5 font-label text-label-lg shadow-sm transition-colors duration-state-change ease-state-change hover:bg-navy-elevated focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-warm-gold focus-visible:ring-offset-2"
            >
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">school</span>
              <span>Lihat Program Studi</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. Floating 4-Column Excellence Stats Bar -->
    <section aria-label="Statistik keunggulan Politeknik Negeri Banjarmasin" class="relative z-20 -mt-12 md:-mt-16 max-w-7xl mx-auto px-gutter-md sm:px-gutter-lg lg:px-gutter-xl">
      <div class="bg-light-surface rounded-md border border-light-outline-variant shadow-lg p-gutter-lg lg:p-gutter-xl">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg lg:gap-0 lg:divide-x lg:divide-light-outline-variant">
          <?php foreach ($statistikKeunggulan as $index => $stat): ?>
            <?php
              $paddingClass = 'lg:px-gutter-lg';
              if ($index === 0) {
                  $paddingClass = 'lg:pr-gutter-lg';
              } elseif ($index === count($statistikKeunggulan) - 1) {
                  $paddingClass = 'lg:pl-gutter-lg';
              }
            ?>
            <div class="flex items-start gap-gutter-md <?= $paddingClass; ?>">
              <div class="w-12 h-12 rounded-md <?= htmlspecialchars($stat['icon_bg'], ENT_QUOTES, 'UTF-8'); ?> flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-headline-sm" aria-hidden="true"><?= htmlspecialchars($stat['icon'], ENT_QUOTES, 'UTF-8'); ?></span>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <span class="font-headline text-headline-sm text-light-on-surface <?= !empty($stat['tabular']) ? 'tabular-nums' : ''; ?>">
                  <?= htmlspecialchars($stat['judul'], ENT_QUOTES, 'UTF-8'); ?>
                </span>
                <span class="font-body text-body-sm text-light-on-surface-variant">
                  <?= htmlspecialchars($stat['deskripsi'], ENT_QUOTES, 'UTF-8'); ?>
                </span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 5. Program Studi Unggulan (3-Column Grid + Interactive Jenjang Tabs) -->
    <section id="program-studi" class="py-section-sm md:py-section-lg max-w-7xl mx-auto px-gutter-md sm:px-gutter-lg lg:px-gutter-xl">
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-lg mb-gutter-xl">
        <div class="flex flex-col gap-gutter-sm max-w-2xl">
          <span class="font-label text-label-md text-warm-gold-text uppercase tracking-wider">
            Pilihan Pendidikan Vokasi
          </span>
          <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
            Program Studi Unggulan
          </h2>
          <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            Jelajahi program studi terapan yang dirancang bersama mitra industri untuk membekali Anda dengan keahlian teknis dan manajerial siap pakai.
          </p>
        </div>

        <!-- COMPONENT: tabs-horizontal -->
        <div data-component-id="tabs-horizontal" data-component-type="tabs" data-component-variant="horizontal" class="shrink-0 overflow-x-auto">
          <div role="tablist" aria-label="Filter jenjang program studi" class="inline-flex flex-wrap items-center gap-gutter-xs rounded-md bg-light-surface-container-low p-1.5 border border-light-outline-variant">
            <?php
            $tabs = [
                ['key' => 'unggulan', 'label' => "Unggulan ({$totalUnggulan})"],
                ['key' => 'D4', 'label' => "D4 ({$totalD4})"],
                ['key' => 'D3', 'label' => "D3 ({$totalD3})"],
                ['key' => 'D2', 'label' => "D2 ({$totalD2})"],
                ['key' => 'semua', 'label' => "Semua ({$totalSemua})"],
            ];
            foreach ($tabs as $tab):
                $isSelected = ($activeFilter === $tab['key']);
            ?>
              <button
                role="tab"
                type="button"
                id="tab-<?= htmlspecialchars(strtolower($tab['key']), ENT_QUOTES, 'UTF-8'); ?>"
                data-filter="<?= htmlspecialchars($tab['key'], ENT_QUOTES, 'UTF-8'); ?>"
                aria-selected="<?= $isSelected ? 'true' : 'false'; ?>"
                tabindex="<?= $isSelected ? '0' : '-1'; ?>"
                class="rounded-sm px-gutter-md py-2 font-label text-label-md transition-colors duration-state-change <?= $isSelected ? 'bg-light-primary text-light-on-primary' : 'bg-transparent text-light-on-surface-variant hover:bg-light-surface hover:text-light-on-surface'; ?>"
              >
                <span><?= htmlspecialchars($tab['label'], ENT_QUOTES, 'UTF-8'); ?></span>
              </button>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- 3-Column Study Program Cards Grid (Rendered via PHP foreach) -->
      <div id="prodi-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
        <?php foreach ($programStudi as $prodi): ?>
          <?php
            $showCard = ($activeFilter === 'semua')
                || ($activeFilter === 'unggulan' && !empty($prodi['unggulan']))
                || ($activeFilter === $prodi['jenjang']);
            $badgeClass = ($prodi['badge_variant'] === 'status')
                ? 'bg-warm-gold-tint text-on-warm-gold-tint'
                : 'bg-light-primary-container text-light-on-primary-container';
            $badgeId = ($prodi['badge_variant'] === 'status') ? 'badge-status' : 'badge-numeric';
          ?>
          <article
            data-prodi-card
            data-jenjang="<?= htmlspecialchars($prodi['jenjang'], ENT_QUOTES, 'UTF-8'); ?>"
            data-unggulan="<?= !empty($prodi['unggulan']) ? '1' : '0'; ?>"
            data-component-id="card-action"
            data-component-type="card"
            data-component-variant="action"
            <?= $showCard ? '' : 'hidden'; ?>
            class="h-full flex flex-col justify-between rounded-md bg-light-surface border border-light-outline-variant p-gutter-lg shadow-sm transition-shadow duration-state-change ease-state-change hover:shadow-md"
          >
            <div class="flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between gap-gutter-sm">
                <span
                  data-component-id="<?= $badgeId; ?>"
                  data-component-type="badge"
                  data-component-variant="<?= htmlspecialchars($prodi['badge_variant'], ENT_QUOTES, 'UTF-8'); ?>"
                  role="status"
                  class="inline-flex items-center justify-center rounded-full <?= $badgeClass; ?> px-3 py-1 font-label text-label-sm"
                >
                  <span><?= htmlspecialchars($prodi['badge'], ENT_QUOTES, 'UTF-8'); ?></span>
                </span>
                <span class="font-label text-label-sm text-light-outline">
                  Akreditasi <?= htmlspecialchars($prodi['akreditasi'], ENT_QUOTES, 'UTF-8'); ?>
                </span>
              </div>
              <header class="flex flex-col gap-gutter-xs pt-gutter-xs">
                <h3 class="font-title text-title-lg text-light-on-surface">
                  <?= htmlspecialchars($prodi['nama'], ENT_QUOTES, 'UTF-8'); ?>
                </h3>
                <p class="font-body text-body-sm text-light-outline">
                  <?= htmlspecialchars($prodi['jurusan'], ENT_QUOTES, 'UTF-8'); ?>
                </p>
              </header>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                <?= htmlspecialchars($prodi['ringkasan'], ENT_QUOTES, 'UTF-8'); ?>
              </p>
            </div>
            <footer class="pt-gutter-md mt-gutter-md border-t border-light-surface-container-high flex items-center justify-between">
              <a
                href="prodi.php?slug=<?= urlencode($prodi['slug']); ?>"
                class="inline-flex items-center gap-gutter-xs font-label text-label-md text-warm-gold-text hover:text-light-primary transition-colors duration-state-change"
              >
                <span>Detail Prodi</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
              <span class="font-label text-label-sm text-light-outline">
                <?= htmlspecialchars($prodi['gelar'], ENT_QUOTES, 'UTF-8'); ?>
              </span>
            </footer>
          </article>
        <?php endforeach; ?>
      </div>

      <div class="mt-gutter-xl flex justify-center">
        <a
          href="prodi.php"
          class="inline-flex items-center justify-center gap-gutter-sm rounded-md border border-light-outline-variant bg-light-surface px-gutter-lg py-3 font-label text-label-lg text-light-primary shadow-sm transition-colors duration-state-change hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"
        >
          <span>Jelajahi Katalog Lengkap (<?= $totalSemua; ?> Program Studi)</span>
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
      </div>
    </section>

    <!-- 6. Berita & Agenda Kampus (Split Layout: Featured News Left + Upcoming Items Right) -->
    <section id="berita-agenda" class="bg-light-surface-container-low py-section-sm md:py-section-lg border-t border-light-outline-variant">
      <div class="max-w-7xl mx-auto px-gutter-md sm:px-gutter-lg lg:px-gutter-xl">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md mb-gutter-xl">
          <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-warm-gold-text uppercase tracking-wider">
              Kabar Terkini &amp; Kegiatan
            </span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">
              Berita &amp; Agenda Kampus
            </h2>
          </div>
          <a href="#daftar-berita" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-warm-gold-text transition-colors duration-state-change">
            <span>Lihat Semua Berita</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
        </div>

        <div id="daftar-berita" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-stretch">
          <!-- Left: Featured News Card (7 cols) -->
          <?php if ($beritaUtama !== null): ?>
            <div class="lg:col-span-7 flex">
              <article
                id="berita-<?= htmlspecialchars($beritaUtama['id'], ENT_QUOTES, 'UTF-8'); ?>"
                data-component-id="card-elevated"
                data-component-type="card"
                data-component-variant="elevated"
                class="w-full flex flex-col rounded-md bg-light-surface border border-light-outline-variant shadow-sm overflow-hidden"
              >
                <div class="relative h-64 sm:h-72 overflow-hidden">
                  <img
                    src="<?= htmlspecialchars($beritaUtama['gambar'], ENT_QUOTES, 'UTF-8'); ?>"
                    alt="<?= htmlspecialchars($beritaUtama['gambar_alt'], ENT_QUOTES, 'UTF-8'); ?>"
                    class="w-full h-full object-cover"
                  >
                  <div class="absolute top-gutter-md left-gutter-md">
                    <span
                      data-component-id="badge-status"
                      data-component-type="badge"
                      data-component-variant="status"
                      role="status"
                      class="inline-flex items-center justify-center rounded-full bg-deep-navy text-pure-white px-3 py-1 font-label text-label-sm shadow-sm"
                    >
                      <span><?= htmlspecialchars($beritaUtama['badge'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </span>
                  </div>
                </div>
                <div class="p-gutter-lg sm:p-gutter-xl flex-1 flex flex-col justify-between gap-gutter-md">
                  <div class="flex flex-col gap-gutter-sm">
                    <div class="flex flex-wrap items-center gap-gutter-sm text-light-outline font-label text-label-sm">
                      <span class="inline-flex items-center gap-gutter-xs">
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">calendar_today</span>
                        <span><?= htmlspecialchars($beritaUtama['tanggal'], ENT_QUOTES, 'UTF-8'); ?></span>
                      </span>
                      <span aria-hidden="true">•</span>
                      <span><?= htmlspecialchars($beritaUtama['kategori'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-light-on-surface text-balance">
                      <?= htmlspecialchars($beritaUtama['judul'], ENT_QUOTES, 'UTF-8'); ?>
                    </h3>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                      <?= htmlspecialchars($beritaUtama['ringkasan'], ENT_QUOTES, 'UTF-8'); ?>
                    </p>
                  </div>
                  <div>
                    <button
                      type="button"
                      data-news-trigger
                      data-news-title="<?= htmlspecialchars($beritaUtama['judul'], ENT_QUOTES, 'UTF-8'); ?>"
                      data-news-date="<?= htmlspecialchars($beritaUtama['tanggal'], ENT_QUOTES, 'UTF-8'); ?>"
                      data-news-category="<?= htmlspecialchars($beritaUtama['kategori'], ENT_QUOTES, 'UTF-8'); ?>"
                      data-news-location="<?= htmlspecialchars($beritaUtama['lokasi'], ENT_QUOTES, 'UTF-8'); ?>"
                      data-news-summary="<?= htmlspecialchars($beritaUtama['ringkasan'], ENT_QUOTES, 'UTF-8'); ?>"
                      class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-warm-gold-text hover:text-light-primary transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded-sm"
                    >
                      <span>Baca Selengkapnya</span>
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </button>
                  </div>
                </div>
              </article>
            </div>
          <?php endif; ?>

          <!-- Right: Campus News & Agenda Cards (5 cols, rendered via foreach) -->
          <div class="lg:col-span-5 flex flex-col justify-between gap-gutter-md">
            <?php foreach ($beritaLainnya as $item): ?>
              <button
                type="button"
                data-news-trigger
                data-news-title="<?= htmlspecialchars($item['judul'], ENT_QUOTES, 'UTF-8'); ?>"
                data-news-date="<?= htmlspecialchars($item['tanggal'], ENT_QUOTES, 'UTF-8'); ?>"
                data-news-category="<?= htmlspecialchars($item['kategori'], ENT_QUOTES, 'UTF-8'); ?>"
                data-news-location="<?= htmlspecialchars($item['lokasi'], ENT_QUOTES, 'UTF-8'); ?>"
                data-news-summary="<?= htmlspecialchars($item['ringkasan'], ENT_QUOTES, 'UTF-8'); ?>"
                data-component-id="card-interactive"
                data-component-type="card"
                data-component-variant="interactive"
                class="w-full text-left flex-1 flex items-center gap-gutter-md rounded-md bg-light-surface border border-light-outline-variant p-gutter-lg shadow-sm transition-colors duration-state-change ease-state-change hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"
              >
                <div class="w-16 h-16 rounded-md bg-deep-navy text-pure-white flex flex-col items-center justify-center shrink-0">
                  <span class="font-label text-label-sm text-warm-gold uppercase">
                    <?= htmlspecialchars($item['bulan_singkat'], ENT_QUOTES, 'UTF-8'); ?>
                  </span>
                  <span class="font-headline text-headline-sm tabular-nums leading-none">
                    <?= htmlspecialchars($item['tanggal_angka'], ENT_QUOTES, 'UTF-8'); ?>
                  </span>
                </div>
                <div class="flex-1 flex flex-col gap-gutter-xs min-w-0">
                  <span class="font-label text-label-sm text-warm-gold-text">
                    <?= htmlspecialchars($item['kategori'], ENT_QUOTES, 'UTF-8'); ?>
                  </span>
                  <h3 class="font-title text-title-md text-light-on-surface line-clamp-2">
                    <?= htmlspecialchars($item['judul'], ENT_QUOTES, 'UTF-8'); ?>
                  </h3>
                  <p class="font-body text-body-sm text-light-on-surface-variant truncate">
                    <?= htmlspecialchars($item['lokasi'], ENT_QUOTES, 'UTF-8'); ?>
                  </p>
                </div>
                <span class="material-symbols-outlined text-title-lg text-light-outline shrink-0" aria-hidden="true">chevron_right</span>
              </button>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

  </main>

  <!-- News Detail Modal -->
  <div id="news-modal" hidden role="dialog" aria-modal="true" aria-labelledby="news-modal-title" class="fixed inset-0 z-50 flex items-center justify-center p-gutter-md bg-deep-navy/70 backdrop-blur-sm">
    <div class="w-full max-w-xl rounded-md bg-light-surface border border-light-outline-variant shadow-lg p-gutter-xl flex flex-col gap-gutter-md">
      <div class="flex items-start justify-between gap-gutter-md">
        <span id="news-modal-category" class="inline-flex items-center justify-center rounded-full bg-warm-gold-tint text-on-warm-gold-tint px-3 py-1 font-label text-label-sm"></span>
        <button type="button" id="news-modal-close" aria-label="Tutup detail berita" class="inline-flex items-center justify-center w-9 h-9 rounded-md border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>
      <h3 id="news-modal-title" class="font-headline text-headline-sm text-light-on-surface"></h3>
      <div class="flex flex-wrap items-center gap-gutter-md font-body text-body-sm text-light-outline">
        <span id="news-modal-date"></span>
        <span aria-hidden="true">•</span>
        <span id="news-modal-location"></span>
      </div>
      <p id="news-modal-summary" class="font-body text-body-md text-light-on-surface-variant leading-relaxed"></p>
      <div class="pt-gutter-sm border-t border-light-surface-container-high flex justify-end gap-gutter-sm">
        <a href="pmb.php" class="inline-flex items-center justify-center rounded-md bg-warm-gold text-on-warm-gold px-gutter-md py-2 font-label text-label-md hover:bg-warm-gold-hover transition-colors duration-state-change">
          Daftar PMB 2026
        </a>
        <button type="button" id="news-modal-dismiss" class="inline-flex items-center justify-center rounded-md border border-light-outline-variant bg-light-surface px-gutter-md py-2 font-label text-label-md text-light-on-surface hover:bg-light-surface-container-low transition-colors duration-state-change">
          Tutup
        </button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const tabButtons = document.querySelectorAll('[role="tab"][data-filter]');
      const prodiCards = document.querySelectorAll('[data-prodi-card]');

      tabButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
          const filter = btn.getAttribute('data-filter');

          tabButtons.forEach((b) => {
            b.setAttribute('aria-selected', 'false');
            b.setAttribute('tabindex', '-1');
            b.className = 'rounded-sm px-gutter-md py-2 font-label text-label-md transition-colors duration-state-change bg-transparent text-light-on-surface-variant hover:bg-light-surface hover:text-light-on-surface';
          });

          btn.setAttribute('aria-selected', 'true');
          btn.setAttribute('tabindex', '0');
          btn.className = 'rounded-sm px-gutter-md py-2 font-label text-label-md transition-colors duration-state-change bg-light-primary text-light-on-primary';

          prodiCards.forEach((card) => {
            const jenjang = card.getAttribute('data-jenjang');
            const unggulan = card.getAttribute('data-unggulan') === '1';
            const match = filter === 'semua' || (filter === 'unggulan' && unggulan) || jenjang === filter;
            if (match) {
              card.removeAttribute('hidden');
            } else {
              card.setAttribute('hidden', '');
            }
          });
        });
      });

      const modal = document.getElementById('news-modal');
      const modalTitle = document.getElementById('news-modal-title');
      const modalCategory = document.getElementById('news-modal-category');
      const modalDate = document.getElementById('news-modal-date');
      const modalLocation = document.getElementById('news-modal-location');
      const modalSummary = document.getElementById('news-modal-summary');
      const closeBtns = [document.getElementById('news-modal-close'), document.getElementById('news-modal-dismiss')];

      function closeModal() {
        modal.setAttribute('hidden', '');
      }

      document.querySelectorAll('[data-news-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
          modalTitle.textContent = trigger.getAttribute('data-news-title') || '';
          modalCategory.textContent = trigger.getAttribute('data-news-category') || '';
          modalDate.textContent = trigger.getAttribute('data-news-date') || '';
          modalLocation.textContent = trigger.getAttribute('data-news-location') || '';
          modalSummary.textContent = trigger.getAttribute('data-news-summary') || '';
          modal.removeAttribute('hidden');
        });
      });

      closeBtns.forEach((btn) => {
        if (btn) btn.addEventListener('click', closeModal);
      });

      if (modal) {
        modal.addEventListener('click', (e) => {
          if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', (e) => {
          if (e.key === 'Escape' && !modal.hasAttribute('hidden')) closeModal();
        });
      }
    })();
  </script>

<?php include __DIR__ . '/components/footer.php'; ?>
