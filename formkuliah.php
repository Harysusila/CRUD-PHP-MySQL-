<?php
include 'koneksi.php';

// Insert Data Matakuliah
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create'])) {
    $kode_kul = $_POST['kode_kul'];
    $nama_kul = $_POST['nama_kul'];
    $sks = $_POST['sks'];
    $semester = $_POST['semester'];
    
    $stmt = $conn->prepare("INSERT INTO tbkuliah (kode_kul, nama_kul, sks, semester) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssii", $kode_kul, $nama_kul, $sks, $semester);
    $stmt->execute();
    $stmt->close();
    header("Location: formkuliah.php");
}

// Update Data Matakuliah
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $kode_kul = $_POST['kode_kul'];
    $nama_kul = $_POST['nama_kul'];
    $sks = $_POST['sks'];
    $semester = $_POST['semester'];
    
    $stmt = $conn->prepare("UPDATE tbkuliah SET nama_kul=?, sks=?, semester=? WHERE kode_kul=?");
    $stmt->bind_param("siis", $nama_kul, $sks, $semester, $kode_kul);
    $stmt->execute();
    $stmt->close();
    header("Location: formkuliah.php");
}

// Delete Data Dosen
if (isset($_GET['delete'])) {
    $kode_kul = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM tbkuliah WHERE kode_kul=?");
    $stmt->bind_param("s", $kode_kul);
    $stmt->execute();
    $stmt->close();
    header("Location: formkuliah.php");
}

// Fetch data
$result = $conn->query("SELECT * FROM tbkuliah");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Matakuliah</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        form { margin-bottom: 20px; }
        input { margin: 5px; padding: 5px; }
    </style>
</head>
<body>
    <h1>Kelola Data Matakuliah</h1>
    <a href="index.php">Kembali ke Menu Utama</a>
    
    <!-- Form Tambah Data -->
    <h2>Tambah Matakuliah</h2>
    <form method="POST">
        Kode Matakuliah: <input type="text" name="kode_kul" required><br>
        Nama Matakuliah: <input type="text" name="nama_kul" required><br>
        SKS: <input type="text" name="sks" required><br>
        Semester: <input type="text" name="semester" required><br>
        <button type="submit" name="create">Tambah</button>
    </form>
    
    <!-- List Data -->
    <h2>Daftar Matakuliah</h2>
    <table>
        <tr><th>Kode Matakuliah</th><th>Nama Matakuliah</th><th>SKS</th><th>Semester</th><th>Aksi</th></tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['kode_kul']; ?></td>
            <td><?php echo $row['nama_kul']; ?></td>
            <td><?php echo $row['sks']; ?></td>
            <td><?php echo $row['semester']; ?></td>
            <td>
                <a href="?edit=<?php echo $row['kode_kul']; ?>">Edit</a> |
                <a href="?delete=<?php echo $row['kode_kul']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <!-- Fungsi Edit -->
    <?php if (isset($_GET['edit'])): 
        $kode_kul = $_GET['edit'];
        $edit_result = $conn->query("SELECT * FROM tbkuliah WHERE kode_kul='$kode_kul'");
        if ($edit_result === false) {
            die("Query gagal: " . $conn->error); 
        }
        $edit_row = $edit_result->fetch_assoc();
    ?>
    <!--Form Edit Data-->
    <h2>Edit Matakuliah</h2>
    <form method="POST">
        <input type="hidden" name="kode_kul" value="<?php echo $edit_row['kode_kul']; ?>">
        Nama Matakuliah: <input type="text" name="nama_kul" value="<?php echo $edit_row['nama_kul']; ?>" required><br>
        SKS: <input type="text" name="sks" value="<?php echo $edit_row['sks']; ?>" required><br>
        Semester: <input type="text" name="semester" value="<?php echo $edit_row['semester']; ?>" required><br>
        <button type="submit" name="update">Update</button>
    </form>
    <?php endif; ?>
</body>
</html>