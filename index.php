<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "borang_permohonan");
if (!$conn) {
    die("Sambungan MySQL gagal: " . mysqli_connect_error());
}
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

$source = $_GET['source'] ?? 'default';

$data = [
    'nama_penuh' => '',
    'no_matrik' => '',
    'no_bilik' => '',
    'sebab' => '',

];

if (!empty($old)) {
    $data = $old; //use old data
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
} elseif ($source === 'mysql') {
   $result = mysqli_query($conn, "SELECT nama_penuh, no_matrik, no_bilik, sebab FROM permohonan WHERE id=1");
   if($row = mysqli_fetch_assoc($result)) {
    $data = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permohonan Pulang Lewat Ke Kamsis</title>
    <!--Bootstrap CDN-->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

            <!--3 Button-->
            <div class="d-flex justify-content-end gap-2 mb-3">
                <a href="index.php?source=session"  class="btn btn-outline-primary btn-sm">Session</a>
                <a href="index.php?source=cookies" class="btn btn-outline-success btn-sm">Cookies</a>
                <a href="index.php?source=mysql" class="btn btn-outline-dark btn-sm">MySQL</a>
            </div>

            <div class="card  shadow-sm">
                <div class="card-body p-4">
                    <h4 class="card-title mb-4 text-center">Borang Permohonan Pulang Lewat Ke Kamsis</h4>
<?php if (isset($SESSION['success'])): ?>
    <div class="alert alert-success">
        <?= $_SESSION['success']; unset($_SESSION['success']); ?>
</div>
<?php endif; ?>

                    <form action="proses.php" method="POST" novalidate>

                    <!--Nama-->
                        <div class="mb-3">
                            <label class="form-label">Nama Penuh: <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_penuh" value="<?= htmlspecialchars($data['nama_penuh'] ?? '') ?>">
                            <?php if (isset ($errors['nama_penuh'])): ?>
                                <div class="text-danger small mt-1"><?= $errors['nama_penuh'] ?></div>
                                <?php endif; ?>
                        </div>

                        <!--No Matrik-->
                        <div class="mb-3">
                            <label class="form-label">No Matrik <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="no_matrik" value="<?= htmlspecialchars($data['no_matrik'] ?? '') ?>">
                            <?php if (isset ($errors['no_matrik'])): ?>
                                <div class="text-danger small mt-1"><?= $errors['no_matrik'] ?></div>
                                <?php endif; ?>
                        </div>

                         <!--No. Bilik-->
                        <div class="mb-3">
                            <label class="form-label">No Bilik: <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="no_bilik" value="<?= htmlspecialchars($data['no_bilik'] ?? '') ?>">
                            <?php if (isset ($errors['no_bilik'])): ?>
                                <div class="text-danger small mt-1"><?= $errors['no_bilik'] ?></div>
                                <?php endif; ?>
                        </div> 

                        <!--Sebab-->
                        <div class="mb-3">
                            <label class="form-label">Sebab Pulang Lewat: <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="sebab" value="<?= htmlspecialchars($data['sebab'] ?? '') ?>">
                            <?php if (isset ($errors['sebab'])): ?>
                                <div class="text-danger small mt-1"><?= $errors['sebab'] ?></div>
                                <?php endif; ?>
                        </div> 
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Submit</button>
</div>
</form>
</div>
</div>

</div>
</div>
</div>
</body>
</html>