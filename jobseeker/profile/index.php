<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'jobseeker') {
    header('Location: /flexhire/auth/login.php'); exit;
}
require_once $_SERVER['DOCUMENT_ROOT'].'/flexhire/config/db.php';
$uid = $_SESSION['user_id'];

$msg   = '';
$error = '';

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name  = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $prof  = trim($_POST['profession']);
    $email = trim($_POST['email']);

    if (!$name || !$email) {
        $error = 'Name and email are required.';
    } else {
        // Check email unique (exclude self)
        $check = $pdo->prepare("SELECT id FROM users WHERE email=? AND id!=?");
        $check->execute([$email, $uid]);
        if ($check->fetch()) {
            $error = 'Email already in use by another account.';
        } else {
            // Handle CV upload
            $cv = null;
            if (!empty($_FILES['cv_file']['name'])) {
                $ext = strtolower(pathinfo($_FILES['cv_file']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['pdf','doc','docx'])) {
                    $cv = 'cv_' . $uid . '_' . time() . '.' . $ext;
                    $uploadDir = $_SERVER['DOCUMENT_ROOT'].'/flexhire/uploads/';;
                    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                    move_uploaded_file($_FILES['cv_file']['tmp_name'], $uploadDir . $cv);
                } else {
                    $error = 'CV must be PDF, DOC, or DOCX.';
                }
            }

            if (!$error) {
                if ($cv) {
                    $pdo->prepare("UPDATE users SET name=?,email=?,phone=?,profession=?,cv_file=? WHERE id=?")
                        ->execute([$name,$email,$phone,$prof,$cv,$uid]);
                } else {
                    $pdo->prepare("UPDATE users SET name=?,email=?,phone=?,profession=? WHERE id=?")
                        ->execute([$name,$email,$phone,$prof,$uid]);
                }
                $_SESSION['name'] = $name;
                $msg = 'Profile updated successfully!';
            }
        }
    }
}

// Change password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_pass'])) {
    $current = $_POST['current_pass'];
    $new     = $_POST['new_pass'];
    $confirm = $_POST['confirm_pass'];

    $user = $pdo->prepare("SELECT password FROM users WHERE id=?");
    $user->execute([$uid]); $user = $user->fetch();

    if (!password_verify($current, $user['password'])) {
        $error = 'Current password is incorrect.';
    } elseif ($new !== $confirm) {
        $error = 'New passwords do not match.';
    } elseif (strlen($new) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([$hash, $uid]);
        $msg = 'Password changed successfully!';
    }
}

$user = $pdo->prepare("SELECT * FROM users WHERE id=?");
$user->execute([$uid]); $user = $user->fetch();

$activePage = 'profile';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile — FlexHire</title>
<link rel="stylesheet" href="/flexhire/assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include $_SERVER['DOCUMENT_ROOT'].'/flexhire/partials/jobseeker-sidebar.php'; ?>
  <div class="main-content">

    <header class="topbar">
      <div class="page-title">My Profile</div>
    </header>

    <div class="page-body">

      <?php if ($msg): ?>
        <div class="alert alert-success fade-up">✓ <?= htmlspecialchars($msg) ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-error fade-up">⚠ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <!-- Profile Header -->
      <div class="profile-header fade-up">
        <div class="profile-avatar"><?= strtoupper(substr($user['name'],0,1)) ?></div>
        <div class="profile-meta">
          <h2><?= htmlspecialchars($user['name']) ?></h2>
          <p><?= htmlspecialchars($user['profession'] ?: 'No profession set') ?> · <?= htmlspecialchars($user['email']) ?></p>
          <p style="margin-top:6px">
            <?php if ($user['phone']): ?>
              📞 <?= htmlspecialchars($user['phone']) ?>
            <?php endif; ?>
            <?php if ($user['cv_file']): ?>
              &nbsp;·&nbsp; 📄 <a href="/flexhire/uploads/<?= htmlspecialchars($user['cv_file']) ?>" target="_blank" style="color:var(--accent3)">View CV</a>
            <?php endif; ?>
          </p>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

        <!-- Edit Profile -->
        <div class="card fade-up">
          <div class="card-header">
            <span class="card-title">Edit Profile</span>
          </div>
          <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
              <div class="form-group">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-control"
                       value="<?= htmlspecialchars($user['name']) ?>" required>
              </div>
              <div class="form-group">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control"
                       value="<?= htmlspecialchars($user['email']) ?>" required>
              </div>
              <div class="form-group">
                <label class="form-label">Phone</label>
                <input type="tel" name="phone" class="form-control"
                       value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Profession / Job Title</label>
                <input type="text" name="profession" class="form-control"
                       value="<?= htmlspecialchars($user['profession'] ?? '') ?>"
                       placeholder="e.g. Software Developer">
              </div>
              <div class="form-group">
                <label class="form-label">Upload CV (PDF/DOC/DOCX)</label>
                <input type="file" name="cv_file" class="form-control" accept=".pdf,.doc,.docx">
                <?php if ($user['cv_file']): ?>
                  <div style="margin-top:6px;font-size:12px;color:var(--text-muted)">
                    Current: <?= htmlspecialchars($user['cv_file']) ?>
                  </div>
                <?php endif; ?>
              </div>
              <button type="submit" name="update_profile" class="btn btn-primary" style="width:100%;justify-content:center">
                Save Changes
              </button>
            </form>
          </div>
        </div>

        <!-- Change Password -->
        <div class="card fade-up delay-2">
          <div class="card-header">
            <span class="card-title">Change Password</span>
          </div>
          <div class="card-body">
            <form method="POST">
              <div class="form-group">
                <label class="form-label">Current Password</label>
                <input type="password" name="current_pass" class="form-control" placeholder="••••••••" required>
              </div>
              <div class="form-group">
                <label class="form-label">New Password</label>
                <input type="password" name="new_pass" class="form-control" placeholder="Min 6 characters" required>
              </div>
              <div class="form-group">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="confirm_pass" class="form-control" placeholder="Repeat new password" required>
              </div>
              <button type="submit" name="change_pass" class="btn btn-secondary" style="width:100%;justify-content:center">
                Update Password
              </button>
            </form>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
<script src="/flexhire/assets/js/main.js"></script>
</body>
</html>
