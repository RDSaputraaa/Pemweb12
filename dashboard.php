<?php
session_start();
require 'koneksi.php';

// Validasi session: Cegah akses jika belum login
if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

$nama_session = $_SESSION['nama'];
$pesan = "";

// Hapus user berdasarkan ID hanya oleh admin
if ($nama_session === 'admin' && isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);

    if ($delete_id > 0) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) {
            $pesan = "Data pengguna berhasil dihapus.";
        } else {
            $pesan = "Gagal menghapus data: " . $stmt->error;
        }
        $stmt->close();
    }
}

$users = [];
if ($nama_session === 'admin') {
    $result = $conn->query("SELECT id, nama FROM users ORDER BY id ASC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        $result->free();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h2>Selamat Datang di Dashboard</h2>
    <p>Halo, <?php echo htmlspecialchars($nama_session); ?>!</p>

    <?php if ($pesan !== "") : ?>
        <p><strong><?php echo htmlspecialchars($pesan); ?></strong></p>
    <?php endif; ?>

    <?php if ($nama_session === 'admin') : ?>
        <h3>Manajemen Pengguna</h3>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($users as $user) : ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['id']); ?></td>
                    <td><?php echo htmlspecialchars($user['nama']); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo urlencode($user['id']); ?>">Edit</a>
                        <?php if ($user['nama'] !== 'admin') : ?>
                            | <a href="dashboard.php?delete=<?php echo urlencode($user['id']); ?>" onclick="return confirm('Yakin ingin menghapus pengguna ini?');">Hapus</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else : ?>
    <?php endif; ?>

    <p><a href="logout.php"><button>Logout</button></a></p>
</body>
</html>