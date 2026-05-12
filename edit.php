<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama']) || $_SESSION['nama'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = intval($_GET['id']);
$pesan = "";
$nama_lama = "";

$stmt = $conn->prepare("SELECT nama FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $stmt->close();
    header("Location: dashboard.php");
    exit();
}

$stmt->bind_result($nama_lama);
$stmt->fetch();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST['nama']);
    $password = $_POST['password'];

    if (empty($nama)) {
        $pesan = "Nama pengguna wajib diisi.";
    } else {
        if (!empty($password) && strlen($password) < 6) {
            $pesan = "Password baru minimal 6 karakter.";
        } else {
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $conn->prepare("UPDATE users SET nama = ?, password = ? WHERE id = ?");
                $stmt->bind_param("ssi", $nama, $hashed_password, $id);
            } else {
                $stmt = $conn->prepare("UPDATE users SET nama = ? WHERE id = ?");
                $stmt->bind_param("si", $nama, $id);
            }

            if ($stmt->execute()) {
                $stmt->close();
                header("Location: dashboard.php");
                exit();
            }
            $pesan = "Gagal memperbarui data: " . $stmt->error;
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengguna</title>
</head>
<body>
    <h2>Edit Pengguna</h2>

    <?php if ($pesan !== "") : ?>
        <p><strong><?php echo htmlspecialchars($pesan); ?></strong></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Nama Lama:</label><br>
        <input type="text" value="<?php echo htmlspecialchars($nama_lama); ?>" disabled><br><br>

        <label>Nama Baru:</label><br>
        <input type="text" name="nama" value="<?php echo htmlspecialchars($nama_lama); ?>" required><br><br>

        <label>Password Baru (biarkan kosong jika tidak ingin mengubah):</label><br>
        <input type="password" name="password" placeholder="Password baru"><br><br>

        <button type="submit">Simpan Perubahan</button>
    </form>

    <p><a href="dashboard.php">Kembali ke Dashboard</a></p>
</body>
</html>
