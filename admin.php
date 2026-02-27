<?php 
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
include 'koneksi.php'; 
?>
<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Tamu - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h3>Daftar Tamu Perkim</h3>
        <table class="table table-bordered mt-3">
            <thead class="table-dark"><tr><th>No</th><th>Waktu</th><th>Nama</th><th>Instansi</th><th>Keperluan</th></tr></thead>
            <tbody>
                <?php
                $no = 1;
                $sql = mysqli_query($conn, "SELECT * FROM tamu ORDER BY id DESC");
                while($d = mysqli_fetch_array($sql)){
                    echo "<tr><td>$no</td><td>{$d['waktu']}</td><td>{$d['nama']}</td><td>{$d['instansi']}</td><td>{$d['keperluan']}</td></tr>";
                    $no++;
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>