<?php
session_start();
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'];
    if ($role === 'admin') header('Location: /flexhire/admin/dashboard.php');
    elseif ($role === 'employer') header('Location: /flexhire/employer/dashboard.php');
    else header('Location: /flexhire/jobseeker/dashboard.php');
    exit;
}

require_once $_SERVER['DOCUMENT_ROOT'].'/flexhire/config/db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];

            if ($user['role'] === 'admin')         header('Location: /flexhire/admin/dashboard.php');
            elseif ($user['role'] === 'employer')  header('Location: /flexhire/employer/dashboard.php');
            else                                   header('Location: /flexhire/jobseeker/dashboard.php');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — FlexHire</title>
<link rel="stylesheet" href="/flexhire/assets/css/style.css">
</head>
<body>
<div class="auth-page">

  <!-- Left Panel -->
  <div class="auth-left">
    <div class="auth-brand">
      <div class="logo-big">Flex<span>Hire</span></div>
      <p class="auth-tagline">The modern platform connecting top talent with great opportunities.</p>
    </div>
    <ul class="auth-features">
      <li>
        <div class="feat-icon">🚀</div>
        <span>Post jobs and find candidates fast</span>
      </li>
      <li>
        <div class="feat-icon">💼</div>
        <span>Browse thousands of open positions</span>
      </li>
      <li>
        <div class="feat-icon">📄</div>
        <span>Manage applications in one place</span>
      </li>
      <li>
        <div class="feat-icon">⭐</div>
        <span>Build your professional reputation</span>
      </li>
    </ul>
  </div>

  <!-- Right Panel -->
  <div class="auth-right">
    <div class="auth-form-box fade-up">
      <h2>Welcome back</h2>
      <p class="auth-subtitle">Sign in to your FlexHire account</p>

      <?php if ($error): ?>
        <div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="form-group">
          <label class="form-label">Email address</label>
          <input type="email" name="email" class="form-control"
                 placeholder="you@example.com"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control"
                 placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;">
          Sign In
        </button>
      </form>

      <div class="auth-switch">
        Don't have an account? <a href="register.php">Create one</a>
      </div>
    </div>
  </div>

</div>
<script src="/flexhire/assets/js/main.js"></script>
</body>
</html>
