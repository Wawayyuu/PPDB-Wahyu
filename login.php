<?php
// Cek jika user sudah login, redirect ke halaman yang sesuai
session_start();
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    if($_SESSION["role"] == "admin"){
        header("location: admin.php");
    } else {
        // Redirect untuk siswa jika ada halaman siswa
        header("location: index.php"); 
    }
    exit;
}

include 'header.php'; 
?>

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card card-body bg-light mt-5">
            <h2>Login</h2>
            <p>Silakan isi form untuk login.</p>
            <?php 
            if(isset($_GET['error'])){
                echo '<div class="alert alert-danger">Username atau password salah.</div>';
            }
            ?>
            <form action="proses/proses_login.php" method="post">
                <div class="form-group mb-3">
                    <label for="username">Username: <sup>*</sup></label>
                    <input type="text" name="username" class="form-control form-control-lg" required>
                </div>    
                <div class="form-group mb-3">
                    <label for="password">Password: <sup>*</sup></label>
                    <input type="password" name="password" class="form-control form-control-lg" required>
                </div>
                <div class="row">
                    <div class="col">
                        <input type="submit" value="Login" class="btn btn-success btn-block">
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
