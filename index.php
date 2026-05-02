<?php
include_once "controllers/SiswaController.php";
$controller = new SiswaController();

if(isset($_GET['hapus'])) {
    $controller->model->delete($_GET['hapus']);
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>SMK 1 TUBAN</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; margin: 0; }
        .header { background: #1e3a8a; padding: 50px; color: white; text-align: center; }
        .container { max-width: 1000px; margin: -30px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .btn-tambah { background: #10b981; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header"><h1>SMK 1 TUBAN</h1></div>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>Data Siswa</h2>
            <a href="views/tambah.php" class="btn-tambah">+ Tambah Siswa</a>
        </div>
        <?php include_once "views/list.php"; ?>
    </div>
</body>
</html>