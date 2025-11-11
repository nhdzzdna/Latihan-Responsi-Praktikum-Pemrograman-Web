<?php
require '../config/koneksi.php';
require '../components/session_protected.php';
session_start();

// pastikan data dikirim dari form edit
if(isset($_POST['id_peserta']) && isset($_POST['nama']) && isset($_POST['nomer_hp']) && isset($_POST['email']) && isset($_POST['id_tim'])){
    $id_peserta = $_POST['id_peserta'];
    $nama = trim($_POST['nama']);
    $nomer_hp = trim($_POST['nomer_hp']);
    $email = trim($_POST['email']);
    $id_tim = $_POST['id_tim'];

    // validasi: pastikan tidak kosong
    if($nama != '' && $nomer_hp != '' && $email != ''){
        $query = "UPDATE peserta SET nama = '$nama', nomer_hp = '$nomer_hp', email = '$email' WHERE id_peserta = '$id_peserta'";
        $update = mysqli_query($koneksi, $query);

        if($update){
            // setelah update, balik ke halaman pendaftaran tim yang sama
            header("Location: ../pendaftaran.php?id_tim=$id_tim");
        }else{
            echo "Gagal mengupdate data: " . mysqli_error($koneksi);
        }

    }else{ echo "Semua field wajib diisi!"; }
    
}else{
    // kalau akses langsung tanpa form
    header('Location: ../pendaftaran.php');
}
?>
