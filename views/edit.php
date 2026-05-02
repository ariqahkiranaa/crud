<?php
include_once "../controllers/SiswaController.php";
$controller = new SiswaController();
$id = $_GET['id'];
$res = $controller->model->getById($id);
$row = $res->fetch_assoc();

if(isset($_POST['update'])) {
    $controller->model->update($id, $_POST['nama'], $_POST['kelas'], $_POST['jurusan'], $_POST['id_siswa'], $_POST['jk']);
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Siswa</title>
    <style>
        body { font-family: sans-serif; background: #f0f2f5; display: flex; justify-content: center; padding: 50px; }
        .card { background: white; padding: 30px; border-radius: 15px; width: 400px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #f39c12; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Edit Siswa</h2>
        <form method="POST">
            <input type="text" name="id_siswa" value="<?= $row['id_siswa'] ?>" required>
            <input type="text" name="nama" value="<?= $row['nama'] ?>" required>
            <input type="text" name="kelas" value="<?= $row['kelas'] ?>" required>
            <input type="text" name="jurusan" value="<?= $row['jurusan'] ?>" required>
            <select name="jk">
                <option value="Laki-laki" <?= $row['jenis_kelamin'] == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="Perempuan" <?= $row['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
            </select>
            <button type="submit" name="update">Update</button>
            <a href="../index.php" style="display: block; text-align: center; margin-top: 10px; color: #666;">Batal</a>
        </form>
    </div>
</body>
</html>