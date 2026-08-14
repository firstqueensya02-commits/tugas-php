<?php
require_once "koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM tabel_siswa");
$i = 1;
?>
<table border="1">
    <tr>
        <th>No</th>
        <th>Nama Siswa</th>
        <th>Umur</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>
    <?php while ($siswa = mysqli_fetch_assoc($data)) : ?>
        <tr>
            <td><?= $i++; ?></td>
            <td><?= $siswa['nama_siswa']; ?></td>
            <td><?= $siswa['umur']; ?></td>
            <td><?= $siswa['email']; ?></td>
            <td>
                <a href="edit.php?id=<?= $siswa['id']; ?>">Edit</a>
                |
                <a href="hapus.php?id=<?= $siswa['id']; ?>"> Hapus</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>