<?php
require_once "../config.php";

// ✅ PERBAIKAN: Inisialisasi variabel dengan nilai default
$keyword = isset($_POST['keyword']) ? $_POST['keyword'] : '';
$category = isset($_POST['category']) ? $_POST['category'] : 'nid';

// ✅ PERBAIKAN: Gunakan SATU variabel untuk data
if (isset($_POST['cari'])) {
    // Escape input untuk keamanan
    $keyword_escaped = $db->real_escape_string($keyword);
    
    if ($category == "nid") {
        $data = $db->query("SELECT * FROM dosen WHERE nid LIKE '%$keyword_escaped%'");
    } else if ($category == "nama") {
        $data = $db->query("SELECT * FROM dosen WHERE nama LIKE '%$keyword_escaped%'");
    } else if ($category == "gender") {
        $data = $db->query("SELECT * FROM dosen WHERE gender LIKE '%$keyword_escaped%'");
    } else if ($category == "status") {
        $data = $db->query("SELECT * FROM dosen WHERE status LIKE '%$keyword_escaped%'");
    } else {
        $data = $db->query("SELECT * FROM dosen");
    }
} else {
    $data = $db->query("SELECT * FROM dosen");
}

// Debug: cek jumlah data
// echo "<!-- DEBUG: Jumlah data = " . $data->num_rows . " -->";
?>

<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <!--begin::Col-->
        <div class="col-sm-6">
          <h3 class="mb-0">Dashboard dosen</h3>
        </div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard admin</li>
          </ol>
        </div>
        <!--end::Col-->
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content Header-->
  <!--begin::App Content-->
  <div class="app-content">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <!--begin::Col-->
        <div class="col-12">
          <!--begin::Card-->
          <div class="card">
            <!--begin::Card Header-->
            <div class="card-header">
              <!--begin::Card Title-->
              <h3 class="card-title">Dashboard Admin</h3>
              <!--end::Card Title-->
              <!--begin::Card Toolbar-->
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                  <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                  <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                </button>
                <button
                  type="button"
                  class="btn btn-tool"
                  data-lte-toggle="card-remove"
                  title="Remove">
                  <i class="bi bi-x-lg"></i>
                </button>
              </div>
              <!--end::Card Toolbar-->
            </div>
            <!--end::Card Header-->
            <!--begin::Card Body-->
            <div class="card-body">
              <div class="mb-3">
                <a href="./?p=add-dosen" class="btn btn-primary btn-sm">+ Dosen</a>
                
                <div class="float-end">
                  <form method="post" action="./?p=dosen" class="d-inline-flex">
                    <input type='text' name='keyword' placeholder="Masukan kata kunci" 
                           value="<?= htmlspecialchars($keyword) ?>" 
                           class="form-control form-control-sm me-2">
                    <select name="category" class="form-select form-select-sm me-2">
                      <option value="nid" <?= $category == "nid" ? "selected" : "" ?>>NID</option>
                      <option value="nama" <?= $category == "nama" ? "selected" : "" ?>>Nama</option>
                      <option value="gender" <?= $category == "gender" ? "selected" : "" ?>>Gender</option>
                      <option value="status" <?= $category == "status" ? "selected" : "" ?>>Status</option>
                    </select>
                    <input type='submit' name='cari' value='Cari' class="btn btn-primary btn-sm">
                  </form>
                </div>
              </div>
              
              <div class="table-responsive">
                <table class="table table-striped table-hover">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>NID</th>
                      <th>Nama</th>
                      <th>Gender</th>
                      <th>Alamat</th>
                      <th>Gelar</th>
                      <th>Status</th>
                      <th>Tanggal</th>
                      <th>Opsi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    // ✅ PERBAIKAN: Inisialisasi $no
                    $no = 0;
                    
                    // ✅ PERBAIKAN: Cek apakah data ada
                    if ($data && $data->num_rows > 0) {
                      // Gunakan fetch_assoc() untuk loop
                      while ($d = $data->fetch_assoc()) {
                        $no++;
                        
                        // Konversi gelar
                        if ($d['gelar'] == 1) {
                          $gelar = "S.kom";
                        } elseif ($d['gelar'] == 2) {
                          $gelar = "S.I";
                        } else {
                          $gelar = "Tidak diketahui";
                        }
                    ?>
                      <tr>
                        <td><?= $no ?></td>
                        <td><?= htmlspecialchars($d['nid']) ?></td>
                        <td><?= htmlspecialchars($d['nama']) ?></td>
                        <td><?= htmlspecialchars($d['gender']) ?></td>
                        <td><?= htmlspecialchars($d['alamat']) ?></td>
                        <td><?= htmlspecialchars($gelar) ?></td>
                        <td>
                          <?php if($d['status'] == 'aktif'): ?>
                            <span class="badge bg-success">Aktif</span>
                          <?php else: ?>
                            <span class="badge bg-danger">Nonaktif</span>
                          <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($d['tanggal']) ?></td>
                        <td>
                          <!-- ✅ PERBAIKAN: Tambahkan link dengan parameter id -->
                          <a href='./?p=detail-dosen&id=<?= $d['id'] ?>' 
                             class='btn btn-xs btn-primary'>Detail</a>
                          <a href='./?p=edit-dosen&id=<?= $d['id'] ?>' 
                             class='btn btn-xs btn-warning'>Edit</a>
                          <a href='./?p=hapus-dosen&id=<?= $d['id'] ?>' 
                             class='btn btn-xs btn-danger'
                             onclick="return confirm('Yakin ingin menghapus dosen ini?')">Delete</a>
                        </td>
                      </tr>
                    <?php 
                      }
                    } else {
                      echo '<tr><td colspan="9" class="text-center">Tidak ada data dosen</td></tr>';
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
            <!--end::Card Body-->
          </div>
          <!--end::Card-->
        </div>
        <!--end::Col-->
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content-->
</main>