<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$conn= mysqli_connect("localhost", "root", "", "borang_permohonan");
if (!$conn) {
    die("Sambungan MySQL gagal: " . mysqli_connect_error());
}
$nama_penuh = trim($_POST['nama_penuh'] ?? '');
$no_matrik = trim($_POST['no_matrik'] ?? '');
$no_bilik = trim($_POST['no_bilik'] ?? '');
$sebab = trim($_POST['sebab'] ?? '');

$errors = [];

if ($nama_penuh === '') {
    $errors['nama_penuh'] = "Sila isi nama penuh";

} if (($no_matrik) ==='') {
    $errors['no_matrik'] = "Sila isi nombor matrik";
} elseif (strlen($no_matrik) !== 12) {
    $errors['no_matrik'] = "Nombor matrik mestilah 12 digit";
}
    if (($no_bilik) === ''){
    $errors['no_bilik'] = "Sila isi nombor bilik";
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

//-- simpan ke database ---
$nama_penuh_sql = mysqli_real_escape_string($conn, $nama_penuh);
$no_matrik_sql = mysqli_real_escape_string($conn, $no_matrik);
$no_bilik_sql = mysqli_real_escape_string($conn, $no_bilik);
$sebab_sql = mysqli_real_escape_string($conn, $sebab);

$check = mysqli_query($conn, "SELECT id FROM permohonan WHERE id= 1");

if (mysqli_num_rows($check) > 0) {
$sql = "UPDATE permohonan SET
nama_penuh = '$nama_penuh_sql',
no_matrik = '$no_matrik_sql',
no_bilik = '$no_bilik_sql',
sebab = '$sebab_sql'
WHERE id = 1";
}else{
    $sql = "INSERT INTO permohonan (id, nama_penuh, no_matrik, no_bilik, sebab)
VALUES (1, '$nama_penuh_sql', '$no_matrik_sql', '$no_bilik_sql', '$sebab_sql')";
}

if (!mysqli_query($conn, $sql)) {
    die("Gagal simpan: " . mysqli_error($conn));
}

$_SESSION['success'] = "Permohonan berjaya dihantar!";
header("Location: index.php");
exit;