
<?php
// Menghubungkan ke database
include 'koneksi.php';

// Mengambil data dari tabel users
$query = "SELECT * FROM users";

// Menjalankan query
$hasil = mysqli_query($koneksi, $query);

// Memeriksa apakah query berhasil
if (!$hasil) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Users</title>
</head>

<body style="font-family: Arial; margin: 40px;">

    <h2>Daftar Data Users</h2>

    <a href="tambah_user.php">
        <button type="button">+ Tambah User</button>
    </a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>

        <?php while ($baris = mysqli_fetch_assoc($hasil)) { ?>

        <tr>
            <td>
                <?php echo htmlspecialchars($baris['id_user']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($baris['username']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($baris['role']); ?>
            </td>

            <td>
                <a href="hapus.php?id=<?php echo (int)$baris['id_user']; ?>"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                    Hapus
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>

<?php
mysqli_free_result($hasil);
mysqli_close($koneksi);
?>
