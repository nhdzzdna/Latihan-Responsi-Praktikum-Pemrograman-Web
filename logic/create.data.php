<?php
require '../config/koneksi.php';
require '../components/session_protected.php';
session_start();

// Cek apakah data dikirim lewat form
if(isset($_POST['nama']) && isset($_POST['nomer_hp']) && isset($_POST['email']) && isset($_POST['id_tim'])){
    $nama = trim($_POST['nama']);
    $nomer_hp = trim($_POST['nomer_hp']);
    $email = trim($_POST['email']);
    $id_tim = $_POST['id_tim'];
    $id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 'NULL';

    // Validasi: pastikan semua field tidak kosong
    if($nama != '' && $nomer_hp != '' && $email != ''){
        $query = "INSERT INTO peserta (nama, nomer_hp, email, id_user, id_tim)
                  VALUES ('$nama', '$nomer_hp', '$email', $id_user, '$id_tim')";
        $insert = mysqli_query($koneksi, $query);

        if($insert){ header("Location: ../pendaftaran.php?id_tim=$id_tim"); }
        else{ echo "Gagal menambahkan data: " . mysqli_error($koneksi); }

    }else{ echo "Semua field wajib diisi!"; }
    
}else{ header('Location: ../pendaftaran.php'); }
?>
