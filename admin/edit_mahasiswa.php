<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ./login.php");
    exit;
}

require_once "../config.php";

// PROSES UPDATE DATA (jika ada POST request)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $nim = $db->real_escape_string($_POST['nim']);
    $nama = $db->real_escape_string($_POST['nama']);
    $gender = $db->real_escape_string($_POST['gender']);
    $alamat = $db->real_escape_string($_POST['alamat']);
    $prodi = (int)$_POST['prodi'];
    
    // Update data
    $sql = "UPDATE mhs SET 
            nim = '$nim', 
            nama = '$nama', 
            gender = '$gender', 
            alamat = '$alamat', 
            id_prodi = $prodi 
            WHERE id = $id";
    
    if ($db->query($sql)) {
        echo "<script>
            alert('Data mahasiswa berhasil diupdate!');
            window.location.href='./?p=mahasiswa';
        </script>";
        exit;
    } else {
        $error = "Gagal update data: " . $db->error;
    }
}

// PROSES TAMPILKAN FORM EDIT (jika ada GET request)
$idx = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($idx <= 0) {
    echo "<script>
        alert('ID tidak valid!');
        window.location.href='./?p=mahasiswa';
    </script>";
    exit;
}

// Ambil data untuk diedit
$sql = "SELECT * FROM mhs WHERE id = $idx";
$result = $db->query($sql);

if ($result->num_rows == 0) {
    echo "<script>
        alert('Data mahasiswa tidak ditemukan!');
        window.location.href='./?p=mahasiswa';
    </script>";
    exit;
}

$row = $result->fetch_assoc();
$nim     = $row['nim'];
$nama    = $row['nama'];
$gender  = $row['gender'];
$alamat  = $row['alamat'];      
$prodi   = $row['id_prodi'];

$result->close();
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
                    <h3 class="mb-0">Edit Data Mahasiswa</h3>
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
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Form Edit Mahasiswa</h3>
                        </div>
                        <div class="card-body">
                            <!-- Tampilkan error jika ada -->
                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                            <?php endif; ?>
                            
                            <!-- Form Edit -->
                            <form method="POST" action="">
                                <input type="hidden" name="id" value="<?= $idx ?>">
                                
                                <div class="mb-3">
                                    <label for="nim" class="form-label">NIM</label>
                                    <input type="text" class="form-control" id="nim" name="nim" 
                                           value="<?= htmlspecialchars($nim) ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="nama" name="nama" 
                                           value="<?= htmlspecialchars($nama) ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Jenis Kelamin</label><br>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="laki" 
                                               value="boy" <?= $gender == 'boy' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="laki">Laki-laki</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="perempuan" 
                                               value="girl" <?= $gender == 'girl' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="perempuan">Perempuan</label>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat</label>
                                    <textarea class="form-control" id="alamat" name="alamat" 
                                              rows="3" required><?= htmlspecialchars($alamat) ?></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="prodi" class="form-label">Program Studi</label>
                                    <select class="form-control" id="prodi" name="prodi" required>
                                        <option value="1" <?= $prodi == 1 ? 'selected' : '' ?>>Informatika</option>
                                        <option value="2" <?= $prodi == 2 ? 'selected' : '' ?>>Arsitek</option>
                                        <option value="3" <?= $prodi == 3 ? 'selected' : '' ?>>Ilmu Lingkungan</option>
                                    </select>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <button type="submit" name="update" value="1" class="btn btn-primary">Update Data</button>
                                    <a href="./?p=mahasiswa" class="btn btn-secondary">Batal</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>