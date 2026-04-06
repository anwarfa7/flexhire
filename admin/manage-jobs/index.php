<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /flexhire/auth/login.php'); exit;
}
require_once $_SERVER['DOCUMENT_ROOT'].'/flexhire/config/db.php';

$msg = '';

// Delete
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM jobs WHERE id=?")->execute([(int)$_GET['delete']]);
    $msg = 'Job deleted successfully.';
}

// Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {
    $id   = (int)$_POST['edit_id'];
    $pdo->prepare("UPDATE jobs SET title=?,description=?,location=?,salary=?,category=?,duration=?,experience_level=? WHERE id=?")
        ->execute([
            $_POST['title'], $_POST['description'], $_POST['location'],
            (int)$_POST['salary'], $_POST['category'], $_POST['duration'],
            $_POST['experience_level'], $id
        ]);
    $msg = 'Job updated successfully.';
}

$search = trim($_GET['q'] ?? '');
$where  = '1';
$params = [];
if ($search) {
    $where  = "(j.title LIKE ? OR j.location LIKE ? OR j.category LIKE ?)";
    $params = ["%$search%", "%$search%", "%$search%"];
}

$jobs = $pdo->prepare("SELECT j.*, u.name AS employer_name FROM jobs j LEFT JOIN users u ON j.user_id=u.id WHERE $where ORDER BY j.created_at DESC");
$jobs->execute($params);
$jobs = $jobs->fetchAll();

$activePage = 'jobs';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Jobs — FlexHire Admin</title>
<link rel="stylesheet" href="/flexhire/assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include $_SERVER['DOCUMENT_ROOT'].'/flexhire/partials/admin-sidebar.php'; ?>
  <div class="main-content">

    <header class="topbar">
      <div class="page-title">Manage Jobs</div>
      <div class="topbar-actions">
        <div class="topbar-search">
          <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="color:var(--text-muted)">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
          </svg>
          <form method="GET" style="display:contents">
            <input type="text" name="q" placeholder="Search jobs…" value="<?= htmlspecialchars($search) ?>">
          </form>
        </div>
      </div>
    </header>

    <div class="page-body">

      <?php if ($msg): ?>
        <div class="alert alert-success fade-up">✓ <?= htmlspecialchars($msg) ?></div>
      <?php endif; ?>

      <div class="card fade-up">
        <div class="card-header">
          <span class="card-title">All Jobs <span style="color:var(--text-muted);font-weight:400;font-size:13px;">(<?= count($jobs) ?>)</span></span>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Job Title</th>
                <th>Employer</th>
                <th>Category</th>
                <th>Location</th>
                <th>Salary</th>
                <th>Level</th>
                <th>Posted</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($jobs as $i => $j): ?>
              <tr>
                <td style="color:var(--text-muted)"><?= $i+1 ?></td>
                <td><strong><?= htmlspecialchars($j['title']) ?></strong></td>
                <td><?= htmlspecialchars($j['employer_name'] ?? '—') ?></td>
                <td>
                  <?php if ($j['category']): ?>
                    <span class="badge badge-purple"><?= htmlspecialchars($j['category']) ?></span>
                  <?php else: echo '—'; endif; ?>
                </td>
                <td><?= htmlspecialchars($j['location'] ?: '—') ?></td>
                <td><?= $j['salary'] ? '$'.number_format($j['salary']) : '—' ?></td>
                <td>
                  <?php if ($j['experience_level']): ?>
                    <span class="badge badge-teal"><?= htmlspecialchars($j['experience_level']) ?></span>
                  <?php else: echo '—'; endif; ?>
                </td>
                <td><?= date('d M Y', strtotime($j['created_at'])) ?></td>
                <td>
                  <div style="display:flex;gap:6px">
                    <button class="btn btn-secondary btn-sm"
                            onclick="openJobModal(<?= htmlspecialchars(json_encode($j)) ?>)">Edit</button>
                    <a href="?delete=<?= $j['id'] ?>&q=<?= urlencode($search) ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this job?')">Delete</a>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
              <?php if (!$jobs): ?>
              <tr>
                <td colspan="9">
                  <div class="empty-state">
                    <div class="empty-icon">💼</div>
                    <h3>No jobs found</h3>
                    <p>No jobs posted yet.</p>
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

<!-- Edit Job Modal -->
<div class="modal-overlay" id="jobModal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Edit Job</span>
      <button class="modal-close" onclick="closeModal('jobModal')">×</button>
    </div>
    <form method="POST">
      <div class="modal-body">
        <input type="hidden" name="edit_id" id="j_id">
        <div class="form-group">
          <label class="form-label">Job Title</label>
          <input type="text" name="title" id="j_title" class="form-control" required>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
          <div class="form-group">
            <label class="form-label">Location</label>
            <input type="text" name="location" id="j_location" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Salary (USD)</label>
            <input type="number" name="salary" id="j_salary" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Category</label>
            <input type="text" name="category" id="j_category" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Duration</label>
            <input type="text" name="duration" id="j_duration" class="form-control" placeholder="e.g. Full-time">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Experience Level</label>
          <select name="experience_level" id="j_level" class="form-control">
            <option value="">— Select —</option>
            <option value="Entry">Entry</option>
            <option value="Mid">Mid</option>
            <option value="Senior">Senior</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="description" id="j_desc" class="form-control"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('jobModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script src="/flexhire/assets/js/main.js"></script>
<script>
function openJobModal(j) {
  document.getElementById('j_id').value       = j.id;
  document.getElementById('j_title').value    = j.title || '';
  document.getElementById('j_location').value = j.location || '';
  document.getElementById('j_salary').value   = j.salary || '';
  document.getElementById('j_category').value = j.category || '';
  document.getElementById('j_duration').value = j.duration || '';
  document.getElementById('j_level').value    = j.experience_level || '';
  document.getElementById('j_desc').value     = j.description || '';
  openModal('jobModal');
}
</script>
</body>
</html>
