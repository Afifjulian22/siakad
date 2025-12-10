<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ./login.php");
    exit;
}

require_once "../config.php";

// Ambil ID dari URL
$idx = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($idx <= 0) {
    echo "<script>
        alert('ID dosen tidak valid!');
        window.location.href='./?p=dosen';
    </script>";
    exit;
}

// ✅ PERBAIKAN: Hapus dari tabel DOSEN
$sql = "DELETE FROM dosen WHERE id = $idx";
if ($db->query($sql)) {
    echo "<script>
        alert('Data Dosen Berhasil Dihapus');
        window.location.href='./?p=dosen';
    </script>";
} else {
    echo "<script>
        alert('Data Dosen Gagal Dihapus. Error: " . addslashes($db->error) . "');
        window.location.href='./?p=dosen';
    </script>";
}

$db->close();
?>