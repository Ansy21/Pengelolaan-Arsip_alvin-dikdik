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

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Cari file berdasarkan ID
    $sql = "SELECT path_file FROM arsip_file WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $filePath = $row['path_file'];

        // Hapus file di server jika ada
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Hapus data di database
        $deleteSql = "DELETE FROM arsip_file WHERE id = ?";
        $stmtDelete = $conn->prepare($deleteSql);
        $stmtDelete->bind_param("i", $id);
        $stmtDelete->execute();
    }
}

header("Location: dashboard.php");
exit;
