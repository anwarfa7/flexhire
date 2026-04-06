<?php
session_start();
if (isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

require_once $_SERVER['DOCUMENT_ROOT'].'/flexhire/config/db.php';
$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';
    $role     = $_POST['role'] ?? '';
    $phone    = trim($_POST['phone'] ?? '');
    $prof     = trim($_POST['profession'] ?? '');

    $allowed_roles = ['employer', 'jobseeker'];

    if (!$name || !$email || !$password || !$role) {
        $error = 'Please fill in all required fields.';
    } elseif (!in_array($role, $allowed_roles)) {
        $error = 'Invalid role selected.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = 'This email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, phone, profession) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$name, $email, $hash, $role, $phone, $prof]);
            $success = 'Account created! <a href="login.php">Sign in now →</a>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register — FlexHire</title>
<link rel="stylesheet" href="/flexhire/assets/css/style.css">
</head>
<body>
<div class="auth-page">

  <div class="auth-left">
    <div class="auth-brand">
      <div class="logo-big">Flex<span>Hire</span></div>
      <p class="auth-tagline">Join thousands of professionals and companies on FlexHire.</p>
    </div>
    <ul class="auth-features">
      <li><div class="feat-icon">✅</div><span>Free to create an account</span></li>
      <li><div class="feat-icon">🔒</div><span>Secure and private by default</span></li>
      <li><div class="feat-icon">⚡</div><span>Start in under 2 minutes</span></li>
    </ul>
  </div>

  <div class="auth-right" style="overflow-y:auto;">
    <div class="auth-form-box fade-up">
      <h2>Create account</h2>
      <p class="auth-subtitle">Join FlexHire today — it's free</p>

      <?php if ($error): ?>
        <div class="alert alert-error">⚠ <?= $error ?></div>
      <?php endif; ?>
      <?php if ($success): ?>
        <div class="alert alert-success">✓ <?= $success ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <!-- Role -->
        <div class="form-group">
          <label class="form-label">I am a…</label>
          <div class="role-selector">
            <label class="role-option">
              <input type="radio" name="role" value="jobseeker"
                <?= ($_POST['role'] ?? '') === 'jobseeker' ? 'checked' : '' ?>>
              <div class="role-label">
                <span class="role-emoji">🧑‍💻</span>
                <span>Job Seeker</span>
              </div>
            </label>
            <label class="role-option">
              <input type="radio" name="role" value="employer"
                <?= ($_POST['role'] ?? '') === 'employer' ? 'checked' : '' ?>>
              <div class="role-label">
                <span class="role-emoji">🏢</span>
                <span>Employer</span>
              </div>
            </label>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Full name *</label>
          <input type="text" name="name" class="form-control" placeholder="Your name"
                 value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label">Email address *</label>
          <input type="email" name="email" class="form-control" placeholder="you@example.com"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label">Phone</label>
          <input type="tel" name="phone" class="form-control" placeholder="05xxxxxxxx"
                 value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label">Profession / Job Title</label>
          <input type="text" name="profession" class="form-control" placeholder="e.g. Software Developer"
                 value="<?= htmlspecialchars($_POST['profession'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label">Password *</label>
          <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
        </div>

        <div class="form-group">
          <label class="form-label">Confirm Password *</label>
          <input type="password" name="confirm" class="form-control" placeholder="Repeat password" required>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;">
          Create Account
        </button>
      </form>

      <div class="auth-switch">
        Already have an account? <a href="login.php">Sign in</a>
      </div>
    </div>
  </div>

</div>
<script src="/flexhire/assets/js/main.js"></script>
</body>
</html>
