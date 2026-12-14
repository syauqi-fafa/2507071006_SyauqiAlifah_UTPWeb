<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: auth.php");
    exit;
}

$id = (int) ($_GET['id'] ?? 0);

$stmt = $koneksi->prepare("SELECT * FROM peserta_event WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = mysqli_fetch_assoc($stmt->get_result());

if (!$data) {
    header("Location: index.php");
    exit;
}

$pesan = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode      = trim($_POST['kode_tiket'] ?? '');
    $nama      = trim($_POST['nama_peserta'] ?? '');
    $instansi  = $_POST['instansi'] ?? '';
    $jumlah    = (int) ($_POST['jumlah_tiket'] ?? 0);
    $jenis     = $_POST['jenis_peserta'] ?? '';
    $fasilitas = implode(", ", $_POST['fasilitas'] ?? []);
    $tanggal   = $_POST['tanggal_daftar'] ?? '';
    $jam       = $_POST['jam_sesi'] ?? '';

    if ($kode === '' || $nama === '' || $instansi === '' || $jumlah < 1 || $jenis === '' || $tanggal === '' || $jam === '') {
        $pesan = "Semua data wajib diisi dengan benar.";
    } else {
        $upd = $koneksi->prepare(
            "UPDATE peserta_event SET kode_tiket=?, nama_peserta=?, instansi=?, jumlah_tiket=?, jenis_peserta=?, fasilitas=?, tanggal_daftar=?, jam_sesi=? WHERE id=?"
        );
        $upd->bind_param("sssissssi", $kode, $nama, $instansi, $jumlah, $jenis, $fasilitas, $tanggal, $jam, $id);
        if ($upd->execute()) {
            header("Location: index.php");
            exit;
        }
        $pesan = "Gagal mengubah data.";
    }
    $data = array_merge($data, [
        'kode_tiket' => $kode, 'nama_peserta' => $nama, 'instansi' => $instansi,
        'jumlah_tiket' => $jumlah, 'jenis_peserta' => $jenis, 'fasilitas' => $fasilitas,
        'tanggal_daftar' => $tanggal, 'jam_sesi' => $jam
    ]);
}

$fasilitas_terpilih = ($data['fasilitas'] !== null && $data['fasilitas'] !== '')
    ? explode(", ", $data['fasilitas'])
    : [];

$judul = "Edit Peserta";
include 'partials/header.php';
?>

<main class="konten konten-sempit">
    <section>
        <article class="card">
            <h1>Edit Peserta</h1>
            <?php if ($pesan !== ""): ?>
                <p class="alert alert-error"><?= htmlspecialchars($pesan) ?></p>
            <?php endif; ?>

            <form action="edit.php?id=<?= $id ?>" method="POST">
                <input type="hidden" name="nama_panitia" value="<?= htmlspecialchars($_SESSION['nama']) ?>">

                <fieldset>
                    <legend>Data Peserta</legend>

                    <label for="kode_tiket">Kode Tiket</label>
                    <input type="text" id="kode_tiket" name="kode_tiket" list="saran-kode" maxlength="20"
                           value="<?= htmlspecialchars($data['kode_tiket']) ?>" required>
                    <datalist id="saran-kode">
                        <option value="EVT-VIP-01">
                        <option value="EVT-REG-02">
                        <option value="EVT-REG-03">
                        <option value="EVT-VIP-04">
                    </datalist>

                    <label for="nama_peserta">Nama Peserta</label>
                    <input type="text" id="nama_peserta" name="nama_peserta" maxlength="100"
                           value="<?= htmlspecialchars($data['nama_peserta']) ?>" required>

                    <label for="instansi">Instansi / Asal Kampus</label>
                    <select id="instansi" name="instansi" required>
                        <option value="">-- Pilih Instansi --</option>
                        <?php foreach ($daftar_instansi as $i): ?>
                            <option value="<?= htmlspecialchars($i) ?>" <?= $data['instansi'] === $i ? 'selected' : '' ?>><?= htmlspecialchars($i) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label for="jumlah_tiket">Jumlah Tiket</label>
                    <input type="number" id="jumlah_tiket" name="jumlah_tiket" min="1"
                           value="<?= (int) $data['jumlah_tiket'] ?>" required>
                </fieldset>

                <fieldset>
                    <legend>Jenis Peserta</legend>
                    <?php foreach ($daftar_jenis as $n => $j): ?>
                        <label class="pilihan"><input type="radio" name="jenis_peserta" value="<?= $j ?>"
                            <?= $data['jenis_peserta'] === $j ? 'checked' : '' ?> <?= $n === 0 ? 'required' : '' ?>> <?= $j ?></label>
                    <?php endforeach; ?>
                </fieldset>

                <fieldset>
                    <legend>Fasilitas Tambahan</legend>
                    <?php foreach ($daftar_fasilitas as $f): ?>
                        <label class="pilihan"><input type="checkbox" name="fasilitas[]" value="<?= $f ?>"
                            <?= in_array($f, $fasilitas_terpilih) ? 'checked' : '' ?>> <?= $f ?></label>
                    <?php endforeach; ?>
                </fieldset>

                <fieldset>
                    <legend>Jadwal</legend>
                    <label for="tanggal_daftar">Tanggal Daftar</label>
                    <input type="date" id="tanggal_daftar" name="tanggal_daftar"
                           value="<?= htmlspecialchars($data['tanggal_daftar']) ?>" required>

                    <label for="jam_sesi">Jam Sesi</label>
                    <input type="time" id="jam_sesi" name="jam_sesi"
                           value="<?= htmlspecialchars(substr($data['jam_sesi'], 0, 5)) ?>" required>
                </fieldset>

                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-abu">Batal</a>
            </form>
        </article>
    </section>
</main>

<?php include 'partials/footer.php'; ?>