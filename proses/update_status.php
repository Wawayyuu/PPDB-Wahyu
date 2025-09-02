<?php
session_start();
require_once "../config.php";

// Cek jika user tidak login atau bukan admin, redirect ke halaman login
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'admin'){
    header("location: ../login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $status = $_POST['status'];

    // Validasi status
    $allowed_statuses = ['Menunggu Keputusan', 'Diterima', 'Ditolak'];
    if (!in_array($status, $allowed_statuses)) {
        header("location: ../admin.php?update=gagal");
        exit();
    }

    $sql = "UPDATE calon_siswa SET status_penerimaan = ? WHERE id = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("si", $status, $id);

        if ($stmt->execute()) {
            // Berhasil
            header("location: ../admin.php?update=sukses");
        } else {
            // Gagal
            header("location: ../admin.php?update=gagal");
        }
        $stmt->close();
    } else {
        header("location: ../admin.php?update=gagal");
    }

    $mysqli->close();
} else {
    header("location: ../admin.php");
    exit();
}
?>