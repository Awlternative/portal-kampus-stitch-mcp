<?php
require_once __DIR__ . '/data/kampus_data.php';

$pageTitle = 'Formulir Pendaftaran PMB — Politeknik Negeri Banjarmasin';
$pageDescription = 'Formulir pendaftaran mahasiswa baru (PMB) Politeknik Negeri Banjarmasin Tahun Akademik 2026/2027 jalur Mandiri, SNBP Vokasi, dan SNBT Vokasi.';
$activePage = 'pmb';
$bodyClass = 'bg-light-surface-container-low text-light-on-surface';

$daftarOpsiProdi = array_map(fn($p) => $p['jenjang'] . ' ' . $p['nama'], $programStudi);
$daftarJalurNama = array_column($jalurPmb, 'nama');

$selectedProdiParam = trim($_GET['prodi'] ?? '');
$defaultProdi1 = in_array($selectedProdiParam, $daftarOpsiProdi, true)
    ? $selectedProdiParam
    : $daftarOpsiProdi[0];
$defaultProdi2 = ($defaultProdi1 === 'D3 Teknik Informatika' && isset($daftarOpsiProdi[0]))
    ? $daftarOpsiProdi[0]
    : 'D3 Teknik Informatika';

$formData = [
    'jalur' => 'Mandiri Poliban',
    'nama_lengkap' => '',
    'nik' => '',
    'email' => '',
    'whatsapp' => '',
    'asal_sekolah' => '',
    'tahun_lulus' => '2026',
    'prodi_1' => $defaultProdi1,
    'prodi_2' => $defaultProdi2,
    'persetujuan' => true,
];

$errors = [];
$submissionSuccess = false;
$registrationCode = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['jalur'] = trim($_POST['jalur'] ?? 'Mandiri Poliban');
    $formData['nama_lengkap'] = trim($_POST['nama_lengkap'] ?? '');
    $formData['nik'] = preg_replace('/\s+/', '', trim($_POST['nik'] ?? ''));
    $formData['email'] = trim($_POST['email'] ?? '');
    $formData['whatsapp'] = trim($_POST['whatsapp'] ?? '');
    $formData['asal_sekolah'] = trim($_POST['asal_sekolah'] ?? '');
    $formData['tahun_lulus'] = trim($_POST['tahun_lulus'] ?? '2026');
    $formData['prodi_1'] = trim($_POST['prodi_1'] ?? $defaultProdi1);
    $formData['prodi_2'] = trim($_POST['prodi_2'] ?? $defaultProdi2);
    $formData['persetujuan'] = isset($_POST['persetujuan']);

    if (!in_array($formData['jalur'], $daftarJalurNama, true)) {
        $errors[] = 'Silakan pilih jalur seleksi masuk yang valid.';
    }
    if ($formData['nama_lengkap'] === '') {
        $errors[] = 'Nama lengkap wajib diisi.';
    }
    if (!preg_match('/^\d{16}$/', $formData['nik'])) {
        $errors[] = 'NIK harus terdiri dari tepat 16 digit angka.';
    }
    if (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format alamat email tidak valid.';
    }
    if ($formData['whatsapp'] === '') {
        $errors[] = 'Nomor WhatsApp aktif wajib diisi.';
    }
    if ($formData['asal_sekolah'] === '') {
        $errors[] = 'Nama sekolah asal wajib diisi.';
    }
    if (!in_array($formData['prodi_1'], $daftarOpsiProdi, true) || !in_array($formData['prodi_2'], $daftarOpsiProdi, true)) {
        $errors[] = 'Pilihan program studi tidak valid.';
    }
    if ($formData['prodi_1'] === $formData['prodi_2']) {
        $errors[] = 'Pilihan Program Studi 1 dan Pilihan Program Studi 2 harus berbeda.';
    }
    if (!$formData['persetujuan']) {
        $errors[] = 'Anda harus menyetujui pernyataan kebenaran data pendaftaran.';
    }

    if (empty($errors)) {
        $submissionSuccess = true;
        $registrationCode = 'PMB-2026-' . str_pad((string) random_int(10000, 99999), 5, '0', STR_PAD_LEFT);
    }
}

