<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    // Tentukan path absolut ke login.php di root
    $basePath = $_SERVER['DOCUMENT_ROOT'] . '/pemweb praktikum/template_latres_if-k/login.php';

    // Dapatkan path relatif untuk header()
    $redirect = str_replace($_SERVER['DOCUMENT_ROOT'], '', $basePath);

    header("Location: $redirect");
}
?>


