<?php
// Mulai session
session_start();

// Include file config
require_once "../config.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT id, username, password, role FROM users WHERE username = ?";

    if($stmt = $mysqli->prepare($sql)){
        $stmt->bind_param("s", $param_username);
        $param_username = $username;
        
        if($stmt->execute()){
            $stmt->store_result();
            
            if($stmt->num_rows == 1){                    
                $stmt->bind_result($id, $username, $db_password, $role);
                if($stmt->fetch()){
                    // Verifikasi password menggunakan MD5
                    if(md5($password) === $db_password){
                        session_start();
                        
                        $_SESSION["loggedin"] = true;
                        $_SESSION["id"] = $id;
                        $_SESSION["username"] = $username;
                        $_SESSION["role"] = $role;                            
                        
                        // Redirect ke halaman admin
                        header("location: ../admin.php");
                        exit;
                    } else{
                        // Password salah
                        header("location: ../login.php?error=1");
                    }
                }
            } else{
                // Username tidak ditemukan
                header("location: ../login.php?error=1");
            }
        } else{
            echo "Oops! Something went wrong. Please try again later.";
        }

        $stmt->close();
    }
    
    $mysqli->close();
} else {
    header("location: ../login.php");
    exit();
}
?>