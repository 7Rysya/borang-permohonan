<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$nama_penuh = trim($_POST['nama_penuh'] ?? '');
$no_matrik = trim($_POST['no_matrik'] ?? '');
$no_bilik = trim($_POST['no_bilik'] ?? '');
$sebab = trim($_POST['sebab'] ?? '');

$errors = [];

if ($nama_penuh === '') {
    $errors['nama_penuh'] = "Sila isi nama penuh";

} elseif (strlen($no_matrik) !== 12) {
    $errors['no_matrik'] = "Nombor matrik mestilah 12 digit";
} elseif (strlen($no_bilik) !== 7){
    $errors['no_bilik'] = "Nombor bilik mestilah lengkap (Contoh: B4-2-22)";
}
if ($sebab === '') {
    $errors['sebab'] = "Sila nyatakan sebab permohonan";
}

$formData = [
    'nama_penuh' => $nama_penuh,
    'no_matrik' => $no_matrik,
    'no_bilik' => $no_bilik,
    'sebab' => $sebab
];

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $formData;
    header("Location: index.php");
    exit;
}


// -- set session and cookies ---
$_SESSION['permohonan'] = $formData;

setcookie('permohonan', json_encode($formData), time() + 120, "/");

header("Location: index.php");
exit;