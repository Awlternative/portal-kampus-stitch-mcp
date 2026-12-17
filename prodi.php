<?php
require_once __DIR__ . '/data/kampus_data.php';

$activePage = 'prodi';
$bodyClass = 'bg-light-surface-container-low text-light-on-surface';

$selectedSlug = trim($_GET['slug'] ?? '');
$selectedProdi = null;

if ($selectedSlug !== '') {
    foreach ($programStudi as $prodi) {
        if ($prodi['slug'] === $selectedSlug) {
            $selectedProdi = $prodi;
            break;
        }
    }
}

$filterJenjang = $_GET['jenjang'] ?? 'semua';
$filterJurusan = $_GET['jurusan'] ?? 'semua';
$searchQuery = trim($_GET['q'] ?? '');

$daftarJurusan = array_values(array_unique(array_column($programStudi, 'jurusan')));
sort($daftarJurusan);

$filteredProdi = array_values(array_filter($programStudi, function ($prodi) use ($filterJenjang, $filterJurusan, $searchQuery) {
    if ($filterJenjang !== 'semua' && $prodi['jenjang'] !== $filterJenjang) {
        return false;
    }
    if ($filterJurusan !== 'semua' && $prodi['jurusan'] !== $filterJurusan) {
        return false;
    }
    if ($searchQuery !== '') {
        $haystack = strtolower($prodi['nama'] . ' ' . $prodi['jurusan'] . ' ' . $prodi['ringkasan']);
        if (strpos($haystack, strtolower($searchQuery)) === false) {
            return false;
        }
    }
    return true;
}));

$relatedProdi = [];
if ($selectedProdi !== null) {
    foreach ($programStudi as $prodi) {
        if ($prodi['slug'] !== $selectedProdi['slug'] && $prodi['jurusan'] === $selectedProdi['jurusan']) {
            $relatedProdi[] = $prodi;
        }
    }
    if (count($relatedProdi) === 0) {
        foreach ($programStudi as $prodi) {
            if ($prodi['slug'] !== $selectedProdi['slug']) {
                $relatedProdi[] = $prodi;
                if (count($relatedProdi) >= 3) {
                    break;
                }
            }
        }
    }
}

$pageTitle = $selectedProdi !== null
    ? $selectedProdi['jenjang'] . ' ' . $selectedProdi['nama'] . ' — Politeknik Negeri Banjarmasin'
    : 'Program Studi — Politeknik Negeri Banjarmasin';
$pageDescription = $selectedProdi !== null
    ? $selectedProdi['ringkasan']
    : 'Katalog lengkap 22 program studi vokasi jenjang D2, D3, dan Sarjana Terapan (D4) di Politeknik Negeri Banjarmasin.';

