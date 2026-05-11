<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['nama']) || $_SESSION['nama'] !== 'admin' || !isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];

if (isset($_POST['update'])) {
    $nama_baru = mysqli_real_escape_string($conn, $_POST['nama']);
    $pass_baru = $_POST['password_baru'];

    $password_hashed = password_hash($pass_baru, PASSWORD_DEFAULT);

    $update = mysqli_query($conn, "UPDATE users SET nama = '$nama_baru', password = '$password_hashed' WHERE id = $id");

    if ($update) {
        header("Location: dashboard.php?status=sukses");
        exit();
    } else {
        $error = "Gagal memperbarui data!";
    }
}

$query = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Pengguna</title>
</head>
<body>
    <h2>Edit Data Pengguna</h2>

    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        <div>
            <label>Nama:</label><br>
            <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>
        </div>
        <br>
        <div>
            <label>Password Baru:</label><br>
            <input type="password" name="password_baru" placeholder="Masukkan password baru" required>
        </div>
        <br>
        <button type="submit" name="update">Simpan Perubahan</button><br>
        <br>
        <button type="button" onclick="window.location.href='dashboard.php'">Batal</button>
    </form>
</body>
</html>
