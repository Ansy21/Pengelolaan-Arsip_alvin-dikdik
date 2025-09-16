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

// Variabel pencarian & filter
$search = isset($_GET['search']) ? $_GET['search'] : "";
$filter = isset($_GET['filter']) ? $_GET['filter'] : "all";

// Query dasar
$sql = "SELECT * FROM arsip_file WHERE 1=1";

// Tambahkan filter pencarian
if ($search != "") {
    $sql .= " AND nama_file LIKE ?";
    $params[] = "%" . $search . "%";
    $types = "s";
}

// Tambahkan filter ekstensi
if ($filter == "gambar") {
    $sql .= " AND (nama_file LIKE '%.jpg' OR nama_file LIKE '%.jpeg' OR nama_file LIKE '%.png' OR nama_file LIKE '%.gif')";
} elseif ($filter == "pdf") {
    $sql .= " AND nama_file LIKE '%.pdf'";
} elseif ($filter == "lainnya") {
    $sql .= " AND (nama_file NOT LIKE '%.jpg' 
                  AND nama_file NOT LIKE '%.jpeg' 
                  AND nama_file NOT LIKE '%.png' 
                  AND nama_file NOT LIKE '%.gif' 
                  AND nama_file NOT LIKE '%.pdf')";
}

// Eksekusi query
if (isset($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}

if (!$result) {
    die("Query error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Arsip Digital</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="Style/dashboard.css" rel="stylesheet">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
      <a class="navbar-brand" href="#">
        <i class="fas fa-archive"></i>
        Dashboard Arsip Digital
      </a>
      <div class="d-flex align-items-center gap-3">
        <div class="user-info d-none d-sm-block">
          <p class="user-name"><?php echo htmlspecialchars($_SESSION['nama']); ?></p>
          <p class="user-nip">NIP: <?php echo htmlspecialchars($_SESSION['nip']); ?></p>
        </div>
        <a href="logout.php" class="btn logout-btn">
          <i class="fas fa-sign-out-alt me-1"></i>
          Logout
        </a>
      </div>
    </div>
  </nav>

  <div class="container main-container">
    <!-- Page Header -->
    <div class="page-header fade-in">
      <div class="d-flex justify-content-between align-items-center">
        <h1 class="page-title">
          <i class="fas fa-folder-open"></i>
          Manajemen Arsip
        </h1>
        <a href="upload.php" class="btn btn-success upload-btn">
          <i class="fas fa-cloud-upload-alt"></i>
          Upload Arsip Baru
        </a>
      </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="search-card fade-in">
      <form method="get" class="row g-3 align-items-end">
        <div class="col-md-6">
          <label class="form-label fw-semibold text-secondary">
            <i class="fas fa-search me-2"></i>Pencarian File
          </label>
          <input type="text" name="search" class="form-control search-input" 
                 placeholder="Masukkan nama file yang dicari..." 
                 value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold text-secondary">
            <i class="fas fa-filter me-2"></i>Filter Berdasarkan Jenis
          </label>
          <div class="filter-buttons">
            <button type="submit" name="filter" value="all" 
                    class="btn <?php if($filter=="all") echo "active"; ?>">
              <i class="fas fa-list me-1"></i>Semua
            </button>
            <button type="submit" name="filter" value="gambar" 
                    class="btn <?php if($filter=="gambar") echo "active"; ?>">
              <i class="fas fa-image me-1"></i>Gambar
            </button>
            <button type="submit" name="filter" value="pdf" 
                    class="btn <?php if($filter=="pdf") echo "active"; ?>">
              <i class="fas fa-file-pdf me-1"></i>PDF
            </button>
            <button type="submit" name="filter" value="lainnya" 
                    class="btn <?php if($filter=="lainnya") echo "active"; ?>">
              <i class="fas fa-file-alt me-1"></i>Lainnya
            </button>
          </div>
        </div>
      </form>
    </div>

    <!-- Table Card -->
    <div class="table-card fade-in">
      <h3 class="table-header">
        <i class="fas fa-database"></i>
        Daftar Arsip Digital
      </h3>
      
      <div class="table-responsive">
        <table class="table custom-table">
          <thead>
            <tr>
              <th width="60"></i>No</th>
              <th><i class="fas fa-file me-2"></i>Nama File</th>
              <th width="180"><i class="fas fa-calendar-alt me-2"></i>Tanggal Upload</th>
              <th width="160" class="text-center"><i class="fas fa-cogs me-2"></i>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result->num_rows > 0): ?>
              <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><span class="badge bg-primary"><?php echo $no++; ?></span></td>
                  <td><div class="file-name"><?php echo htmlspecialchars($row['nama_file']); ?></div></td>
                  <td>
                    <div class="date-text">
                      <i class="fas fa-clock me-1"></i>
                      <?php echo date('d/m/Y H:i', strtotime($row['tanggal_upload'])); ?>
                    </div>
                  </td>
                  <td class="text-center">
                    <a href="<?php echo htmlspecialchars($row['path_file']); ?>" 
                       target="_blank" 
                       class="btn btn-view action-btn" title="Lihat File">
                      <i class="fas fa-eye"></i> Lihat
                    </a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" 
                       onclick="return confirm('Yakin ingin menghapus arsip ini?');"
                       class="btn btn-danger action-btn" title="Hapus File">
                      <i class="fas fa-trash-alt"></i> Hapus
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" class="no-data">
                  <i class="fas fa-inbox"></i>
                  <h5 class="mt-3 text-muted">Tidak Ada Arsip Ditemukan</h5>
                  <p class="text-muted">Belum ada file yang sesuai dengan kriteria pencarian Anda.</p>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script/dashboard.js"></script>
</body>
</html>
