<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "arsip");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_file = basename($_FILES['file']['name']);
    $target_dir = "uploads/";
    $target_file = $target_dir . $nama_file;

    // Buat folder uploads kalau belum ada
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO arsip_file (nama_file, path_file, tanggal_upload) VALUES (?, ?, NOW())");
        $stmt->bind_param("ss", $nama_file, $target_file);
        $stmt->execute();
        $stmt->close();
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Gagal mengupload file!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Upload Arsip</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="card shadow">
      <div class="card-header bg-primary text-white">
        <h4>Upload Arsip</h4>
      </div>
      <div class="card-body">
        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
          <div class="mb-3">
            <label for="file" class="form-label">Pilih File</label>
            <input type="file" name="file" id="file" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-success">Upload</button>
          <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
