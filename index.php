<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "borang_permohonan");
if (!$conn) {
    die("Sambungan MySQL gagal: " . mysqli_connect_error());
}
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$success = $_SESSION['success'] ?? '';
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['success']);

$source = $_GET['source'] ?? 'default';

$data = [
    'nama_penuh' => '',
    'no_matrik' => '',
    'no_bilik' => '',
    'sebab' => '',

];

if (!empty($old)) {
    $data = $old; 
} elseif ($source === 'session') {
    if (isset($_SESSION['permohonan'])) {
        $data = $_SESSION['permohonan'];
    }
}elseif ($source ==='cookies') {
    if (isset($_COOKIE['permohonan'])) {
        $data = json_decode ($_COOKIE['permohonan'], true);
    }
} elseif ($source ==='mysql') {
    $result = mysqli_query($conn, "SELECT nama_penuh, no_matrik, no_bilik, sebab FROM permohonan WHERE id = 1");
    if ($row = mysqli_fetch_assoc($result)) {
        $data = $row;
    }
}

$nama_penuh = htmlspecialchars($data['nama_penuh'] ?? '');
$no_matrik = htmlspecialchars($data['no_matrik'] ?? '') ;
$no_bilik = htmlspecialchars($data['no_bilik'] ?? '') ;
$sebab = htmlspecialchars($data['sebab'] ?? ''); 

$error_nama = $errors['nama_penuh'] ?? '';
$error_matrik = $errors['no_matrik'] ?? '';
$error_bilik = $errors['no_bilik'] ?? '';
$error_sebab = $errors['sebab'] ?? '';



$success = htmlspecialchars($success);
$success_class = $success === '' ? 'd-none' : '';

require 'borang.view.php';