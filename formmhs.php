<?php
include 'koneksi.php';

// Insert Data Mahasiswa
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $kelamin = $_POST['kelamin'];
    $agama = $_POST['agama'];
    $alamat = $_POST['alamat'];
    
    $stmt = $conn->prepare("INSERT INTO tbmhs (nim, nama, kelamin, agama, alamat) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nim, $nama, $kelamin, $agama, $alamat);
    $stmt->execute();
    $stmt->close();
    header("Location: formmhs.php");
}

// Update Data Mahasiswa
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $kelamin = $_POST['kelamin'];
    $agama = $_POST['agama'];
    $alamat = $_POST['alamat'];
    
    $stmt = $conn->prepare("UPDATE tbmhs SET nama=?, kelamin=?, agama=?, alamat=? WHERE nim=?");
    $stmt->bind_param("sssss", $nama, $kelamin, $agama, $alamat, $nim);
    $stmt->execute();
    $stmt->close();
    header("Location: formmhs.php");
}

// Delete Data Mahsiswa
if (isset($_GET['delete'])) {
    $nim = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM tbmhs WHERE nim=?");
    $stmt->bind_param("s", $nim);
    $stmt->execute();
    $stmt->close();
    header("Location: formmhs.php");
}

// Fetch data
$result = $conn->query("SELECT * FROM tbmhs");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        form { margin-bottom: 20px; }
        input { margin: 5px; padding: 5px; }
    </style>
</head>
<body>
    <h1>Kelola Data Mahasiswa</h1>
    <a href="index.php">Kembali ke Menu Utama</a>
    
    <!-- Form Tambah Data -->
    <h2>Tambah Mahasiswa</h2>
    <form method="POST">
        NIM: <input type="text" name="nim" required><br>
        Nama: <input type="text" name="nama" required><br>
        Kelamin: <input type="text" name="kelamin" required><br>
        Agama: <input type="text" name="agama" required><br>
        Alamat: <input type="text" name="alamat" required><br>
        <button type="submit" name="create">Tambah</button>
    </form>
    
    <!-- List Data -->
    <h2>Daftar Mahasiswa</h2>
    <table>
        <tr><th>NIM</th><th>Nama</th><th>Kelamin</th><th>Agama</th><th>Alamat</th><th>Aksi</th></tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['nim']; ?></td>
            <td><?php echo $row['nama']; ?></td>
            <td><?php echo $row['kelamin']; ?></td>
            <td><?php echo $row['agama']; ?></td>
            <td><?php echo $row['alamat']; ?></td>
            <td>
                <a href="?edit=<?php echo $row['nim']; ?>">Edit</a> |
                <a href="?delete=<?php echo $row['nim']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <!-- Fungsi Edit -->
    <?php if (isset($_GET['edit'])): 
        $nim = $_GET['edit'];
        $edit_result = $conn->query("SELECT * FROM tbmhs WHERE nim=$nim");
        $edit_row = $edit_result->fetch_assoc();
    ?>
    <!--Form Edit Data-->
    <h2>Edit Mahasiswa</h2>
    <form method="POST">
        <input type="hidden" name="nim" value="<?php echo $edit_row['nim']; ?>">
        Nama: <input type="text" name="nama" value="<?php echo $edit_row['nama']; ?>" required><br>
        Kelamin: <input type="text" name="kelamin" value="<?php echo $edit_row['kelamin']; ?>" required><br>
        Agama: <input type="text" name="agama" value="<?php echo $edit_row['agama']; ?>" required><br>
        Alamat : <input type="text" name="alamat" value="<?php echo $edit_row['alamat']; ?>"><br>
        <button type="submit" name="update">Update</button>
    </form>
    <?php endif; ?>
</body>
</html>