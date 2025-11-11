<?php
require './config/koneksi.php';
require './components/components.php';
require './components/session_protected.php';

// ambil id_peserta dari POST
if(!isset($_POST['id_peserta'])){ header('Location: pendaftaran.php'); }

$id_peserta = $_POST['id_peserta'];

// ambil data peserta
$queryPeserta = mysqli_query($koneksi, "SELECT * FROM peserta WHERE id_peserta = '$id_peserta'");
$peserta = mysqli_fetch_assoc($queryPeserta);

if(!$peserta){ echo "Data peserta tidak ditemukan."; }

// ambil data tim-nya juga
$id_tim = $peserta['id_tim'];
$queryTim = mysqli_query($koneksi, "SELECT * FROM tim WHERE id_tim = '$id_tim'");
$tim = mysqli_fetch_assoc($queryTim);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?= head('Edit Peserta') ?>
</head>

<body>
    <?php navbar() ?>

    <section class="container mt-3 w-100">
        <div class="d-flex gap-3 bg-body-secondary p-3">

            <!-- SISI KIRI -->
            <div class="w-35">
                <div class="mb-2">
                    <img src="<?= $tim['gambar_url'] ?>" alt="<?= $tim['nama'] ?>" class="object-fit-cover w-100 rounded mb-2 border">
                    <p class="m-0 fw-semibold fs-4"><?= $tim['nama'] ?></p>
                </div>
            </div>

            <!-- SISI KANAN -->
            <div class="flex-grow-1">
                <a href="pendaftaran.php?id_tim=<?= $tim['id_tim'] ?>"><button class="btn btn-dark mb-3">Kembali</button></a>
                <h3 class="mb-2">Update Data Peserta Tim <?= $tim['nama'] ?></h3>

                <form action="logic/update.data.php" method="POST">
                    <input type="hidden" name="id_peserta" value="<?= $peserta['id_peserta'] ?>">
                    <input type="hidden" name="id_tim" value="<?= $tim['id_tim'] ?>">

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama :</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="<?= $peserta['nama'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="nomer_hp" class="form-label">Nomor HP :</label>
                        <input type="text" class="form-control" id="nomer_hp" name="nomer_hp" value="<?= $peserta['nomer_hp'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email :</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= $peserta['email'] ?>" required>
                    </div>

                    <button type="submit" class="btn btn-dark">Update Data Peserta</button>
                </form>
            </div>
        </div>
    </section>
</body>

</html>