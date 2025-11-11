<?php 
require './config/koneksi.php';
require 'components/components.php';
require './components/session_protected.php';

// Ambil id_tim dari halaman sebelumnya atau dari session
if(isset($_POST['id_tim'])){
    $id_tim = $_POST['id_tim'];
    $_SESSION['id_tim'] = $id_tim; 
} elseif(isset($_SESSION['id_tim'])){
    $id_tim = $_SESSION['id_tim'];
}else{
    header('Location: pilih_tim.php');
}

// Ambil data tim berdasarkan id_tim
$queryTim = mysqli_query($koneksi, "SELECT * FROM tim WHERE id_tim = '$id_tim'");
$tim = mysqli_fetch_assoc($queryTim);

// Proses tambah peserta
if(isset($_POST['nama']) && isset($_POST['nomer_hp']) && isset($_POST['email'])){
    $nama = trim($_POST['nama']);
    $nomer_hp = trim($_POST['nomer_hp']);
    $email = trim($_POST['email']);

    // validasi agar tidak kosong
    if($nama != '' && $nomer_hp != '' && $email != ''){
        $id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 'NULL';
        $insert = mysqli_query($koneksi, "INSERT INTO peserta (nama, nomer_hp, email, id_user, id_tim) VALUES ('$nama', '$nomer_hp', '$email', $id_user, '$id_tim')");
    }
}

// Ambil data peserta berdasarkan tim dan user yang login
$id_user = $_SESSION['id_user'];
$queryPeserta = mysqli_query($koneksi, "SELECT * FROM peserta WHERE id_tim = '$id_tim' AND id_user = '$id_user'");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php head('Pendaftaran Peserta') ?>
</head>

<body>
    <?php navbar() ?>

    <section class="container mt-3 w-100">
        <div class="d-flex gap-3 bg-body-secondary p-3">
            
            <!-- SISI KIRI -->
            <div class="w-25">
                <div class="mb-2">
                    <img src="<?= $tim['gambar_url'] ?>" alt="<?= $tim['nama'] ?>" class="object-fit-cover w-100 rounded mb-2 border">
                    <p class="m-0 fw-semibold fs-4"><?= $tim['nama'] ?></p>
                </div>

                <hr>
                <h5>Tambah Data Peserta</h5>
                <form action="logic/create.data.php" method="POST">
                    <input type="hidden" name="id_tim" value="<?= $tim['id_tim'] ?>">

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama :</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama peserta" required>
                    </div>

                    <div class="mb-3">
                        <label for="nomer_hp" class="form-label">Nomor HP :</label>
                        <input type="text" class="form-control" id="nomer_hp" name="nomer_hp" placeholder="Masukkan nomor HP" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email :</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email peserta" required>
                    </div>

                    <button type="submit" class="btn btn-dark">Tambah Data</button>
                </form>
            </div>

            <!-- SISI KANAN -->
            <div class="flex-grow-1">
                <h3 class="mb-2">Data Tim - <?= $tim['nama'] ?></h3>
                <table class="table table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>No Hp</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while($peserta = mysqli_fetch_assoc($queryPeserta)){ ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $peserta['nama'] ?></td>
                                    <td><?= $peserta['nomer_hp'] ?></td>
                                    <td><?= $peserta['email'] ?></td>
                                    <td>
                                        <div class='d-flex gap-2'>
                                            <form action="edit.php" method="POST">
                                                <input type="hidden" name="id_peserta" value="<?= $peserta['id_peserta'] ?>">
                                                <button type="submit" class="btn btn-outline-dark btn-sm">Edit</button>
                                            </form>
                                            <form action='logic/delete.data.php' method='POST' onclick="return confirm('Yakin ingin menghapus peserta ini?')">
                                                <input type='hidden' name='id_peserta' value='<?= $peserta['id_peserta'] ?>'>
                                                <input type='hidden' name='id_tim' value='<?= $id_tim ?>'>
                                                <button type='submit' class='btn btn-dark btn-sm'>Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                        <?php }

                        if($no == 1){ ?>
                            <tr><td colspan="5" class="text-center text-muted">Belum ada peserta yang terdaftar.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</body>
</html>
