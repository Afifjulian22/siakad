<?php 

$p=$_GET['p'];

switch($p){
    case 'detail-mhs':
        require_once 'detail_mahasiswa.php';
        break;
    case 'edit-mhs':
        require_once 'edit_mahasiswa.php';
        break;
    case 'hapus-mhs':
        require_once 'hapus_mahasiswa.php';
        break;
    case 'add-mhs':
        require_once 'tambah_mahasiswa.php';
        break;
    case 'mahasiswa':
        require_once 'mahasiswa.php';
        break;
    case 'dosen':
        require_once 'dosen.php';
        break;
    case 'add-dosen':
        require_once 'tambah_dosen.php';
        break;
    case 'detail-dosen':
        require_once 'detail_dosen.php';
        break;
    case 'edit-dosen':
        require_once 'edit_dosen.php';
        break;
    case 'hapus-dosen':
        require_once 'hapus_dosen.php';
        break;
    case 'pegawai':
        require_once 'pegawai.php';
        break;
       
    case 'gantipwd':
        require_once 'gantipassword.php';
        break;
    default:
        require_once 'dashboard.php';
        break;
}
?>