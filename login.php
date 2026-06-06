<?php
session_start();
require_once __DIR__ . '/config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email && $password) {
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM admins WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin']    = ['id' => $admin['id'], 'name' => $admin['name'], 'email' => $admin['email']];
            header('Location: /order-management/index.php');
            exit;
        } else {
            $error = 'Email hoặc mật khẩu không đúng!';
        }
    } else {
        $error = 'Vui lòng nhập đầy đủ thông tin!';
    }
}

if (!empty($_SESSION['admin_id'])) {
    header('Location: /order-management/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Đăng Nhập | ThanhDinh</title>
  <meta name="description" content="Đăng nhập hệ thống quản lý đơn hàng ThanhDinh"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="/order-management/assets/css/style.css?v=4"/>
</head>
<body>
<div class="login-page">
  <!-- Animated particles -->
  <div class="login-particles" id="particles"></div>

  <div class="login-card">
    <div class="login-logo">
      <div class="login-logo-icon">TD</div>
      <h1 class="login-title">ThanhDinh</h1>
      <p class="login-subtitle">Hệ thống quảný đơn hàng</p>
    </div>

    <?php if ($error): ?>
    <div class="alert alert-danger">
      <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="" id="loginForm">
      <div class="form-group">
        <label for="email"><i class="fas fa-envelope"></i> Email</label>
        <input type="email" id="email" name="email"
               placeholder="admin@shop.com"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
               required autocomplete="email"/>
      </div>
      <div class="form-group" style="position:relative">
        <label for="password"><i class="fas fa-lock"></i> Mật khẩu</label>
        <input type="password" id="password" name="password"
               placeholder="••••••••" required autocomplete="current-password"/>
        <button type="button" onclick="togglePassword()" 
                style="position:absolute;right:12px;top:36px;background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:14px;padding:6px"
                id="togglePwdBtn">
          <i class="fas fa-eye"></i>
        </button>
      </div>
      <button type="submit" class="btn btn-primary login-btn" id="loginBtn">
        <i class="fas fa-sign-in-alt"></i> Đăng nhập
      </button>
    </form>

    <!-- <p style="text-align:center;margin-top:24px;color:var(--text-muted);font-size:12px;">
      Demo: <strong>admin@shop.com</strong> / <strong>password</strong>
    </p> -->
  </div>
</div>

<script>
// Password toggle
function togglePassword() {
  const pwd = document.getElementById('password');
  const icon = document.getElementById('togglePwdBtn').querySelector('i');
  if (pwd.type === 'password') {
    pwd.type = 'text';
    icon.className = 'fas fa-eye-slash';
  } else {
    pwd.type = 'password';
    icon.className = 'fas fa-eye';
  }
}

// Animated particles
(function() {
  const container = document.getElementById('particles');
  for (let i = 0; i < 30; i++) {
    const span = document.createElement('span');
    span.style.left = Math.random() * 100 + '%';
    span.style.top = Math.random() * 100 + '%';
    span.style.width = span.style.height = (Math.random() * 4 + 1) + 'px';
    span.style.animationDuration = (Math.random() * 4 + 3) + 's';
    span.style.animationDelay = (Math.random() * 3) + 's';
    span.style.opacity = Math.random() * 0.4 + 0.1;
    container.appendChild(span);
  }
})();

// Submit loading state
document.getElementById('loginForm').addEventListener('submit', function() {
  const btn = document.getElementById('loginBtn');
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang đăng nhập...';
  btn.disabled = true;
});
</script>
</body>
</html>
