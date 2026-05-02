<?php
$data = $controller->model->getAll();
?>
<table style="width: 100%; border-collapse: collapse;">
    <tr style="background: #f8fafc; text-align: left;">
        <th style="padding: 12px; border-bottom: 2px solid #eee;">NIS</th>
        <th style="padding: 12px; border-bottom: 2px solid #eee;">NAMA</th>
        <th style="padding: 12px; border-bottom: 2px solid #eee;">KELAS</th>
        <th style="padding: 12px; border-bottom: 2px solid #eee;">JURUSAN</th>
        <th style="padding: 12px; border-bottom: 2px solid #eee;">L/P</th>
        <th style="padding: 12px; border-bottom: 2px solid #eee; text-align: center;">AKSI</th>
    </tr>
    <?php while($row = $data->fetch_assoc()): ?>
    <tr>
        <td style="padding: 12px; border-bottom: 1px solid #eee;"><?= $row['id_siswa']; ?></td>
        <td style="padding: 12px; border-bottom: 1px solid #eee; font-weight: bold;"><?= $row['nama']; ?></td>
        <td style="padding: 12px; border-bottom: 1px solid #eee;"><?= $row['kelas']; ?></td>
        <td style="padding: 12px; border-bottom: 1px solid #eee;"><?= $row['jurusan']; ?></td>
        <td style="padding: 12px; border-bottom: 1px solid #eee;"><?= $row['jenis_kelamin']; ?></td>
        <td style="padding: 12px; border-bottom: 1px solid #eee; text-align: center;">
            <a href="views/edit.php?id=<?= $row['id']; ?>" style="color: #3b82f6; text-decoration: none;">Edit</a> | 
            <a href="index.php?hapus=<?= $row['id']; ?>" style="color: #ef4444; text-decoration: none;" onclick="return confirm('Hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>