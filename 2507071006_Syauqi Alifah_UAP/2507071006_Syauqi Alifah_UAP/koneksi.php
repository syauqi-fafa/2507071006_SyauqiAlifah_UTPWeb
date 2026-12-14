<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const NAMA_EVENT = "SIM-EVENT Seminar & Workshop Teknologi";
define('PENYELENGGARA', 'Himpunan Mahasiswa Jurusan Ilmu Komputer');

$daftar_instansi = [
    "Universitas Lampung",
    "Institut Teknologi Sumatera",
    "Universitas Bandar Lampung",
    "Universitas Teknokrat Indonesia",
    "Umum / Non-Kampus"
];
$daftar_sesi = [
    "Seminar Nasional AI",
    "Workshop Web Modern",
    "Workshop Keamanan Siber",
    "Kompetisi UI/UX"
];
$daftar_fasilitas = ["Sertifikat Cetak", "Modul Workshop", "Makan Siang"];
$daftar_jenis     = ["Mahasiswa", "Umum"];

$koneksi = mysqli_connect("localhost", "root", "", "db_uap_simevent");
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

function hitungPeserta($jenis = null)
{
    global $koneksi;
    if ($jenis === null) {
        $hasil = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM peserta_event");
    } else {
        $stmt = $koneksi->prepare("SELECT COUNT(*) AS total FROM peserta_event WHERE jenis_peserta = ?");
        $stmt->bind_param("s", $jenis);
        $stmt->execute();
        $hasil = $stmt->get_result();
    }
    $baris = mysqli_fetch_assoc($hasil);
    return (int) $baris['total'];
}

function nomorUrut()
{
    static $no = 0;
    $no++;
    return $no;
}