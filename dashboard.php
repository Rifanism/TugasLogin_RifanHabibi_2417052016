<?php
session_start();

if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

if (isset($_SESSION['nama']) && $_SESSION['nama'] === 'admin') {
    require 'connect.php';
    $query = "SELECT * FROM users";
    $result = mysqli_query($conn, $query);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>

<body>
    <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</h2>
    <a href="logout.php"><button>Logout</button></a>
    <br>
    <hr>
    <?php if (isset($_SESSION['nama']) && $_SESSION['nama'] === 'admin'): ?>
        <h3>Menu Admin: Kelola Pengguna</h3>
        <table border="1" cellspacing="0" cellpadding="5">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                    <td><a href="edit.php?id=<?php echo $row['id']; ?>"><button>Edit</button></a> <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus?');"><button>Hapus</button></a></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>
</body>

</html>