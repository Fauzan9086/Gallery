<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Gambar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card-header bg-warning text-black">
                    <h4 class="mb-0">Upload Gambar</h4>
                </div>
                <div class="card-body">
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger">
                            <?= $_SESSION['error'];
                            unset($_SESSION['error']); ?>
                        </div>
                    <?php endif; ?>
                    <form action="proses_upload.php" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan:</label>
                            <input type="text" class="form-control" id="keterangan" name="keterangan" maxlength="255"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Pilih Gambar:</label>
                            <input type="file" class="form-control" id="gambar" name="gambar" acc="jpg,png,jpeg"
                                required>
                        </div>

                        <button type="submit" class="btn btn-primary">Upload</button>
                        <a href="galeri.php" class="btn btn-secondary">Lihat Gallery</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>

</html>