<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: auth.php");
    exit;
}

$judul = "Dashboard";
include 'partials/header.php';
?>

<main class="konten">
    <section>
        <h1>Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</h1>
        <img src="assets/banner(1).png" alt="banner SIM-EVENT" width="990" height="225" class="banner">
    </section>

    <section>
        <h2>Ringkasan Pendaftaran</h2>
        <div class="grid-kartu">
            <article class="card stat-card">
                <span class="badge">Semua</span>
                <h3>Total Peserta</h3>
                <p class="angka"><?= hitungPeserta() ?></p>
            </article>
            <article class="card stat-card">
                <span class="badge badge-biru">Mahasiswa</span>
                <h3>Peserta Mahasiswa</h3>
                <p class="angka"><?= hitungPeserta("Mahasiswa") ?></p>
            </article>
            <article class="card stat-card">
                <span class="badge badge-oranye">Umum</span>
                <h3>Peserta Umum</h3>
                <p class="angka"><?= hitungPeserta("Umum") ?></p>
            </article>
        </div>
    </section>

    <section>
        <h2>Rundown Acara</h2>
        <div class="tabel-wrap">
        <table class="tabel-rundown">
            <thead>
                <tr>
                    <th rowspan="2">Hari</th>
                    <th colspan="2">Sesi Acara</th>
                    <th rowspan="2">Lokasi</th>
                </tr>
                <tr>
                    <th>Sesi Pagi</th>
                    <th>Sesi Siang</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Hari ke-1</td>
                    <td>Seminar Nasional AI</td>
                    <td>Workshop Web Modern</td>
                    <td>Aula Gedung G</td>
                </tr>
                <tr>
                    <td>Hari ke-2</td>
                    <td>Workshop Keamanan Siber</td>
                    <td>Kompetisi UI/UX</td>
                    <td>Lab Komputer 1 &amp; 2</td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4">Catatan: Peserta wajib melakukan registrasi ulang 30 menit sebelum sesi dimulai.</td>
                </tr>
            </tfoot>
        </table>
        </div>
    </section>

    <section id="aturan-acara">
        <h2>Aturan Acara</h2>
        <div class="info-box">
            <h3>Ketentuan Acara</h3>
            <p>Peserta wajib membawa tiket dan kartu identitas. Peserta yang terlambat lebih dari 15 menit tidak dijamin mendapat tempat duduk.</p>
        </div>

        <article class="card">
            <h3>Alur Registrasi Ulang Peserta</h3>
            <ol>
                <li>Datang ke meja registrasi 30 menit sebelum sesi.</li>
                <li>Tunjukkan kode tiket kepada panitia.</li>
                <li>Panitia mencocokkan data peserta.</li>
                <li>Terima name tag dan fasilitas tambahan.</li>
            </ol>
        </article>
    </section>

    <section class="clear">
        <article class="card">
            <h3>Daftar Sesi Workshop</h3>
            <ul>
                <?php foreach ($daftar_sesi as $sesi): ?>
                    <li><?= htmlspecialchars($sesi) ?></li>
                <?php endforeach; ?>
            </ul>
        </article>
    </section>

    <aside class="card aside-info">
        <h3>Tautan</h3>
        <p>Lihat <a href="#aturan-acara">aturan acara</a> atau kunjungi
        <a href="https://www.unila.ac.id" target="_blank" rel="noopener">website Universitas Lampung</a>.</p>
    </aside>
</main>

<?php include 'partials/footer.php'; ?>