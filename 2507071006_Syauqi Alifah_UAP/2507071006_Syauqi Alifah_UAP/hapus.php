<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: auth.php");
    exit;
}

$id = (int) ($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $koneksi->prepare("DELETE FROM peserta_event WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header("Location: index.php");
exit;