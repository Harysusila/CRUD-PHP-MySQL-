<?php
include 'koneksi.php';

// Insert Data Dosen
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create'])) {
    $nip = $_POST['nip'];
    $nama = $_POST['nama'];
    $kelamin = $_POST['kelamin'];
    $agama = $_POST['agama'];
    $alamat = $_POST['alamat'];
    
    $stmt = $conn->prepare("INSERT INTO tbdosen (nip, nama, kelamin, agama, alamat) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nip, $nama, $kelamin, $agama, $alamat);
    $stmt->execute();
    $stmt->close();
    header("Location: formdosen.php");
}

// Update Data Dosen
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $nip = $_POST['nip'];
    $nama = $_POST['nama'];
    $kelamin = $_POST['kelamin'];
    $agama = $_POST['agama'];
    $alamat = $_POST['alamat'];
    
    $stmt = $conn->prepare("UPDATE tbdosen SET nama=?, kelamin=?, agama=?, alamat=? WHERE nip=?");
    $stmt->bind_param("sssss", $nama, $kelamin, $agama, $alamat, $nip);
    $stmt->execute();
    $stmt->close();
    header("Location: formdosen.php");
}

// Delete Data Dosen
if (isset($_GET['delete'])) {
    $nip = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM tbdosen WHERE nip=?");
    $stmt->bind_param("s", $nip);
    $stmt->execute();
    $stmt->close();
    header("Location: formdosen.php");
}

// Fetch data
$result = $conn->query("SELECT * FROM tbdosen");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Dosen</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        form { margin-bottom: 20px; }
        input { margin: 5px; padding: 5px; }
    </style>
</head>
<body>
    <h1>Kelola Data Dosen</h1>
    <a href="index.php">Kembali ke Menu Utama</a>
    
    <!-- Form Tambah Data -->
    <h2>Tambah dosen</h2>
    <form method="POST">
        NIP: <input type="text" name="nip" required><br>
        Nama: <input type="text" name="nama" required><br>
        Kelamin: <input type="text" name="kelamin" required><br>
        Agama: <input type="text" name="agama" required><br>
        Alamat: <input type="text" name="alamat" required><br>
        <button type="submit" name="create">Tambah</button>
    </form>
    
    <!-- List Data -->
    <h2>Daftar Dosen</h2>
    <table>
        <tr><th>NIP</th><th>Nama</th><th>Kelamin</th><th>Agama</th><th>Alamat</th><th>Aksi</th></tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['nip']; ?></td>
            <td><?php echo $row['nama']; ?></td>
            <td><?php echo $row['kelamin']; ?></td>
            <td><?php echo $row['agama']; ?></td>
            <td><?php echo $row['alamat']; ?></td>
            <td>
                <a href="?edit=<?php echo $row['nip']; ?>">Edit</a> |
                <a href="?delete=<?php echo $row['nip']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <!-- Fungsi Edit -->
    <?php if (isset($_GET['edit'])): 
        $nip = $_GET['edit'];
        $edit_result = $conn->query("SELECT * FROM tbdosen WHERE nip=$nip");
        $edit_row = $edit_result->fetch_assoc();
    ?>
    <!--Form Edit Data-->
    <h2>Edit Dosen</h2>
    <form method="POST">
        <input type="hidden" name="nip" value="<?php echo $edit_row['nip']; ?>">
        Nama: <input type="text" name="nama" value="<?php echo $edit_row['nama']; ?>" required><br>
        Kelamin: <input type="text" name="kelamin" value="<?php echo $edit_row['kelamin']; ?>" required><br>
        Agama: <input type="text" name="agama" value="<?php echo $edit_row['agama']; ?>" required><br>
        Alamat : <input type="text" name="alamat" value="<?php echo $edit_row['alamat']; ?>"><br>
        <button type="submit" name="update">Update</button>
    </form>
    <?php endif; ?>
</body>
</html>