$biayaMap = [];
foreach ($jalurPmb as $jalur) {
    $biayaMap[$jalur['nama']] = $jalur['biaya'];
}
$currentBiaya = $biayaMap[$formData['jalur']] ?? 'Rp 250.000';

include __DIR__ . '/components/header.php';
include __DIR__ . '/components/navbar.php';
?>

  <main class="flex-1">

    <!-- Page Header -->
    <section class="bg-deep-navy text-pure-white py-section-sm border-b border-navy-elevated">
      <div class="max-w-7xl mx-auto px-gutter-md sm:px-gutter-lg lg:px-gutter-xl flex flex-col gap-gutter-md">
        <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs font-label text-label-sm text-dark-on-surface-variant">
          <a href="index.php" class="hover:text-pure-white transition-colors duration-state-change">Beranda</a>
          <span class="material-symbols-outlined text-body-sm" aria-hidden="true">chevron_right</span>
          <span class="text-warm-gold">Formulir Pendaftaran PMB 2026/2027</span>
        </nav>

        <div class="flex flex-col gap-gutter-sm max-w-3xl">
          <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-pure-white text-balance">
            Formulir Pendaftaran Mahasiswa Baru (PMB)
          </h1>
          <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">
            Lengkapi data diri, riwayat pendidikan, dan pilihan program studi Anda untuk mengikuti seleksi masuk Politeknik Negeri Banjarmasin Tahun Akademik 2026/2027.
          </p>
        </div>
      </div>
    </section>

    <!-- Registration Form + Live Summary Sidebar -->
    <section id="form-pmb" class="py-section-sm md:py-section-lg max-w-7xl mx-auto px-gutter-md sm:px-gutter-lg lg:px-gutter-xl">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

        <!-- Left Form Column (8 cols) -->
        <div class="lg:col-span-8">

          <?php if ($submissionSuccess): ?>
            <div id="pmb-success" class="mb-gutter-xl rounded-md bg-light-primary-container border border-light-primary p-gutter-lg sm:p-gutter-xl flex items-start gap-gutter-md shadow-sm">
              <span class="material-symbols-outlined text-headline-md text-light-on-primary-container shrink-0" aria-hidden="true">check_circle</span>
              <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-title text-title-lg text-light-on-primary-container">Pendaftaran Berhasil Tercatat</h2>
                <p class="font-body text-body-md text-light-on-primary-container">
                  Terima kasih, <strong><?= htmlspecialchars($formData['nama_lengkap'], ENT_QUOTES, 'UTF-8'); ?></strong>. Nomor Registrasi Anda: <strong class="tabular-nums"><?= htmlspecialchars($registrationCode, ENT_QUOTES, 'UTF-8'); ?></strong>.
                  Silakan periksa email <strong><?= htmlspecialchars($formData['email'], ENT_QUOTES, 'UTF-8'); ?></strong> untuk mengunduh kartu peserta ujian dan instruksi pembayaran biaya seleksi.
                </p>
              </div>
            </div>
          <?php endif; ?>

          <?php if (!empty($errors)): ?>
            <div role="alert" class="mb-gutter-xl rounded-md bg-warm-gold-tint border border-light-error p-gutter-lg sm:p-gutter-xl flex items-start gap-gutter-md">
              <span class="material-symbols-outlined text-headline-sm text-light-error shrink-0" aria-hidden="true">error</span>
              <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-title text-title-md text-light-error">Periksa Kembali Data Pendaftaran</h2>
                <ul class="list-disc pl-5 font-body text-body-sm text-light-on-surface space-y-1">
                  <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>
          <?php endif; ?>

          <form id="pmb-form" method="post" action="pmb.php#form-pmb" class="flex flex-col gap-gutter-xl">

            <!-- Step 1: Jalur Seleksi -->
            <div class="rounded-md bg-light-surface border border-light-outline-variant shadow-sm p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
              <div class="flex items-center gap-gutter-md border-b border-light-surface-container-high pb-gutter-md">
                <span class="w-8 h-8 rounded-full bg-deep-navy text-pure-white font-label text-label-md flex items-center justify-center shrink-0 tabular-nums">1</span>
                <div>
                  <h2 class="font-title text-title-lg text-light-on-surface">Jalur Seleksi Masuk</h2>
                  <p class="font-body text-body-sm text-light-on-surface-variant">Pilih jalur penerimaan yang sesuai dengan kriteria Anda</p>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
                <?php foreach ($jalurPmb as $jalur): ?>
                  <?php $isChecked = ($formData['jalur'] === $jalur['nama']); ?>
                  <label
                    data-jalur-card
                    class="cursor-pointer rounded-md border p-gutter-md flex flex-col gap-gutter-xs transition-colors duration-state-change <?= $isChecked ? 'border-light-primary bg-light-surface-container-low' : 'border-light-outline-variant bg-light-surface hover:bg-light-surface-container-low'; ?>"
                  >
                    <div class="flex items-center justify-between gap-2">
                      <span class="font-title text-title-md text-light-on-surface"><?= htmlspecialchars($jalur['nama'], ENT_QUOTES, 'UTF-8'); ?></span>
                      <input
                        type="radio"
                        name="jalur"
                        value="<?= htmlspecialchars($jalur['nama'], ENT_QUOTES, 'UTF-8'); ?>"
                        data-biaya="<?= htmlspecialchars($jalur['biaya'], ENT_QUOTES, 'UTF-8'); ?>"
                        <?= $isChecked ? 'checked' : ''; ?>
                        class="text-light-primary focus:ring-light-primary"
                      >
                    </div>
                    <span class="font-body text-body-sm text-light-on-surface-variant"><?= htmlspecialchars($jalur['deskripsi'], ENT_QUOTES, 'UTF-8'); ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Step 2: Data Pribadi Calon Mahasiswa -->
            <div class="rounded-md bg-light-surface border border-light-outline-variant shadow-sm p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
              <div class="flex items-center gap-gutter-md border-b border-light-surface-container-high pb-gutter-md">
                <span class="w-8 h-8 rounded-full bg-deep-navy text-pure-white font-label text-label-md flex items-center justify-center shrink-0 tabular-nums">2</span>
                <div>
                  <h2 class="font-title text-title-lg text-light-on-surface">Data Pribadi Calon Mahasiswa</h2>
                  <p class="font-body text-body-sm text-light-on-surface-variant">Isi sesuai Kartu Tanda Penduduk (KTP) atau Kartu Keluarga</p>
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                  <label for="nama-lengkap" class="font-label text-label-md text-light-on-surface">Nama Lengkap</label>
                  <input
                    id="nama-lengkap"
                    name="nama_lengkap"
                    type="text"
                    required
                    value="<?= htmlspecialchars($formData['nama_lengkap'], ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="Contoh: Muhammad Rizky Pratama"
                    class="rounded-md border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary"
                  >
                </div>

                <div class="flex flex-col gap-gutter-xs">
                  <label for="nik" class="font-label text-label-md text-light-on-surface">NIK (Nomor Induk Kependudukan)</label>
                  <input
                    id="nik"
                    name="nik"
                    type="text"
                    required
                    maxlength="16"
                    pattern="\d{16}"
                    value="<?= htmlspecialchars($formData['nik'], ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="16 digit angka NIK"
                    class="rounded-md border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-light-primary"
                  >
                </div>

                <div class="flex flex-col gap-gutter-xs">
                  <label for="email" class="font-label text-label-md text-light-on-surface">Alamat Email Aktif</label>
                  <input
                    id="email"
                    name="email"
                    type="email"
                    required
                    value="<?= htmlspecialchars($formData['email'], ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="nama@email.com"
                    class="rounded-md border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary"
                  >
                </div>

                <div class="flex flex-col gap-gutter-xs">
                  <label for="whatsapp" class="font-label text-label-md text-light-on-surface">Nomor WhatsApp</label>
                  <input
                    id="whatsapp"
                    name="whatsapp"
                    type="tel"
                    required
                    value="<?= htmlspecialchars($formData['whatsapp'], ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="0812-xxxx-xxxx"
                    class="rounded-md border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-light-primary"
                  >
                </div>

                <div class="flex flex-col gap-gutter-xs">
                  <label for="asal-sekolah" class="font-label text-label-md text-light-on-surface">Nama Sekolah Asal (SMA/SMK/MA)</label>
                  <input
                    id="asal-sekolah"
                    name="asal_sekolah"
                    type="text"
                    required
                    value="<?= htmlspecialchars($formData['asal_sekolah'], ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="Contoh: SMKN 1 Banjarmasin"
                    class="rounded-md border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary"
                  >
                </div>

                <div class="flex flex-col gap-gutter-xs">
                  <label for="tahun-lulus" class="font-label text-label-md text-light-on-surface">Tahun Lulus</label>
                  <select id="tahun-lulus" name="tahun_lulus" class="rounded-md border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
                    <?php foreach (['2026', '2025', '2024'] as $tahun): ?>
                      <option value="<?= $tahun; ?>" <?= $formData['tahun_lulus'] === $tahun ? 'selected' : ''; ?>><?= $tahun; ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
            </div>

            <!-- Step 3: Pilihan Program Studi (Rendered via PHP foreach) -->
            <div class="rounded-md bg-light-surface border border-light-outline-variant shadow-sm p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
              <div class="flex items-center gap-gutter-md border-b border-light-surface-container-high pb-gutter-md">
                <span class="w-8 h-8 rounded-full bg-deep-navy text-pure-white font-label text-label-md flex items-center justify-center shrink-0 tabular-nums">3</span>
                <div>
                  <h2 class="font-title text-title-lg text-light-on-surface">Pilihan Program Studi</h2>
                  <p class="font-body text-body-sm text-light-on-surface-variant">Tentukan hingga 2 program studi sesuai prioritas minat Anda</p>
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                  <label for="prodi-1" class="font-label text-label-md text-light-on-surface">Pilihan Program Studi 1 (Prioritas)</label>
                  <select id="prodi-1" name="prodi_1" class="rounded-md border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
                    <?php foreach ($programStudi as $prodi): ?>
                      <?php $labelProdi = $prodi['jenjang'] . ' ' . $prodi['nama']; ?>
                      <option value="<?= htmlspecialchars($labelProdi, ENT_QUOTES, 'UTF-8'); ?>" <?= $formData['prodi_1'] === $labelProdi ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($labelProdi, ENT_QUOTES, 'UTF-8'); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="flex flex-col gap-gutter-xs">
                  <label for="prodi-2" class="font-label text-label-md text-light-on-surface">Pilihan Program Studi 2 (Alternatif)</label>
                  <select id="prodi-2" name="prodi_2" class="rounded-md border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
                    <?php foreach ($programStudi as $prodi): ?>
                      <?php $labelProdi = $prodi['jenjang'] . ' ' . $prodi['nama']; ?>
                      <option value="<?= htmlspecialchars($labelProdi, ENT_QUOTES, 'UTF-8'); ?>" <?= $formData['prodi_2'] === $labelProdi ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($labelProdi, ENT_QUOTES, 'UTF-8'); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <label class="flex items-start sm:items-center gap-gutter-sm pt-gutter-xs cursor-pointer">
                <input
                  type="checkbox"
                  name="persetujuan"
                  value="1"
                  required
                  <?= $formData['persetujuan'] ? 'checked' : ''; ?>
                  class="mt-1 sm:mt-0 rounded-sm border-light-outline-variant text-light-primary focus:ring-light-primary"
                >
                <span class="font-body text-body-sm text-light-on-surface-variant">
                  Saya menyatakan bahwa seluruh data yang diisikan adalah benar dan siap mengikuti ketentuan seleksi Penerimaan Mahasiswa Baru Politeknik Negeri Banjarmasin.
                </span>
              </label>

              <div class="pt-gutter-sm flex flex-wrap items-center justify-end gap-gutter-md">
                <button
                  type="submit"
                  data-component-id="button-with-icon"
                  data-component-type="button"
                  data-component-variant="with-icon"
                  class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm rounded-md bg-warm-gold text-on-warm-gold px-gutter-xl py-3.5 font-label text-label-lg shadow-sm transition-colors duration-state-change hover:bg-warm-gold-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"
                >
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">send</span>
                  <span>Kirim Pendaftaran PMB</span>
                </button>
              </div>
            </div>

          </form>
        </div>

        <!-- Right Summary Sidebar (4 cols) -->
        <aside class="lg:col-span-4 flex flex-col gap-gutter-lg lg:sticky lg:top-28">
          <div class="rounded-md bg-light-surface border border-light-outline-variant shadow-sm p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
            <h2 class="font-title text-title-lg text-light-on-surface border-b border-light-surface-container-high pb-gutter-md">
              Ringkasan Pendaftaran
            </h2>

            <dl class="flex flex-col gap-gutter-md">
              <div class="flex flex-col gap-1">
                <dt class="font-body text-body-sm text-light-on-surface-variant">Jalur Seleksi</dt>
                <dd id="summary-jalur" class="font-label text-label-md text-light-on-surface"><?= htmlspecialchars($formData['jalur'], ENT_QUOTES, 'UTF-8'); ?></dd>
              </div>
              <div class="flex flex-col gap-1">
                <dt class="font-body text-body-sm text-light-on-surface-variant">Pilihan 1</dt>
                <dd id="summary-prodi-1" class="font-label text-label-md text-light-on-surface"><?= htmlspecialchars($formData['prodi_1'], ENT_QUOTES, 'UTF-8'); ?></dd>
              </div>
              <div class="flex flex-col gap-1">
                <dt class="font-body text-body-sm text-light-on-surface-variant">Pilihan 2</dt>
                <dd id="summary-prodi-2" class="font-label text-label-md text-light-on-surface"><?= htmlspecialchars($formData['prodi_2'], ENT_QUOTES, 'UTF-8'); ?></dd>
              </div>
              <div class="flex items-center justify-between gap-2 pt-gutter-md border-t border-light-surface-container-high">
                <dt class="font-body text-body-sm text-light-on-surface-variant">Biaya Pendaftaran</dt>
                <dd id="summary-biaya" class="font-headline text-headline-sm text-light-on-surface tabular-nums text-right"><?= htmlspecialchars($currentBiaya, ENT_QUOTES, 'UTF-8'); ?></dd>
              </div>
            </dl>
          </div>

          <div class="rounded-md bg-deep-navy text-pure-white p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-md">
            <h3 class="font-title text-title-md text-pure-white">Jadwal Penting PMB 2026/2027</h3>
            <ul class="flex flex-col gap-gutter-sm font-body text-body-sm text-dark-on-surface-variant">
              <?php foreach ($jadwalPmb as $jadwal): ?>
                <li class="flex justify-between gap-2">
                  <span><?= htmlspecialchars($jadwal['kegiatan'], ENT_QUOTES, 'UTF-8'); ?></span>
                  <span class="tabular-nums <?= !empty($jadwal['highlight']) ? 'text-warm-gold' : 'text-pure-white'; ?>">
                    <?= htmlspecialchars($jadwal['tanggal'], ENT_QUOTES, 'UTF-8'); ?>
                  </span>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </aside>

      </div>
    </section>

  </main>

  <script>
    (function () {
      const jalurInputs = document.querySelectorAll('input[name="jalur"]');
      const jalurCards = document.querySelectorAll('[data-jalur-card]');
      const prodi1Select = document.getElementById('prodi-1');
      const prodi2Select = document.getElementById('prodi-2');
      const summaryJalur = document.getElementById('summary-jalur');
      const summaryBiaya = document.getElementById('summary-biaya');
      const summaryProdi1 = document.getElementById('summary-prodi-1');
      const summaryProdi2 = document.getElementById('summary-prodi-2');

      jalurInputs.forEach((input) => {
        input.addEventListener('change', () => {
          summaryJalur.textContent = input.value;
          summaryBiaya.textContent = input.getAttribute('data-biaya') || 'Rp 250.000';

          jalurCards.forEach((card) => {
            const radio = card.querySelector('input[type="radio"]');
            if (radio && radio.checked) {
              card.className = 'cursor-pointer rounded-md border p-gutter-md flex flex-col gap-gutter-xs transition-colors duration-state-change border-light-primary bg-light-surface-container-low';
            } else {
              card.className = 'cursor-pointer rounded-md border p-gutter-md flex flex-col gap-gutter-xs transition-colors duration-state-change border-light-outline-variant bg-light-surface hover:bg-light-surface-container-low';
            }
          });
        });
      });

      if (prodi1Select) {
        prodi1Select.addEventListener('change', () => {
          summaryProdi1.textContent = prodi1Select.value;
        });
      }

      if (prodi2Select) {
        prodi2Select.addEventListener('change', () => {
          summaryProdi2.textContent = prodi2Select.value;
        });
      }
    })();
  </script>

<?php include __DIR__ . '/components/footer.php'; ?>
