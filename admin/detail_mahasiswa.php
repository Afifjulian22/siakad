<?php
// Kode ini HARUS di atas, tidak boleh ada output sebelumnya
ini_set('display_errors', 1);
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Debug: Tampilkan parameter yang diterima
echo "<!-- DEBUG: GET parameters = ";
print_r($_GET);
echo " -->";

echo "<!-- DEBUG: id parameter = " . ($_GET['id'] ?? 'NULL') . " -->";
require_once '../config.php';

$id = (int)($_GET['id'] ?? 0);

// Debug: Cek apakah ID ada
if (!$id) {
    // Tampilkan pesan error
    echo '<div class="alert alert-danger m-3">Error: ID mahasiswa tidak valid.</div>';
    echo '<a href="./?p=mahasiswa" class="btn btn-secondary m-3">Kembali ke Daftar Mahasiswa</a>';
    return;
}

try {
    // ✅ PERBAIKAN: Ubah id_mhs menjadi id (sesuai database)
    $stmt = $db->prepare("SELECT id, nim, nama, gender, alamat, id_prodi, tanggal FROM mhs WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $mhs = $result->fetch_assoc();
    
    if (!$mhs) {
        echo '<div class="alert alert-warning m-3">Data mahasiswa tidak ditemukan.</div>';
        echo '<a href="./?p=mahasiswa" class="btn btn-secondary m-3">Kembali ke Daftar Mahasiswa</a>';
        return;
    }
} catch (Exception $e) {
    echo '<div class="alert alert-danger m-3">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
    return;
}

function e($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function jk_label($jk){
    if ($jk === 'boy') return 'Laki-laki';
    if ($jk === 'girl') return 'Perempuan';
    return '-';
}
function prodi_label($prodi){
    if ($prodi == 1) return 'Informatika';
    if ($prodi == 2) return 'Arsitektur';
    if ($prodi == 3) return 'Ilmu Lingkungan';
    return '-';
}
?>

<div class="content-wrapper p-4">
  <section class="content-header mb-3">
    <h3>Detail Mahasiswa</h3>
  </section>

  <section class="content">
    <div class="card shadow-sm">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail: <?= e($mhs['nama']) ?></h5>
       
      </div>

      <div class="card-body">
        <table class="table table-bordered">
          <tr><th width="30%">ID</th><td><?= e($mhs['id']) ?></td></tr> <!-- ✅ PERBAIKAN: id bukan id_mhs -->
          <tr><th>NIM</th><td><?= e($mhs['nim']) ?></td></tr>
          <tr><th>Nama</th><td><?= e($mhs['nama']) ?></td></tr>
          <tr><th>Jenis Kelamin</th><td><?= e(jk_label($mhs['gender'])) ?></td></tr>
          <tr><th>Alamat</th><td><?= (e($mhs['alamat'])) ?></td></tr>
          <tr><th>Program Studi</th><td><?= e(prodi_label($mhs['id_prodi'])) ?></td></tr>
          <tr><th>Tanggal Input</th><td><?= e($mhs['tanggal']) ?></td></tr>
        </table>

        <div class="mt-3 d-flex gap-2">
           <a href="./?p=mahasiswa" class="btn btn-secondary btn-sm">Kembali</a>
          <a href="./?p=edit-mhs&id=<?= $mhs['id'] ?>" class="btn btn-warning btn-sm">Edit</a> <!-- ✅ PERBAIKAN: id bukan id_mhs -->
          <a href="./?p=hapus-mhs&id=<?= $mhs['id'] ?>" class="btn btn-danger btn-sm" ✅ PERBAIKAN: id bukan id_mhs
             onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
        </div>
      </div>
    </div>
  </section>
</div>