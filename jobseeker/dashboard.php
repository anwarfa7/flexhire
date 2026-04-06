<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'jobseeker') {
    header('Location: /flexhire/auth/login.php'); exit;
}
require_once $_SERVER['DOCUMENT_ROOT'].'/flexhire/config/db.php';
$uid = $_SESSION['user_id'];

$totalApps  = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE user_id=?");
$totalApps->execute([$uid]); $totalApps = $totalApps->fetchColumn();

$pendingApps = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE user_id=? AND status='pending'");
$pendingApps->execute([$uid]); $pendingApps = $pendingApps->fetchColumn();

$acceptedApps = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE user_id=? AND status='accepted'");
$acceptedApps->execute([$uid]); $acceptedApps = $acceptedApps->fetchColumn();

$recentApps = $pdo->prepare("SELECT a.*, j.title, j.salary, j.location, j.category FROM applications a LEFT JOIN jobs j ON a.job_id=j.id WHERE a.user_id=? ORDER BY a.applied_date DESC LIMIT 5");
$recentApps->execute([$uid]); $recentApps = $recentApps->fetchAll();

// Available jobs not applied to
$availableJobs = $pdo->prepare("SELECT j.*, u.name AS employer_name FROM jobs j LEFT JOIN users u ON j.user_id=u.id WHERE j.id NOT IN (SELECT job_id FROM applications WHERE user_id=?) ORDER BY j.created_at DESC LIMIT 6");
$availableJobs->execute([$uid]); $availableJobs = $availableJobs->fetchAll();

$activePage = 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Dashboard — FlexHire</title>
<link rel="stylesheet" href="/flexhire/assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include $_SERVER['DOCUMENT_ROOT'].'/flexhire/partials/jobseeker-sidebar.php'; ?>
  <div class="main-content">

    <header class="topbar">
      <div class="page-title">My Dashboard</div>
    </header>

    <div class="page-body">

      <div class="stats-grid">
        <div class="stat-card accent fade-up delay-1">
          <div class="stat-icon accent">📋</div>
          <div class="stat-value"><?= $totalApps ?></div>
          <div class="stat-label">Total Applications</div>
        </div>
        <div class="stat-card accent3 fade-up delay-2">
          <div class="stat-icon accent3">⏳</div>
          <div class="stat-value"><?= $pendingApps ?></div>
          <div class="stat-label">Pending</div>
        </div>
        <div class="stat-card success fade-up delay-3">
          <div class="stat-icon success">✅</div>
          <div class="stat-value"><?= $acceptedApps ?></div>
          <div class="stat-label">Accepted</div>
        </div>
      </div>

      <!-- Recent Applications -->
      <div class="card fade-up" style="margin-bottom:24px">
        <div class="card-header">
          <span class="card-title">Recent Applications</span>
          <a href="/flexhire/jobseeker/applications/index.php" class="btn btn-secondary btn-sm">View All</a>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>Job</th><th>Category</th><th>Status</th><th>Applied</th></tr>
            </thead>
            <tbody>
              <?php foreach ($recentApps as $a): ?>
              <tr>
                <td>
                  <strong><?= htmlspecialchars($a['title'] ?? '—') ?></strong><br>
                  <span style="font-size:12px;color:var(--text-muted)"><?= htmlspecialchars($a['location'] ?? '') ?></span>
                </td>
                <td><?= $a['category'] ? '<span class="badge badge-purple">'.htmlspecialchars($a['category']).'</span>' : '—' ?></td>
                <td>
                  <?php
                    $badges = ['pending'=>'badge-yellow','accepted'=>'badge-green','rejected'=>'badge-red'];
                    $icons  = ['pending'=>'⏳','accepted'=>'✅','rejected'=>'❌'];
                  ?>
                  <span class="badge <?= $badges[$a['status']] ?? 'badge-yellow' ?>">
                    <?= $icons[$a['status']] ?? '' ?> <?= ucfirst($a['status']) ?>
                  </span>
                </td>
                <td><?= date('d M Y', strtotime($a['applied_date'])) ?></td>
              </tr>
              <?php endforeach; ?>
              <?php if (!$recentApps): ?>
              <tr><td colspan="4">
                <div class="empty-state">
                  <div class="empty-icon">📋</div>
                  <h3>No applications yet</h3>
                  <p>Browse jobs below and start applying!</p>
                </div>
              </td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Available Jobs -->
      <?php if ($availableJobs): ?>
      <div class="card-title" style="margin-bottom:14px;font-family:'Syne',sans-serif;font-size:16px;font-weight:700;">
        Open Positions For You
      </div>
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px">
        <?php foreach ($availableJobs as $j): ?>
        <div class="card fade-up" style="border-radius:var(--radius);transition:border-color .2s,transform .2s;"
             onmouseover="this.style.borderColor='rgba(108,99,255,.3)';this.style.transform='translateY(-2px)'"
             onmouseout="this.style.borderColor='var(--border)';this.style.transform=''">
          <div class="card-body">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px">
              <span class="badge badge-purple"><?= htmlspecialchars($j['category'] ?: 'General') ?></span>
              <?php if ($j['salary']): ?>
              <span style="font-family:'Syne',sans-serif;font-weight:700;color:var(--accent3);font-size:13px">
                $<?= number_format($j['salary']) ?>
              </span>
              <?php endif; ?>
            </div>
            <h3 style="font-size:15px;margin-bottom:6px"><?= htmlspecialchars($j['title']) ?></h3>
            <p style="font-size:12.5px;color:var(--text-muted);margin-bottom:14px">
              🏢 <?= htmlspecialchars($j['employer_name'] ?? '—') ?> &nbsp;·&nbsp;
              📍 <?= htmlspecialchars($j['location'] ?: 'Remote') ?>
            </p>
            <button class="btn btn-primary btn-sm" style="width:100%;justify-content:center"
                    onclick="openApplyModal(<?= $j['id'] ?>, '<?= htmlspecialchars($j['title'], ENT_QUOTES) ?>')">
              Apply Now
            </button>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

    </div>
  </div>
</div>

<!-- Apply Modal -->
<div class="modal-overlay" id="applyModal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Apply — <span id="applyJobTitle"></span></span>
      <button class="modal-close" onclick="closeModal('applyModal')">×</button>
    </div>
    <form method="POST" action="/flexhire/jobseeker/applications/apply.php">
      <div class="modal-body">
        <input type="hidden" name="job_id" id="applyJobId">
        <div class="form-group">
          <label class="form-label">Cover Letter</label>
          <textarea name="cover_letter" class="form-control" rows="6"
                    placeholder="Tell the employer why you're a great fit…"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('applyModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit Application</button>
      </div>
    </form>
  </div>
</div>

<script src="/flexhire/assets/js/main.js"></script>
<script>
function openApplyModal(id, title) {
  document.getElementById('applyJobId').value  = id;
  document.getElementById('applyJobTitle').textContent = title;
  openModal('applyModal');
}
</script>
</body>
</html>
