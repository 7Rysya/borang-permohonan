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
                    <a href="index.php?source=session" class="btn btn-outline-primary btn-sm">Session</a>
                    <a href="index.php?source=cookies" class="btn btn-outline-success btn-sm">Cookies</a>
                    <a href="index.php?source=mysql" class="btn btn-outline-dark btn-sm">MySQL</a>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-4 text-center">Borang Permohonan Pulang Lewat Ke Kamsis</h4>

                        <div class="alert alert-success <?= $success_class ?>"><?= $success ?></div>

                        <form action="proses.php" method="POST" novalidate autocomplete="off">

                            <!--Nama-->
                            <div class="mb-3">
                                <label class="form-label">Nama Penuh: <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_penuh" value="<?= $nama_penuh ?>">
                                <div class="text-danger small mt-1"><?= $error_nama ?></div>
                            </div>

                            <!--No Matrik-->
                            <div class="mb-3">
                                <label class="form-label">No Matrik <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="no_matrik" value="<?= $no_matrik ?>">
                                <div class="text-danger small mt-1"><?= $error_matrik ?></div>
                            </div>

                            <!--No. Bilik-->
                            <div class="mb-3">
                                <label class="form-label">No Bilik: <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="no_bilik" value="<?= $no_bilik ?>">
                                <div class="text-danger small mt-1"><?= $error_bilik ?></div>
                            </div>

                            <!--Sebab-->
                            <div class="mb-3">
                                <label class="form-label">Sebab Pulang Lewat: <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="sebab" value="<?= $sebab ?>">
                                <div class="text-danger small mt-1"><?= $error_sebab ?></div>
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