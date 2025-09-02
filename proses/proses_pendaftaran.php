<?php
require_once "../config.php";

// Fungsi untuk menangani upload file (tidak berubah)
function uploadFile($fileKey, $uploadDir, $allowedTypes, $maxSize, $prefix) {
    if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] == 0) {
        $fileName = basename($_FILES[$fileKey]["name"]);
        $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $fileSize = $_FILES[$fileKey]["size"];
        if (!in_array($fileType, $allowedTypes)) return ['error' => "Tipe file {$fileKey} tidak diizinkan."];
        if ($fileSize > $maxSize) return ['error' => "Ukuran file {$fileKey} terlalu besar."];
        $newFileName = $prefix . '_' . time() . '_' . uniqid() . '.' . $fileType;
        if (move_uploaded_file($_FILES[$fileKey]["tmp_name"], $uploadDir . $newFileName)) {
            return ['success' => $newFileName];
        } else {
            return ['error' => "Gagal memindahkan file {$fileKey}."];
        }
    } else {
        return ['error' => "Tidak ada file {$fileKey} yang diupload atau terjadi error."];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil email dan nisn untuk divalidasi terlebih dahulu
    $email = $_POST['email'];
    $nisn = $_POST['nisn'];

    // --- VALIDASI DUPLIKAT (EMAIL & NISN) ---
    $sql_check = "SELECT id FROM calon_siswa WHERE email = ? OR nisn = ?";
    if ($stmt_check = $mysqli->prepare($sql_check)) {
        $stmt_check->bind_param("ss", $email, $nisn);
        $stmt_check->execute();
        $stmt_check->store_result();
        if ($stmt_check->num_rows > 0) {
            $stmt_check->close();
            $msg = urlencode("NISN atau Alamat Email sudah terdaftar. Silakan periksa kembali data Anda.");
            header("location: ../pendaftaran.php?status=gagal&msg={$msg}");
            exit();
        }
        $stmt_check->close();
    }
    // --- AKHIR VALIDASI ---

    $uploadDir = '../uploads/';
    $errorMessages = [];
    $uploadedFiles = [];

    // Proses upload file
    $foto = uploadFile('foto', $uploadDir, ['jpg', 'jpeg', 'png'], 1 * 1024 * 1024, 'foto');
    $ijazah = uploadFile('ijazah', $uploadDir, ['pdf', 'jpg', 'jpeg', 'png'], 2 * 1024 * 1024, 'ijazah');
    $nilai = uploadFile('nilai', $uploadDir, ['pdf', 'jpg', 'jpeg', 'png'], 2 * 1024 * 1024, 'nilai');

    if (isset($foto['error'])) $errorMessages[] = $foto['error']; else $uploadedFiles['foto'] = $foto['success'];
    if (isset($ijazah['error'])) $errorMessages[] = $ijazah['error']; else $uploadedFiles['ijazah'] = $ijazah['success'];
    if (isset($nilai['error'])) $errorMessages[] = $nilai['error']; else $uploadedFiles['nilai'] = $nilai['success'];

    if (!empty($errorMessages)) {
        foreach ($uploadedFiles as $file) {
            if (file_exists($uploadDir . $file)) unlink($uploadDir . $file);
        }
        $msg = urlencode(implode(' ', $errorMessages));
        header("location: ../pendaftaran.php?status=gagal&msg={$msg}");
        exit();
    }

    // Ambil sisa data dari form
    $nama_lengkap = $_POST['nama_lengkap'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $alamat = $_POST['alamat'];
    $nomor_telepon = $_POST['nomor_telepon'];
    $sekolah_asal = $_POST['sekolah_asal'];
    $pilihan_jurusan = $_POST['pilihan_jurusan'];
    $nama_ayah = $_POST['nama_ayah'];
    $pekerjaan_ayah = $_POST['pekerjaan_ayah'];
    $nama_ibu = $_POST['nama_ibu'];
    $pekerjaan_ibu = $_POST['pekerjaan_ibu'];

    // Simpan ke database
    $sql = "INSERT INTO calon_siswa (nisn, nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, alamat, nomor_telepon, email, sekolah_asal, pilihan_jurusan, nama_ayah, pekerjaan_ayah, nama_ibu, pekerjaan_ibu, path_foto, path_ijazah, path_nilai) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("ssssssssssssssssss", 
            $nisn, $nama_lengkap, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $agama, $alamat, $nomor_telepon, $email, $sekolah_asal, $pilihan_jurusan, $nama_ayah, $pekerjaan_ayah, $nama_ibu, $pekerjaan_ibu, $uploadedFiles['foto'], $uploadedFiles['ijazah'], $uploadedFiles['nilai']
        );
        
        if ($stmt->execute()) {
            header("location: ../pendaftaran.php?status=sukses");
        } else {
            $msg = urlencode("Gagal menyimpan data ke database.");
            header("location: ../pendaftaran.php?status=gagal&msg={$msg}");
        }
        $stmt->close();
    } else {
        $msg = urlencode("Gagal menyiapkan statement database.");
        header("location: ../pendaftaran.php?status=gagal&msg={$msg}");
    }

    $mysqli->close();

} else {
    header("location: ../pendaftaran.php");
    exit();
}
?>