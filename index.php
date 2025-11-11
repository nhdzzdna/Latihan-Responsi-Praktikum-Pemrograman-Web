<?php
require './config/koneksi.php';
require 'components/components.php';
require './components/session_protected.php';

$query = mysqli_query($koneksi, "SELECT * FROM tim");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php head('Pilih Tim') ?>
</head>

<body>
    <!-- NAVBAR -->
    <?php navbar() ?>

    <!-- CONTENT -->
    <section class="container my-5">
        <main class="d-flex justify-content-center gap-5">
            <?php while($dataTim = mysqli_fetch_assoc($query)){
                card($dataTim);
            } ?>
        </main>
    </section>
            
    <?php footer() ?>
</body>

</html>