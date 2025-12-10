<?php
require_once "../config.php";

// Inisialisasi variabel dengan nilai default
$keyword = isset($_POST['keyword']) ? $_POST['keyword'] : '';
$category = isset($_POST['category']) ? $_POST['category'] : 'nim';

// Query data
if (isset($_POST['cari'])) {
    if ($category == "nim") {
        $result = $db->query("SELECT * FROM mhs WHERE nim LIKE '%$keyword%'");
    } else if ($category == "nama") {
        $result = $db->query("SELECT * FROM mhs WHERE nama LIKE '%$keyword%'");
    } else if ($category == "gender") {
        $result = $db->query("SELECT * FROM mhs WHERE gender LIKE '%$keyword%'");
    } else {
        $result = $db->query("SELECT * FROM mhs");
    }
} else {
    $result = $db->query("SELECT * FROM mhs");
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Dashboard mahasiswa</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard admin</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Data Mahasiswa</h3>
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                  <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                  <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                </button>
                <button type="button" class="btn btn-tool" data-lte-toggle="card-remove" title="Remove">
                  <i class="bi bi-x-lg"></i>
                </button>
              </div>
            </div>
            
            <div class="card-body">
              <div class="mb-3">
                <a href="./?p=add-mhs" class="btn btn-primary btn-sm">+ Mahasiswa</a>
                
                <div class="float-end">
                  <form method="post" action="./?p=mahasiswa" class="d-inline-flex">
                    <input type='text' name='keyword' placeholder="Masukan kata kunci" value="<?= htmlspecialchars($keyword) ?>" class="form-control form-control-sm me-2">
                    <select name="category" class="form-select form-select-sm me-2">
                      <option value="nim" <?= $category == "nim" ? "selected" : "" ?>>NIM</option>
                      <option value="nama" <?= $category == "nama" ? "selected" : "" ?>>Nama</option>
                      <option value="gender" <?= $category == "gender" ? "selected" : "" ?>>Gender</option>
                    </select>
                    <input type='submit' name='cari' value='Cari' class="btn btn-primary btn-sm">
                  </form>
                </div>
              </div>
              
              <table class="table table-striped table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th>Gender</th>
                    <th>Alamat</th>
                    <th>Waktu</th>
                    <th>Opsi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $no = 0;
                  // ✅ PERBAIKAN: Cek apakah query berhasil
                  if ($result && $result->num_rows > 0) {
                      // ✅ PERBAIKAN: Loop menggunakan fetch_assoc()
                      while ($d = $result->fetch_assoc()) {
                          $no++;
                          // Konversi id_prodi ke nama prodi
                          switch ($d['id_prodi']) {
                              case '1':
                                  $prodi = 'Informatika';
                                  break;
                              case '2':
                                  $prodi = 'Arsitek';
                                  break;
                              case '3':
                                  $prodi = 'Ilmu Lingkungan';
                                  break;
                              default:
                                  $prodi = 'Tidak diketahui';
                          }
                          
                          // ✅ PERBAIKAN: Pastikan id_mhs ada
                          $id_mhs = isset($d['id']) ? $d['id'] : 0;
                          
                          echo "<tr>
                                  <td>$no</td>
                                  <td>{$d['nim']}</td>
                                  <td>{$d['nama']}</td> 
                                  <td>$prodi</td>
                                  <td>{$d['gender']}</td>
                                  <td>{$d['alamat']}</td>
                                  <td>{$d['tanggal']}</td>
                                  <td>
                                      <a href='./?p=detail-mhs&id=$id_mhs' class='btn btn-xs btn-primary'>Detail</a>
                                      <a href='./?p=edit-mhs&id=$id_mhs' class='btn btn-xs btn-warning'>Edit</a> 
                                      <a href='./?p=hapus-mhs&id=$id_mhs' class='btn btn-xs btn-danger' onclick=\"return confirm('Yakin ingin menghapus data mahasiswa ini?')\">Hapus</a>
                                  </td>
                                </tr>";
                      }
                  } else {
                      echo "<tr><td colspan='8' class='text-center'>Tidak ada data mahasiswa</td></tr>";
                  }
                  
                  // ✅ Tutup result set
                  if ($result) {
                      $result->close();
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>