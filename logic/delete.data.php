<?php
require '../config/koneksi.php';
require '../components/session_protected.php';
session_start();

// pastikan data dikirim dari form hapus
if(isset($_POST['id_peserta']) && isset($_POST['id_tim'])){
    $id_peserta = $_POST['id_peserta'];
    $id_tim = $_POST['id_tim'];

    // hapus data peserta sesuai id
    $query = "DELETE FROM peserta WHERE id_peserta = '$id_peserta'";
    $delete = mysqli_query($koneksi, $query);

    if($delete){
        // jika berhasil, balik ke halaman pendaftaran tim terkait
        header("Location: ../pendaftaran.php?id_tim=$id_tim");

    }else{ echo "Gagal menghapus data: " . mysqli_error($koneksi); }
    
}else{
    // kalau form gak lengkap, balik aja
    header('Location: ../pendaftaran.php');
}
?>
