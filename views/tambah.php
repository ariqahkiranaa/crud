<?php
include_once "../controllers/SiswaController.php";
$controller = new SiswaController();

if (isset($_POST['simpan'])) {
    $controller->model->create(
        $_POST['id_siswa'], 
        $_POST['nama'], 
        $_POST['kelas'], 
        $_POST['jurusan'], 
        $_POST['jk']
    );
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa | SMK 1 TUBAN</title>
    <style>
        body { font-family: sans-serif; background: #f0f2f5; display: flex; justify-content: center; padding: 40px; }
        .card { background: white; padding: 30px; border-radius: 15px; width: 400px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #1e3a8a; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="text-align:center; color:#1e3a8a;">Tambah Siswa</h2>
        <form method="POST">
            <input type="text" name="id_siswa" placeholder="NIS / ID Siswa" required>
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <input type="text" name="kelas" placeholder="Kelas" required>
            <input type="text" name="jurusan" placeholder="Jurusan" required>
            <select name="jk">
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
            <button type="submit" name="simpan">Simpan Data</button>
            <a href="../index.php" style="display:block; text-align:center; margin-top:15px; color:#666; text-decoration:none; font-size:14px;">Batal</a>
        </form>
    </div>
</body>
</html>