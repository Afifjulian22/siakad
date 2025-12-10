<?php
// Kode ini HARUS di atas, tidak boleh ada output sebelumnya
ini_set('display_errors', 1);
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

require_once '../config.php';

$id = (int)($_GET['id'] ?? 0);

// Debug: Cek apakah ID ada
if (!$id) {
    echo '<div class="alert alert-danger m-3">Error: ID dosen tidak valid.</div>';
    echo '<a href="./?p=dosen" class="btn btn-secondary m-3">Kembali ke Daftar Dosen</a>';
    return;
}

try {
    // ✅ PERBAIKAN: Query tabel DOSEN, bukan mhs
    $stmt = $db->prepare("SELECT * FROM dosen WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $dosen = $result->fetch_assoc();
    
    if (!$dosen) {
        echo '<div class="alert alert-warning m-3">Data dosen tidak ditemukan.</div>';
        echo '<a href="./?p=dosen" class="btn btn-secondary m-3">Kembali ke Daftar Dosen</a>';
        return;
    }
} catch (Exception $e) {
    echo '<div class="alert alert-danger m-3">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
    return;
}

// Helper functions untuk DOSEN
function e($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function jk_label($jk){
    if ($jk === 'male' || $jk === 'boy') return 'Laki-laki';
    if ($jk === 'female' || $jk === 'girl') return 'Perempuan';
    return '-';
}
function gelar_label($gelar){
    if ($gelar == 1) return 'S.Kom';
    if ($gelar == 2) return 'S.I';
    return '-';
}
function status_label($status){
    if ($status === 'aktif') return '<span class="badge bg-success">Aktif</span>';
    if ($status === 'nonaktif') return '<span class="badge bg-danger">Nonaktif</span>';
    return '-';
}
?>

<div class="content-wrapper p-4">
  <section class="content-header mb-3">
    <h3>Detail Dosen</h3>
  </section>

  <section class="content">
    <div class="card shadow-sm">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail: <?= e($dosen['nama']) ?></h5>
        
      </div>

      <div class="card-body">
        <table class="table table-bordered">
          <tr><th width="30%">ID</th><td><?= e($dosen['id']) ?></td></tr>
          <tr><th>NID</th><td><?= e($dosen['nid']) ?></td></tr>
          <tr><th>Nama Lengkap</th><td><?= e($dosen['nama']) ?></td></tr>
          <tr><th>Jenis Kelamin</th><td><?= e(jk_label($dosen['gender'])) ?></td></tr>
          <tr><th>Alamat</th><td><?= nl2br(e($dosen['alamat'])) ?></td></tr>
          <tr><th>Gelar</th><td><?= e(gelar_label($dosen['gelar'])) ?></td></tr>
          <tr><th>Status</th><td><?= status_label($dosen['status']) ?></td></tr>
          <tr><th>Tanggal Input</th><td><?= e($dosen['tanggal']) ?></td></tr>
        </table>

        <div class="mt-3 d-flex gap-2">
          <a href="./?p=dosen" class="btn btn-secondary btn-sm">Kembali</a>
          <a href="./?p=edit-dosen&id=<?= $dosen['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
          <a href="./?p=hapus-dosen&id=<?= $dosen['id'] ?>" class="btn btn-danger btn-sm"
             onclick="return confirm('Yakin ingin menghapus data dosen ini?')">Hapus</a>
        </div>
      </div>
    </div>
  </section>
</div>