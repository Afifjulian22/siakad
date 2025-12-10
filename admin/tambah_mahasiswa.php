<?php
require_once "../config.php";
$data = $db->query("SELECT * FROM mhs");

if (isset($_POST['submit'])) {
    // Ambil data dari form
    $nim     = $_POST['tnim'];
    $nama    = $_POST['tnama'];
    $gender  = $_POST['gender'];
    $alamat  = $_POST['alamat'];
    $prodi   = $_POST['prodi'];
    $tanggal = date('Y-m-d H:i:s');

    // $send -> $db -> $query("INSERT INTO mhs (   nim, nama, gender, alamat, id_prodi, tanggal) VALUES ( '$nim', '$nama', '$gender', '$alamat', '$prodi', '$tanggal')");  
    // Siapkan statement
    $input = $db->prepare("INSERT INTO mhs (nim, nama, gender, alamat, id_prodi, tanggal) VALUES (?, ?, ?, ?, ?, ?)");
    $input->bind_param("ssssis", $nim, $nama, $gender, $alamat, $prodi, $tanggal);


     if ($input->execute()) {
        // ✅ PERBAIKAN: Tambahkan alert sebelum redirect
        echo "<script>
            alert('Data mahasiswa berhasil disimpan!');
            window.location.href='./?p=mahasiswa';
        </script>";
        exit; // ⬅️ PENTING: Tambahkan exit setelah redirect
    } else {
        $error = "Gagal menyimpan data: " . $input->error;
        // Tampilkan error jika perlu
        echo "<div class='alert alert-danger'>$error</div>";
    }

    $input->close();

    // Tutup statement
    // $input->close();
}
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
                    <h3 class="mb-0">Tambah Mahasiswa</h3>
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
                            <h3 class="card-title"></h3>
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
                        <table class="table table-striped table-hover">
                            <form action="#" method="post">
                                <tr>
                                    <td>NIM</td>
                                    <td><input class="form-control" type="number" name="tnim" id="" placeholder="Masukan NIM" required value="<?= $nim ?>"></td>
                                </tr>
                                <tr>
                                    <td>Nama mahasiswa</td>
                                    <td><input class="form-control" type="text" name="tnama" id="" placeholder="Masukan Nama" required value="<?= $nama ?>"></td>
                                </tr>
                                <tr>
                                    <td>Gender</td>
                                    <td>
                                        <input type="radio" name="gender" id="" value="boy" <?php if ($gender == 'boy') {
                                                                                                echo 'checked';
                                                                                            } ?>><label> laki-laki</label>
                                        <input type="radio" name="gender" id="" value="girl" <?php if ($gender == 'girl') {
                                                                                                    echo 'checked';
                                                                                                } ?>><label> Perempuan</label>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label>Alamat</label></td>
                                    <td><textarea name="alamat" id="alamat" class="form-control"><?= $alamat ?></textarea></td>
                                </tr>

                                <tr>
                                    <td>Program studi </td>
                                    <td><select name="prodi" id="" class="form-control">
                                            <option value="">--pilih program studi--</option>
                                            <option value="1"
                                                <?php
                                                if ($prodi == 1) {
                                                    echo "selected";
                                                }
                                                ?>>Informatika</option>
                                            <option value="2"
                                                <?php
                                                if ($prodi == 2) {
                                                    echo "selected";
                                                }
                                                ?>>Arsitek</option>
                                            <option value="3"
                                                <?php
                                                if ($prodi == 3) {
                                                    echo "selected";
                                                }
                                                ?>>ilmu lingkungan</option>
                                        </select>
                                    </td>
                                </tr>

                                <tr>
                                    <td></td>
                                    <td colspan="2">
                                        <input class="btn btn-success" type="submit" name="submit" value="Simpan">
                                    </td>
                                </tr>

                            </form>
                        </table>
                        <!--end::Col-->
                        <!--begin::Col-->

                        <!--end::App Content-->
</main>