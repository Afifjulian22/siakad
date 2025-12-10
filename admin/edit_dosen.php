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
    $nid = $db->real_escape_string($_POST['nid']);
    $nama = $db->real_escape_string($_POST['nama']);
    $gender = $db->real_escape_string($_POST['gender']);
    $alamat = $db->real_escape_string($_POST['alamat']);
    $gelar = (int)$_POST['gelar'];
    $status = $db->real_escape_string($_POST['status']);
    
    // Update data DOSEN
    $sql = "UPDATE dosen SET 
            nid = '$nid', 
            nama = '$nama', 
            gender = '$gender', 
            alamat = '$alamat', 
            gelar = $gelar,
            status = '$status'
            WHERE id = $id";
    
    if ($db->query($sql)) {
        echo "<script>
            alert('Data dosen berhasil diupdate!');
            window.location.href='./?p=dosen';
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
        alert('ID dosen tidak valid!');
        window.location.href='./?p=dosen';
    </script>";
    exit;
}

// Ambil data dosen untuk diedit
$sql = "SELECT * FROM dosen WHERE id = $idx";
$result = $db->query($sql);

if ($result->num_rows == 0) {
    echo "<script>
        alert('Data dosen tidak ditemukan!');
        window.location.href='./?p=dosen';
    </script>";
    exit;
}

$row = $result->fetch_assoc();
$nid     = $row['nid'];
$nama    = $row['nama'];
$gender  = $row['gender'];
$alamat  = $row['alamat'];      
$gelar   = $row['gelar'];
$status  = $row['status'];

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
                    <h3 class="mb-0">Edit Data Dosen</h3>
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
                            <h3 class="card-title">Form Edit Dosen</h3>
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
                                    <label for="nid" class="form-label">NID</label>
                                    <input type="text" class="form-control" id="nid" name="nid" 
                                           value="<?= htmlspecialchars($nid) ?>" required>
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
                                               value="male" <?= $gender == 'male' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="laki">Laki-laki</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="perempuan" 
                                               value="female" <?= $gender == 'female' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="perempuan">Perempuan</label>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat</label>
                                    <textarea class="form-control" id="alamat" name="alamat" 
                                              rows="3" required><?= htmlspecialchars($alamat) ?></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="gelar" class="form-label">Gelar</label>
                                    <select class="form-control" id="gelar" name="gelar" required>
                                        <option value="">-- Pilih Gelar --</option>
                                        <option value="1" <?= $gelar == 1 ? 'selected' : '' ?>>S.Kom</option>
                                        <option value="2" <?= $gelar == 2 ? 'selected' : '' ?>>S.I</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Status</label><br>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status" id="aktif" 
                                               value="aktif" <?= $status == 'aktif' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="aktif">Aktif</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status" id="nonaktif" 
                                               value="nonaktif" <?= $status == 'nonaktif' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="nonaktif">Nonaktif</label>
                                    </div>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <button type="submit" name="update" value="1" class="btn btn-primary">Update Data</button>
                                    <a href="./?p=dosen" class="btn btn-secondary">Batal</a>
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