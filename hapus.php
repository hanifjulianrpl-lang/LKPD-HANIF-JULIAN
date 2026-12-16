
<?php
include 'koneksi.php';

// 1. Tangkap ID dari URL
$id_yang_dihapus = $_GET['id'];

// 2. Query DELETE
$query_hapus = "DELETE FROM users
                WHERE id_user = $id_yang_dihapus";

// 3. Eksekusi
mysqli_query($koneksi, $query_hapus);

// 4. Kembali ke halaman tabel
header("location: data_users.php");
exit;
?>
