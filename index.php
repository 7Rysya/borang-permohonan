<?php
session_start();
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
}elseif ($source ==='cookis') {
    if (isset($_COOKIE['permohonan'])) {
        $data = json_decode ($_COOKIE['permohonan'], true);
    }
} else {
    // display data after submit
    if (isset($_SESSION['permohonan'])) {
        $data = $_SESSION['permohonan'];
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
    <link href="hettps://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

            <!--3 Button-->
            <div class="d-flex justify-content-end gap-2 mb-3">
                <a href="index.php"  class="btn btn-outline-primary btn-sm">Session</a>
                <a href="index.php" class="btn btn-outline-success btn-sm">Cookies</a>
                <a href="index.php" class="btn btn-outline-dark btn-sm">MySQL</a>
            </div>

            <div class="card  shadow-sm">
                <div class="card-body p-4">
                    <h4 class="card-title mb-4 text-center">Borang Permohonan Pulang Lewat Ke Kamsis</h4>

                    <form action="proses.php" method="POST" novalidate>

                    <!--Nama-->
                        <div class="mb-3">
                            <label class="form-label">Nama Penuh: <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_penuh" value="<?= htmlspecialchars($old['nama_penuh'] ?? '') ?>">
                            <?php if (isset ($errors['nama_penuh'])): ?>>
                                <div class="text-danger small mt-1"><?= $errors['nama_penuh'] ?></div>
                                <?php endif; ?>
                        </div>

                        <!--No Matrik-->
                        <div class="mb-3">
                            <label class="form-label">No Matrik <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="no_matrik" value="<?= htmlspecialchars($old['no_matrik'] ?? '') ?>">
                            <?php if (isset ($errors['no_matrik'])): ?>>
                                <div class="text-danger small mt-1"><?= $errors['no_matrik'] ?></div>
                                <?php endif; ?>
                        </div>

                         <!--No. Bilik-->
                        <div class="mb-3">
                            <label class="form-label">No Bilik: <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="no_bilik" value="<?= htmlspecialchars($old['no_bilik'] ?? '') ?>">
                            <?php if (isset ($errors['no_bilik'])): ?>>
                                <div class="text-danger small mt-1"><?= $errors['no_bilik'] ?></div>
                                <?php endif; ?>
                        </div> 

                        <!--Sebab-->
                        <div class="mb-3">
                            <label class="form-label">Sebab Pulang Lewat: <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="sebab" value="<?= htmlspecialchars($old['sebab'] ?? '') ?>">
                            <?php if (isset ($errors['sebab'])): ?>>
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