<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: auth.php");
    exit;
}

$cari   = trim($_GET['cari'] ?? '');
$f_inst = $_GET['instansi'] ?? '';
$f_jns  = $_GET['jenis'] ?? '';

$sql    = "SELECT * FROM peserta_event";
$syarat = [];
$param  = [];

if ($cari !== '') {
    $syarat[] = "(kode_tiket LIKE ? OR nama_peserta LIKE ? OR instansi LIKE ?)";
    $kata = "%" . $cari . "%";
    array_push($param, $kata, $kata, $kata);
}
if ($f_inst !== '') {         
    $syarat[] = "instansi = ?";
    $param[]  = $f_inst;
}
if ($f_jns !== '') {           
    $syarat[] = "jenis_peserta = ?";
    $param[]  = $f_jns;
}
if ($syarat) {
    $sql .= " WHERE " . implode(" AND ", $syarat);
}
$sql .= " ORDER BY id DESC";

$stmt = $koneksi->prepare($sql);
if ($param) {
    $stmt->bind_param(str_repeat("s", count($param)), ...$param);
}
$stmt->execute();
$hasil = $stmt->get_result();

$judul = "Data Peserta";
include 'partials/header.php';
?>

<main class="konten">
    <section>
        <h1>Data Peserta Event</h1>

        <article class="card">
            <form action="index.php" method="GET" class="form-cari">
                <fieldset>
                    <legend>Pencarian &amp; Filter</legend>
                    <div class="baris-form">
                        <div>
                            <label for="cari">Kata kunci</label>
                            <input type="search" id="cari" name="cari" value="<?= htmlspecialchars($cari) ?>" placeholder="Kode tiket / nama / instansi">
                        </div>
                        <div>
                            <label for="instansi">Instansi</label>
                            <select id="instansi" name="instansi">
                                <option value="">-- Semua --</option>
                                <?php foreach ($daftar_instansi as $i): ?>
                                    <option value="<?= htmlspecialchars($i) ?>" <?= $f_inst === $i ? 'selected' : '' ?>><?= htmlspecialchars($i) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label for="jenis">Jenis Peserta</label>
                            <select id="jenis" name="jenis">
                                <option value="">-- Semua --</option>
                                <?php foreach ($daftar_jenis as $j): ?>
                                    <option value="<?= $j ?>" <?= $f_jns === $j ? 'selected' : '' ?>><?= $j ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </fieldset>
                <button type="submit" class="btn">Cari</button>
                <a href="index.php" class="btn btn-abu">Reset</a>
                <a href="tambah.php" class="btn btn-hijau">+ Tambah Peserta</a>
            </form>
        </article>
    </section>

    <section>
        <div class="tabel-wrap">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Tiket</th>
                    <th>Nama Peserta</th>
                    <th>Instansi</th>
                    <th>Jml</th>
                    <th>Jenis</th>
                    <th>Fasilitas</th>
                    <th>Tgl Daftar</th>
                    <th>Jam Sesi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
                <tr>
                    <td><?= nomorUrut() ?></td>
                    <td><?= htmlspecialchars($row['kode_tiket']) ?></td>
                    <td><?= htmlspecialchars($row['nama_peserta']) ?></td>
                    <td><?= htmlspecialchars($row['instansi']) ?></td>
                    <td><?= (int) $row['jumlah_tiket'] ?></td>
                    <td><?= htmlspecialchars($row['jenis_peserta']) ?></td>
                    <td><?= htmlspecialchars($row['fasilitas'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['tanggal_daftar']) ?></td>
                    <td><?= htmlspecialchars(substr($row['jam_sesi'], 0, 5)) ?></td>
                    <td class="aksi">
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-kecil">Edit</a>
                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-kecil btn-merah btn-hapus"
                           data-nama="<?= htmlspecialchars($row['nama_peserta']) ?>">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php if (nomorUrut() === 1): ?>
                <tr><td colspan="10" class="kosong">Data tidak ditemukan.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </section>
</main>

<?php include 'partials/footer.php'; ?>