<?php
session_start();

// Fungsi untuk cek login
function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ./login.php");
        exit;
    }
}

// Fungsi untuk logout
function logout() {
    session_destroy();
    header("Location: ./login.php");
    exit;
}
?>