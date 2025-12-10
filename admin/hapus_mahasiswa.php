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

// ✅ PERBAIKAN: Debug yang lebih jelas
echo "<script>console.log('ID yang diterima dari URL:', $idx);</script>";

if ($idx <= 0) {
    echo "<script>
        alert('ID tidak valid!');
        window.location.href='./?p=mahasiswa';
    </script>";
    exit;
}

// ✅ PERBAIKAN PENTING: Ubah id_mhs menjadi id (sesuai struktur database)
$sql = "DELETE FROM mhs WHERE id = $idx";
if ($db->query($sql)) {
    echo "<script>
        alert('Data Mahasiswa Berhasil Dihapus');
        window.location.href='./?p=mahasiswa';
    </script>";
} else {
    // Debug error
    echo "<script>
        alert('Data Mahasiswa Gagal Dihapus. Error: " . addslashes($db->error) . "');
        console.log('SQL Error:', '" . addslashes($db->error) . "');
        console.log('SQL Query:', '" . addslashes($sql) . "');
        window.location.href='./?p=mahasiswa';
    </script>";
}

$db->close();
?>