include __DIR__ . '/components/header.php';
include __DIR__ . '/components/navbar.php';
?>

  <main class="flex-1">

    <!-- Page Header -->
    <section class="bg-deep-navy text-pure-white py-section-sm border-b border-navy-elevated">
      <div class="max-w-7xl mx-auto px-gutter-md sm:px-gutter-lg lg:px-gutter-xl flex flex-col gap-gutter-md">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-label text-label-sm text-dark-on-surface-variant">
          <a href="index.php" class="hover:text-pure-white transition-colors duration-state-change">Beranda</a>
          <span class="material-symbols-outlined text-body-sm" aria-hidden="true">chevron_right</span>
          <?php if ($selectedProdi !== null): ?>
            <a href="prodi.php" class="hover:text-pure-white transition-colors duration-state-change">Program Studi</a>
            <span class="material-symbols-outlined text-body-sm" aria-hidden="true">chevron_right</span>
            <span class="text-warm-gold"><?= htmlspecialchars($selectedProdi['nama'], ENT_QUOTES, 'UTF-8'); ?></span>
          <?php else: ?>
            <span class="text-warm-gold">Katalog Program Studi</span>
          <?php endif; ?>
        </nav>

        <div class="flex flex-col gap-gutter-sm max-w-3xl">
          <?php if ($selectedProdi !== null): ?>
            <div class="flex flex-wrap items-center gap-gutter-sm">
              <span class="inline-flex items-center justify-center rounded-full bg-warm-gold text-on-warm-gold px-3 py-1 font-label text-label-sm">
                <?= htmlspecialchars($selectedProdi['badge'], ENT_QUOTES, 'UTF-8'); ?>
              </span>
              <span class="inline-flex items-center justify-center rounded-full bg-navy-elevated text-pure-white border border-dark-outline-variant px-3 py-1 font-label text-label-sm">
                Akreditasi <?= htmlspecialchars($selectedProdi['akreditasi'], ENT_QUOTES, 'UTF-8'); ?>
              </span>
            </div>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-pure-white text-balance">
              <?= htmlspecialchars($selectedProdi['nama'], ENT_QUOTES, 'UTF-8'); ?>
            </h1>
            <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">
              <?= htmlspecialchars($selectedProdi['jurusan'], ENT_QUOTES, 'UTF-8'); ?> — Politeknik Negeri Banjarmasin
            </p>
          <?php else: ?>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-pure-white text-balance">
              Direktori Program Studi Vokasi
            </h1>
            <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">
              Temukan <?= count($programStudi); ?> program studi terapan jenjang Diploma 2 (D2), Diploma 3 (D3), dan Sarjana Terapan (D4) yang terhubung langsung dengan kebutuhan dunia usaha dan dunia industri.
            </p>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <?php if ($selectedProdi !== null): ?>
      <!-- Detail Program Studi View -->
      <section class="py-section-sm md:py-section-lg max-w-7xl mx-auto px-gutter-md sm:px-gutter-lg lg:px-gutter-xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

          <!-- Main Content (8 cols) -->
          <div class="lg:col-span-8 flex flex-col gap-gutter-xl">
            <div class="rounded-md bg-light-surface border border-light-outline-variant shadow-sm p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-md">
              <h2 class="font-title text-title-lg text-light-on-surface">Profil Program Studi</h2>
              <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                <?= htmlspecialchars($selectedProdi['ringkasan'], ENT_QUOTES, 'UTF-8'); ?>
              </p>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                Kurikulum disusun dengan komposisi praktik laboratorium, bengkel kerja, dan magang industri bersertifikat agar lulusan memiliki kesiapan kerja serta daya saing tinggi sejak hari pertama lulus.
              </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
              <!-- Kompetensi Utama -->
              <div class="rounded-md bg-light-surface border border-light-outline-variant shadow-sm p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-sm">
                  <div class="w-10 h-10 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">engineering</span>
                  </div>
                  <h2 class="font-title text-title-lg text-light-on-surface">Kompetensi Utama</h2>
                </div>
                <ul class="flex flex-col gap-gutter-sm">
                  <?php foreach ($selectedProdi['kompetensi'] as $kompetensi): ?>
                    <li class="flex items-start gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
                      <span class="material-symbols-outlined text-title-md text-warm-gold-text shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                      <span><?= htmlspecialchars($kompetensi, ENT_QUOTES, 'UTF-8'); ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>

              <!-- Prospek Karier -->
              <div class="rounded-md bg-light-surface border border-light-outline-variant shadow-sm p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-sm">
                  <div class="w-10 h-10 rounded-md bg-warm-gold-tint text-on-warm-gold-tint flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">work</span>
                  </div>
                  <h2 class="font-title text-title-lg text-light-on-surface">Prospek Karier</h2>
                </div>
                <ul class="flex flex-col gap-gutter-sm">
                  <?php foreach ($selectedProdi['prospek_karier'] as $karier): ?>
                    <li class="flex items-start gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
                      <span class="material-symbols-outlined text-title-md text-light-primary shrink-0 mt-0.5" aria-hidden="true">trending_up</span>
                      <span><?= htmlspecialchars($karier, ENT_QUOTES, 'UTF-8'); ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>
          </div>

          <!-- Academic Sidebar (4 cols) -->
          <aside class="lg:col-span-4 flex flex-col gap-gutter-lg lg:sticky lg:top-28">
            <div class="rounded-md bg-light-surface border border-light-outline-variant shadow-sm p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
              <h2 class="font-title text-title-lg text-light-on-surface border-b border-light-surface-container-high pb-gutter-md">
                Informasi Akademik
              </h2>

              <dl class="flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-2">
                  <dt class="font-body text-body-sm text-light-on-surface-variant">Jenjang Pendidikan</dt>
                  <dd class="font-label text-label-md text-light-on-surface"><?= htmlspecialchars($selectedProdi['badge'], ENT_QUOTES, 'UTF-8'); ?></dd>
                </div>
                <div class="flex items-center justify-between gap-2">
                  <dt class="font-body text-body-sm text-light-on-surface-variant">Gelar Lulusan</dt>
                  <dd class="font-label text-label-md text-light-on-surface"><?= htmlspecialchars($selectedProdi['gelar'], ENT_QUOTES, 'UTF-8'); ?></dd>
                </div>
                <div class="flex items-center justify-between gap-2">
                  <dt class="font-body text-body-sm text-light-on-surface-variant">Masa Studi</dt>
                  <dd class="font-label text-label-md text-light-on-surface tabular-nums"><?= htmlspecialchars($selectedProdi['durasi'], ENT_QUOTES, 'UTF-8'); ?></dd>
                </div>
                <div class="flex items-center justify-between gap-2">
                  <dt class="font-body text-body-sm text-light-on-surface-variant">Status Akreditasi</dt>
                  <dd class="font-label text-label-md text-warm-gold-text"><?= htmlspecialchars($selectedProdi['akreditasi'], ENT_QUOTES, 'UTF-8'); ?></dd>
                </div>
                <div class="flex items-center justify-between gap-2 pt-gutter-md border-t border-light-surface-container-high">
                  <dt class="font-body text-body-sm text-light-on-surface-variant">Daya Tampung PMB</dt>
                  <dd class="font-headline text-headline-sm text-light-on-surface tabular-nums"><?= (int) $selectedProdi['kuota']; ?> Kursi</dd>
                </div>
              </dl>

              <div class="flex flex-col gap-gutter-sm">
                <a
                  href="pmb.php?prodi=<?= urlencode($selectedProdi['jenjang'] . ' ' . $selectedProdi['nama']); ?>"
                  data-component-id="button-with-icon"
                  data-component-type="button"
                  data-component-variant="with-icon"
                  class="w-full inline-flex items-center justify-center gap-gutter-sm rounded-md bg-warm-gold text-on-warm-gold px-gutter-lg py-3 font-label text-label-lg shadow-sm transition-colors duration-state-change hover:bg-warm-gold-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"
                >
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">how_to_reg</span>
                  <span>Daftar Prodi Ini</span>
                </a>

                <a
                  href="prodi.php"
                  class="w-full inline-flex items-center justify-center gap-gutter-sm rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface px-gutter-lg py-3 font-label text-label-md transition-colors duration-state-change hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"
                >
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                  <span>Lihat Semua Program Studi</span>
                </a>
              </div>
            </div>
          </aside>

        </div>

        <?php if (!empty($relatedProdi)): ?>
          <div class="mt-section-sm pt-section-sm border-t border-light-outline-variant">
            <div class="flex flex-col gap-gutter-xs mb-gutter-lg">
              <span class="font-label text-label-md text-warm-gold-text uppercase tracking-wider">Rekomendasi Serumpun</span>
              <h2 class="font-headline text-headline-md text-light-on-surface">Program Studi Terkait</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
              <?php foreach (array_slice($relatedProdi, 0, 3) as $prodi): ?>
                <?php
                  $badgeClass = ($prodi['badge_variant'] === 'status')
                      ? 'bg-warm-gold-tint text-on-warm-gold-tint'
                      : 'bg-light-primary-container text-light-on-primary-container';
                ?>
                <article class="h-full flex flex-col justify-between rounded-md bg-light-surface border border-light-outline-variant p-gutter-lg shadow-sm transition-shadow duration-state-change hover:shadow-md">
                  <div class="flex flex-col gap-gutter-sm">
                    <span class="w-fit inline-flex items-center justify-center rounded-full <?= $badgeClass; ?> px-3 py-1 font-label text-label-sm">
                      <?= htmlspecialchars($prodi['badge'], ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                    <h3 class="font-title text-title-lg text-light-on-surface pt-gutter-xs">
                      <?= htmlspecialchars($prodi['nama'], ENT_QUOTES, 'UTF-8'); ?>
                    </h3>
                    <p class="font-body text-body-sm text-light-outline"><?= htmlspecialchars($prodi['jurusan'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p class="font-body text-body-md text-light-on-surface-variant"><?= htmlspecialchars($prodi['ringkasan'], ENT_QUOTES, 'UTF-8'); ?></p>
                  </div>
                  <footer class="pt-gutter-md mt-gutter-md border-t border-light-surface-container-high">
                    <a href="prodi.php?slug=<?= urlencode($prodi['slug']); ?>" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-warm-gold-text hover:text-light-primary transition-colors duration-state-change">
                      <span>Detail Prodi</span>
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                  </footer>
                </article>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </section>

    <?php else: ?>
      <!-- Katalog Program Studi View -->
      <section class="py-section-sm md:py-section-lg max-w-7xl mx-auto px-gutter-md sm:px-gutter-lg lg:px-gutter-xl">

        <!-- Filter & Search Bar -->
        <form method="get" action="prodi.php" class="rounded-md bg-light-surface border border-light-outline-variant shadow-sm p-gutter-lg mb-gutter-xl">
          <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
            <div class="md:col-span-5 flex flex-col gap-gutter-xs">
              <label for="q" class="font-label text-label-md text-light-on-surface">Cari Program Studi</label>
              <input
                id="q"
                name="q"
                type="text"
                value="<?= htmlspecialchars($searchQuery, ENT_QUOTES, 'UTF-8'); ?>"
                placeholder="Contoh: Informatika, Alat Berat, Akuntansi..."
                class="rounded-md border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary"
              >
            </div>

            <div class="md:col-span-2 flex flex-col gap-gutter-xs">
              <label for="jenjang" class="font-label text-label-md text-light-on-surface">Jenjang</label>
              <select id="jenjang" name="jenjang" class="rounded-md border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
                <option value="semua" <?= $filterJenjang === 'semua' ? 'selected' : ''; ?>>Semua Jenjang</option>
                <option value="D4" <?= $filterJenjang === 'D4' ? 'selected' : ''; ?>>D4 / Sarjana Terapan</option>
                <option value="D3" <?= $filterJenjang === 'D3' ? 'selected' : ''; ?>>D3 / Diploma 3</option>
                <option value="D2" <?= $filterJenjang === 'D2' ? 'selected' : ''; ?>>D2 / Diploma 2</option>
              </select>
            </div>

            <div class="md:col-span-3 flex flex-col gap-gutter-xs">
              <label for="jurusan" class="font-label text-label-md text-light-on-surface">Jurusan</label>
              <select id="jurusan" name="jurusan" class="rounded-md border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
                <option value="semua" <?= $filterJurusan === 'semua' ? 'selected' : ''; ?>>Semua Jurusan</option>
                <?php foreach ($daftarJurusan as $jurusan): ?>
                  <option value="<?= htmlspecialchars($jurusan, ENT_QUOTES, 'UTF-8'); ?>" <?= $filterJurusan === $jurusan ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($jurusan, ENT_QUOTES, 'UTF-8'); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="md:col-span-2 flex items-center gap-gutter-sm">
              <button type="submit" class="flex-1 inline-flex items-center justify-center gap-gutter-xs rounded-md bg-light-primary text-light-on-primary px-gutter-md py-2.5 font-label text-label-md shadow-sm hover:bg-navy-elevated transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                <span>Filter</span>
              </button>
              <?php if ($filterJenjang !== 'semua' || $filterJurusan !== 'semua' || $searchQuery !== ''): ?>
                <a href="prodi.php" title="Reset filter" class="inline-flex items-center justify-center w-10 h-10 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface hover:bg-light-surface-container-low">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">refresh</span>
                </a>
              <?php endif; ?>
            </div>
          </div>
        </form>

        <div class="flex flex-wrap items-center justify-between gap-gutter-sm mb-gutter-lg">
          <p class="font-body text-body-md text-light-on-surface-variant">
            Menampilkan <strong class="text-light-on-surface tabular-nums"><?= count($filteredProdi); ?></strong> dari <span class="tabular-nums"><?= count($programStudi); ?></span> program studi.
          </p>
        </div>

        <?php if (empty($filteredProdi)): ?>
          <div class="rounded-md bg-light-surface border border-light-outline-variant p-gutter-xl text-center flex flex-col items-center gap-gutter-md">
            <span class="material-symbols-outlined text-headline-lg text-light-outline" aria-hidden="true">search_off</span>
            <h2 class="font-title text-title-lg text-light-on-surface">Program studi tidak ditemukan</h2>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
              Coba ubah kata kunci pencarian atau reset filter jenjang dan jurusan untuk melihat seluruh program studi Poliban.
            </p>
            <a href="prodi.php" class="inline-flex items-center justify-center rounded-md bg-warm-gold text-on-warm-gold px-gutter-lg py-2.5 font-label text-label-md hover:bg-warm-gold-hover transition-colors duration-state-change">
              Tampilkan Semua Program Studi
            </a>
          </div>
        <?php else: ?>
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
            <?php foreach ($filteredProdi as $prodi): ?>
              <?php
                $badgeClass = ($prodi['badge_variant'] === 'status')
                    ? 'bg-warm-gold-tint text-on-warm-gold-tint'
                    : 'bg-light-primary-container text-light-on-primary-container';
              ?>
              <article
                data-component-id="card-action"
                data-component-type="card"
                data-component-variant="action"
                class="h-full flex flex-col justify-between rounded-md bg-light-surface border border-light-outline-variant p-gutter-lg shadow-sm transition-shadow duration-state-change ease-state-change hover:shadow-md"
              >
                <div class="flex flex-col gap-gutter-sm">
                  <div class="flex items-center justify-between gap-gutter-sm">
                    <span role="status" class="inline-flex items-center justify-center rounded-full <?= $badgeClass; ?> px-3 py-1 font-label text-label-sm">
                      <?= htmlspecialchars($prodi['badge'], ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                    <span class="font-label text-label-sm text-light-outline">
                      Akreditasi <?= htmlspecialchars($prodi['akreditasi'], ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                  </div>
                  <header class="flex flex-col gap-gutter-xs pt-gutter-xs">
                    <h2 class="font-title text-title-lg text-light-on-surface">
                      <?= htmlspecialchars($prodi['nama'], ENT_QUOTES, 'UTF-8'); ?>
                    </h2>
                    <p class="font-body text-body-sm text-light-outline">
                      <?= htmlspecialchars($prodi['jurusan'], ENT_QUOTES, 'UTF-8'); ?>
                    </p>
                  </header>
                  <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                    <?= htmlspecialchars($prodi['ringkasan'], ENT_QUOTES, 'UTF-8'); ?>
                  </p>
                </div>

                <footer class="pt-gutter-md mt-gutter-md border-t border-light-surface-container-high flex items-center justify-between">
                  <a href="prodi.php?slug=<?= urlencode($prodi['slug']); ?>" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-warm-gold-text hover:text-light-primary transition-colors duration-state-change">
                    <span>Detail Prodi</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                  </a>
                  <span class="font-body text-body-sm text-light-outline tabular-nums">
                    Kuota <?= (int) $prodi['kuota']; ?>
                  </span>
                </footer>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

      </section>
    <?php endif; ?>

  </main>

<?php include __DIR__ . '/components/footer.php'; ?>
