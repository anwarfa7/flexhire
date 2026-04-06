<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /flexhire/auth/login.php'); exit;
}
require_once $_SERVER['DOCUMENT_ROOT'].'/flexhire/config/db.php';

$msg = '';

// Delete user
if (isset($_GET['delete'])) {
    $del = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'")->execute([$del]);
    $msg = 'User deleted successfully.';
}

// Edit user (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {
    $id   = (int)$_POST['edit_id'];
    $name = trim($_POST['name']);
    $email= trim($_POST['email']);
    $role = $_POST['role'];
    $phone= trim($_POST['phone']);
    $prof = trim($_POST['profession']);
    $allowed = ['employer','jobseeker'];
    if ($name && $email && in_array($role, $allowed)) {
        $pdo->prepare("UPDATE users SET name=?,email=?,role=?,phone=?,profession=? WHERE id=?")
            ->execute([$name,$email,$role,$phone,$prof,$id]);
        $msg = 'User updated successfully.';
    }
}

// Search / filter
$search = trim($_GET['q'] ?? '');
$filter = $_GET['role'] ?? '';
$where  = "WHERE role != 'admin'";
$params = [];

if ($search) {
    $where .= " AND (name LIKE ? OR email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($filter) {
    $where .= " AND role = ?";
    $params[] = $filter;
}

$users = $pdo->prepare("SELECT * FROM users $where ORDER BY created_at DESC");
$users->execute($params);
$users = $users->fetchAll();

$activePage = 'users';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users — FlexHire Admin</title>
<link rel="stylesheet" href="/flexhire/assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include $_SERVER['DOCUMENT_ROOT'].'/flexhire/partials/admin-sidebar.php'; ?>
  <div class="main-content">

    <header class="topbar">
      <div class="page-title">Manage Users</div>
      <div class="topbar-actions">
        <div class="topbar-search">
          <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="color:var(--text-muted)">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
          </svg>
          <form method="GET" style="display:contents">
            <input type="text" name="q" placeholder="Search users…" value="<?= htmlspecialchars($search) ?>">
          </form>
        </div>
        <select class="form-control" style="width:auto;padding:8px 12px;font-size:13px;"
                onchange="window.location='?role='+this.value+'&q=<?= urlencode($search) ?>'">
          <option value="">All Roles</option>
          <option value="employer"   <?= $filter==='employer'   ? 'selected' : '' ?>>Employer</option>
          <option value="jobseeker"  <?= $filter==='jobseeker'  ? 'selected' : '' ?>>Job Seeker</option>
        </select>
      </div>
    </header>

    <div class="page-body">

      <?php if ($msg): ?>
        <div class="alert alert-success fade-up">✓ <?= htmlspecialchars($msg) ?></div>
      <?php endif; ?>

      <div class="card fade-up">
        <div class="card-header">
          <span class="card-title">All Users <span style="color:var(--text-muted);font-weight:400;font-size:13px;">(<?= count($users) ?>)</span></span>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>User</th>
                <th>Role</th>
                <th>Phone</th>
                <th>Profession</th>
                <th>Joined</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($users as $i => $u): ?>
              <tr>
                <td style="color:var(--text-muted)"><?= $i+1 ?></td>
                <td>
                  <div style="display:flex;align-items:center;gap:10px">
                    <div class="avatar" style="width:32px;height:32px;font-size:12px">
                      <?= strtoupper(substr($u['name'],0,1)) ?>
                    </div>
                    <div>
                      <strong><?= htmlspecialchars($u['name']) ?></strong><br>
                      <span style="font-size:12px;color:var(--text-muted)"><?= htmlspecialchars($u['email']) ?></span>
                    </div>
                  </div>
                </td>
                <td>
                  <span class="badge <?= $u['role']==='employer' ? 'badge-purple' : 'badge-teal' ?>">
                    <?= ucfirst($u['role']) ?>
                  </span>
                </td>
                <td><?= htmlspecialchars($u['phone'] ?: '—') ?></td>
                <td><?= htmlspecialchars($u['profession'] ?: '—') ?></td>
                <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                <td>
                  <div style="display:flex;gap:6px">
                    <button class="btn btn-secondary btn-sm"
                            onclick="openEditModal(<?= htmlspecialchars(json_encode($u)) ?>)">
                      Edit
                    </button>
                    <a href="?delete=<?= $u['id'] ?>&q=<?= urlencode($search) ?>&role=<?= urlencode($filter) ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this user? This cannot be undone.')">
                      Delete
                    </a>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
              <?php if (!$users): ?>
              <tr>
                <td colspan="7">
                  <div class="empty-state">
                    <div class="empty-icon">👥</div>
                    <h3>No users found</h3>
                    <p>Try adjusting your search or filter.</p>
                  </div>
                </td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal-overlay" id="editModal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Edit User</span>
      <button class="modal-close" onclick="closeModal('editModal')">×</button>
    </div>
    <form method="POST" action="">
      <div class="modal-body">
        <input type="hidden" name="edit_id" id="edit_id">
        <div class="form-group">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" id="edit_name" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" name="email" id="edit_email" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Role</label>
          <select name="role" id="edit_role" class="form-control">
            <option value="jobseeker">Job Seeker</option>
            <option value="employer">Employer</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Phone</label>
          <input type="tel" name="phone" id="edit_phone" class="form-control">
        </div>
        <div class="form-group">
          <label class="form-label">Profession</label>
          <input type="text" name="profession" id="edit_profession" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script src="/flexhire/assets/js/main.js"></script>
<script>
function openEditModal(user) {
  document.getElementById('edit_id').value         = user.id;
  document.getElementById('edit_name').value       = user.name;
  document.getElementById('edit_email').value      = user.email;
  document.getElementById('edit_role').value       = user.role;
  document.getElementById('edit_phone').value      = user.phone || '';
  document.getElementById('edit_profession').value = user.profession || '';
  openModal('editModal');
}
</script>
</body>
</html>
