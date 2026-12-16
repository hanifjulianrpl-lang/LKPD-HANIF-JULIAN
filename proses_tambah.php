
<?php
include 'koneksi.php';

// 1. Tangkap data dari form
$user = $_POST['input_username'];
$pass = $_POST['input_password'];
$role = $_POST['input_role'];

// 2. Siapkan query INSERT
$query = "INSERT INTO users (username, password, role)
          VALUES ('$user', '$pass', '$role')";

// 3. Eksekusi query
$eksekusi = mysqli_query($koneksi, $query);

// 4. Cek hasil
if ($eksekusi) {
    header("location: data_users.php");
    exit;
} else {
    echo "Gagal menyimpan data: " . mysqli_error($koneksi);
}
?>
