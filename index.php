<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Buku Tamu Perkim Nganjuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow mx-auto" style="max-width: 500px;">
            <div class="card-header bg-primary text-white text-center"><h5>Form Buku Tamu</h5></div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3"><label>Nama</label><input type="text" name="nama" class="form-control" required></div>
                    <div class="mb-3"><label>Instansi</label><input type="text" name="instansi" class="form-control" required></div>
                    <div class="mb-3"><label>Keperluan</label><textarea name="keperluan" class="form-control" required></textarea></div>
                    <button type="submit" name="kirim" class="btn btn-primary w-100">Simpan</button>
                </form>
                <?php
                if(isset($_POST['kirim'])){
                    $nama = $_POST['nama']; $instansi = $_POST['instansi']; $keperluan = $_POST['keperluan'];
                    mysqli_query($conn, "INSERT INTO tamu (nama, instansi, keperluan) VALUES ('$nama', '$instansi', '$keperluan')");
                    echo "<div class='alert alert-success mt-2'>Data Tersimpan!</div>";
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>