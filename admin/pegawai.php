<?php
require_once "../config.php";
$data = $db->query("SELECT * FROM pegawai");
// var_dump($data);
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col-sm-6"><h3 class="mb-0">Dashboard pegawai</h3></div>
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
                        title="Remove"
                      >
                        <i class="bi bi-x-lg"></i>
                      </button>
                    </div>
                    <!--end::Card Toolbar-->
                  </div>
                  <!--end::Card Header-->
                  <!--begin::Card Body-->
                  <table class="table table-striped table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>NID</th>
                    <th>Nama</th>
                    <th>Gender</th>
                    <th>Alamat</th>
                    <th>Devisi</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>0psi</th>
                  </tr>
                </thead>
                <tbody> 
                  <?php foreach ($data as $d) {
                          $no++;
                          if ($d['devisi'] == 1) {
                            $devisi = "kebersihan";
                          } elseif ($d['devisi'] == 2) {
                            $devisi = "keamanan";
                          } 
                          elseif ($d['devisi'] == 3) {
                            $devisi = "administrasi";
                          }
                          else {
                            $devisi = "Tidak diketahui";
                          }
                          echo "<tr><td>$no</td><td>$d[nik]</td><td>$d[nama]</td><td> $d[gender]</td> <td>$d[alamat]</td> <td>$devisi</td> <td>$d[status]</td><td>$d[tanggal]</td>
                          <td> <a href='#' class='btn btn-xs btn-primary'>detail</a>  <a href='#' class='btn btn-xs btn-warning'>Edit</a> <a href='#' class='btn btn-xs btn-danger'>Delete</a> </td></tr>";
                        } ?>
                </tbody>
              </table>
                      <!--end::Col-->
                      <!--begin::Col-->
                    
        <!--end::App Content-->
      </main>