<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - Sistem Arsip Digital</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style/login.css"/>
</head>
<body>
  <div class="login-container">
    <!-- Background decorative elements -->
    <div class="bg-decoration">
      <div class="circle circle-1"></div>
      <div class="circle circle-2"></div>
      <div class="circle circle-3"></div>
    </div>

    <!-- Login Card -->
    <main class="login-card">
      <!-- Header Section -->
      <div class="login-header">
        <div class="logo">
          <i class="fas fa-archive"></i>
        </div>
        <h1 class="system-title">Sistem Arsip Digital</h1>
        <p class="system-subtitle">Masuk ke akun Anda untuk mengakses arsip</p>
      </div>

      <!-- Login Form -->
      <section class="login-form-section">
        <form action="proses_login.php" method="post" class="login-form" id="loginForm">
          <div class="form-group">
            <label for="username" class="form-label">
              <i class="fas fa-user"></i>
              Username
            </label>
            <div class="input-wrapper">
              <input type="text" id="username" name="username" class="form-input" 
                     placeholder="Masukkan username Anda" required />
              <span class="input-focus-border"></span>
            </div>
          </div>

          <div class="form-group">
            <label for="password" class="form-label">
              <i class="fas fa-lock"></i>
              Password
            </label>
            <div class="input-wrapper">
              <input type="password" id="password" name="password" class="form-input" 
                     placeholder="Masukkan password Anda" required />
              <button type="button" class="password-toggle" id="togglePassword">
                <i class="fas fa-eye"></i>
              </button>
              <span class="input-focus-border"></span>
            </div>
          </div>

          <button type="submit" class="login-btn" id="loginBtn">
            <span class="btn-text">
              <i class="fas fa-sign-in-alt"></i>
              Masuk ke Sistem
            </span>
            <span class="btn-loading" style="display: none;">
              <i class="fas fa-spinner fa-spin"></i>
              Memverifikasi...
            </span>
          </button>
        </form>

        <!-- Additional Info -->
        <div class="login-footer">
          <div class="help-text">
            <p><i class="fas fa-info-circle"></i> Hubungi administrator jika mengalami kendala login</p>
          </div>
        </div>
      </section>
    </main>

    <!-- Error Toast -->
    <div class="error-toast" id="errorToast" style="display: none;">
      <div class="toast-content">
        <i class="fas fa-exclamation-circle"></i>
        <span class="toast-message">Username atau password salah!</span>
      </div>
      <button class="toast-close" id="closeToast">
        <i class="fas fa-times"></i>
      </button>
    </div>
  </div>

  <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      showErrorToast();
    });
  </script>
  <?php endif; ?>

  <script src="script/login.js"></script>
</body>
</html>