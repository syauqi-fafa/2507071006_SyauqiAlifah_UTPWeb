<?php
include 'koneksi.php';

if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}

$mode  = (isset($_GET['mode']) && $_GET['mode'] === 'register') ? 'register' : 'login';
$pesan = "";
$tipe  = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'register') {
        $mode     = 'register';
        $nama     = trim($_POST['nama'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama === '' || $email === '' || $password === '') {
            $pesan = "Semua kolom wajib diisi.";
            $tipe  = "error";
        } elseif (strlen($password) < 6) {
            $pesan = "Password minimal 6 karakter.";
            $tipe  = "error";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = "Format email tidak valid.";
            $tipe  = "error";
        } else {
            $cek = $koneksi->prepare("SELECT id FROM users WHERE nama = ?");
            $cek->bind_param("s", $nama);
            $cek->execute();
            $cek->store_result();

            if ($cek->num_rows > 0) {
                $pesan = "Nama panitia sudah terdaftar, gunakan nama lain.";
                $tipe  = "error";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $koneksi->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $nama, $email, $hash);
                if ($stmt->execute()) {
                    $mode  = 'login';
                    $pesan = "Registrasi berhasil! Silakan login.";
                    $tipe  = "sukses";
                } else {
                    $pesan = "Registrasi gagal, coba lagi.";
                    $tipe  = "error";
                }
            }
        }
    }

    if ($aksi === 'login') {
        $mode     = 'login';
        $nama     = trim($_POST['nama'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama === '' || $password === '') {
            $pesan = "Nama dan password wajib diisi.";
            $tipe  = "error";
        } else {
            $stmt = $koneksi->prepare("SELECT id, nama, email, password FROM users WHERE nama = ?");
            $stmt->bind_param("s", $nama);
            $stmt->execute();
            $stmt->bind_result($id, $nama_db, $email_db, $hash_db);

            if ($stmt->fetch() && password_verify($password, $hash_db)) {
                session_regenerate_id(true);
                $_SESSION['login'] = true;
                $_SESSION['id']    = $id;
                $_SESSION['nama']  = $nama_db;
                $_SESSION['email'] = $email_db;
                header("Location: dashboard.php");
                exit;
            } else {
                $pesan = "Nama atau password salah.";
                $tipe  = "error";
            }
        }
    }
}

$judul = ($mode === 'register') ? "Registrasi Panitia" : "Login Panitia";
include 'partials/header.php';
?>

<main class="konten konten-sempit">
    <section>
        <article class="card">
            <h1><?= $judul ?></h1>

            <?php if ($pesan !== ""): ?>
                <p class="alert alert-<?= $tipe ?>"><?= htmlspecialchars($pesan) ?></p>
            <?php endif; ?>

            <?php if ($mode === 'register'): ?>
                <form action="auth.php?mode=register" method="POST">
                    <input type="hidden" name="aksi" value="register">
                    <fieldset>
                        <legend>Data Akun Panitia</legend>
                        <label for="nama">Nama Panitia</label>
                        <input type="text" id="nama" name="nama" maxlength="50" placeholder="Nama (unik)" required>

                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" maxlength="100" placeholder="panitia@email.com" required>

                        <label for="password">Password (min. 6 karakter)</label>
                        <input type="password" id="password" name="password" minlength="6" required>
                    </fieldset>
                    <button type="submit" class="btn">Daftar</button>
                </form>
                <p class="teks-kecil">Sudah punya akun? <a href="auth.php">Login di sini</a></p>
            <?php else: ?>
                <form action="auth.php" method="POST">
                    <input type="hidden" name="aksi" value="login">
                    <fieldset>
                        <legend>Masuk ke Sistem</legend>
                        <label for="nama">Nama Panitia</label>
                        <input type="text" id="nama" name="nama" maxlength="50" required>

                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </fieldset>
                    <button type="submit" class="btn">Login</button>
                </form>
                <p class="teks-kecil">Belum punya akun? <a href="auth.php?mode=register">Registrasi di sini</a></p>
            <?php endif; ?>
        </article>
    </section>
</main>

<?php include 'partials/footer.php'; ?>