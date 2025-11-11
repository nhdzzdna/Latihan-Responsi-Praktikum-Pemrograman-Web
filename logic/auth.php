<?php
session_start();
require "../config/koneksi.php";

// LOGIN
if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if($username == "" || $password == ""){
        header("Location: ../login.php?status=gagal_login");
    }else{
        $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
        if(mysqli_num_rows($cek) > 0){
            $data = mysqli_fetch_assoc($cek);

            // simpan session
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['username'] = $data['username'];

            header("Location: ../index.php");

        }else{ header("Location: ../login.php?status=gagal_login"); }
    }
}

// REGISTER
elseif(isset($_POST['username']) && isset($_POST['password']) && isset($_POST['confirmPassword'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm    = $_POST['confirmPassword'];

    if($username == "" || $password == "" || $confirm == ""){ header("Location: ../register.php?status=gagal_mendaftar"); }
    elseif($password != $confirm){ header("Location: ../register.php?status=password_tidak_sama"); }
    else{
        $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
        
        if(mysqli_num_rows($cek) > 0){
            header("Location: ../register.php?status=gagal_mendaftar");
        }else{
            // simpan ke database
            $query = "INSERT INTO users (username, password, created_at) VALUES ('$username', '$password', NOW())";
            $result = mysqli_query($koneksi, $query);

            if($result){
                // ambil ulang data user-nya supaya bisa langsung login
                $ambil = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
                $data = mysqli_fetch_assoc($ambil);

                $_SESSION['id_user'] = $data['id_user'];
                $_SESSION['username'] = $data['username'];

                header("Location: ../index.php?status=berhasil_mendaftar");
            }else{
                header("Location: ../register.php?status=gagal_mendaftar");
            }
        }
    }
}

// kalau bukan login/register
else{
    header("Location: ../login.php");
}
?>
