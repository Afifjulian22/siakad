<?php
require_once "../config.php";

/* ===============================
   INISIALISASI VARIABEL
================================ */
$nid = $nama = $gender = $alamat = $gelar = $status = "";

/* ===============================
   PROSES SIMPAN DATA
================================ */
if (isset($_POST['submit'])) {

    $nid     = $_POST['tnid'];
    $nama    = $_POST['tnama'];
    $gender  = $_POST['gender'];   // male / female
    $alamat  = $_POST['alamat'];
    $gelar   = $_POST['gelar'];    // 1 / 2
    $status  = $_POST['status'];   // aktif / nonaktif
    $tanggal = date('Y-m-d');      // SESUAI database

    $stmt = $db->prepare(
        "INSERT INTO dosen (nid, nama, gender, alamat, gelar, status, tanggal)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssssiss",
        $nid,
        $nama,
        $gender,
        $alamat,
        $gelar,
        $status,
        $tanggal
    );

    if ($stmt->execute()) {
        echo "<script>
            alert('Data dosen berhasil disimpan');
            window.location.href='./?p=dosen';
        </script>";
        exit;
    } else {
        echo "<div class='alert alert-danger'>
            Gagal menyimpan data: {$stmt->error}
        </div>";
    }

    $stmt->close();
}
?>

<main class="app-main">
    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">

                    <h4 class="mb-3">Tambah Dosen</h4>

                    <form method="post">

                        <div class="mb-3">
                            <label>NID</label>
                            <input type="number" name="tnid" class="form-control" required
                                   value="<?= $nid ?>">
                        </div>

                        <div class="mb-3">
                            <label>Nama Dosen</label>
                            <input type="text" name="tnama" class="form-control" required
                                   value="<?= $nama ?>">
                        </div>

                        <div class="mb-3">
                            <label>Gender</label><br>
                            <input type="radio" name="gender" value="male"
                                <?= ($gender == 'male') ? 'checked' : '' ?>> Laki-laki
                            <input type="radio" name="gender" value="female"
                                <?= ($gender == 'female') ? 'checked' : '' ?>> Perempuan
                        </div>

                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control"><?= $alamat ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label>Gelar</label>
                            <select name="gelar" class="form-control" required>
                                <option value="">-- Pilih Gelar --</option>
                                <option value="1" <?= ($gelar == 1) ? 'selected' : '' ?>>S.Kom</option>
                                <option value="2" <?= ($gelar == 2) ? 'selected' : '' ?>>S.I</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Status</label><br>
                            <input type="radio" name="status" value="aktif"
                                <?= ($status == 'aktif') ? 'checked' : '' ?>> Aktif
                            <input type="radio" name="status" value="nonaktif"
                                <?= ($status == 'nonaktif') ? 'checked' : '' ?>> Nonaktif
                        </div>

                        <button type="submit" name="submit" class="btn btn-success">
                            Simpan
                        </button>

                        <a href="./?p=dosen" class="btn btn-secondary">
                            Kembali
                        </a>

                    </form>

                </div>
            </div>
        </div>
    </div>
</main>
