<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'jobseeker') {
    header('Location: /flexhire/auth/login.php'); exit;
}
require_once $_SERVER['DOCUMENT_ROOT'].'/flexhire/config/db.php';
$uid = $_SESSION['user_id'];

$filter = $_GET['status'] ?? '';
$where  = "WHERE a.user_id=?";
$params = [$uid];
if (in_array($filter, ['pending','accepted','rejected'])) {
    $where .= " AND a.status=?";
    $params[] = $filter;
}

$apps = $pdo->prepare("SELECT a.*, j.title, j.salary, j.location, j.category, j.duration, j.experience_level, u.name AS employer_name FROM applications a LEFT JOIN jobs j ON a.job_id=j.id LEFT JOIN users u ON j.user_id=u.id $where ORDER BY a.applied_date DESC");
$apps->execute($params);
$apps = $apps->fetchAll();

$activePage = 'apps';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Applications — FlexHire</title>
<link rel="stylesheet" href="/flexhire/assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include $_SERVER['DOCUMENT_ROOT'].'/flexhire/partials/jobseeker-sidebar.php'; ?>
  <div class="main-content">

    <header class="topbar">
      <div class="page-title">My Applications</div>
      <div class="topbar-actions">
        <?php foreach ([''=>'All', 'pending'=>'Pending', 'accepted'=>'Accepted', 'rejected'=>'Rejected'] as $val => $label): ?>
          <a href="?status=<?= $val ?>"
             class="btn <?= $filter===$val ? 'btn-primary' : 'btn-secondary' ?> btn-sm">
            <?= $label ?>
          </a>
        <?php endforeach; ?>
      </div>
    </header>

    <div class="page-body">
      <?php if ($apps): ?>
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:18px">
        <?php
          $statusBadge  = ['pending'=>'badge-yellow','accepted'=>'badge-green','rejected'=>'badge-red'];
          $statusIcons  = ['pending'=>'⏳','accepted'=>'✅','rejected'=>'❌'];
        ?>
        <?php foreach ($apps as $a): ?>
        <div class="card fade-up" style="border-radius:var(--radius)">
          <div class="card-body">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:14px">
              <span class="badge <?= $statusBadge[$a['status']] ?? 'badge-yellow' ?>">
                <?= $statusIcons[$a['status']] ?? '' ?> <?= ucfirst($a['status']) ?>
              </span>
              <span style="font-size:12px;color:var(--text-muted)"><?= date('d M Y', strtotime($a['applied_date'])) ?></span>
            </div>

            <h3 style="font-size:16px;margin-bottom:6px"><?= htmlspecialchars($a['title'] ?? 'Deleted Job') ?></h3>

            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px">
              <?php if ($a['employer_name']): ?>
              <span style="font-size:12.5px;color:var(--text-muted)">🏢 <?= htmlspecialchars($a['employer_name']) ?></span>
              <?php endif; ?>
              <?php if ($a['location']): ?>
              <span style="font-size:12.5px;color:var(--text-muted)">📍 <?= htmlspecialchars($a['location']) ?></span>
              <?php endif; ?>
              <?php if ($a['salary']): ?>
              <span style="font-size:12.5px;color:var(--accent3);font-weight:600">$<?= number_format($a['salary']) ?></span>
              <?php endif; ?>
            </div>

            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px">
              <?php if ($a['category']): ?>
              <span class="badge badge-purple"><?= htmlspecialchars($a['category']) ?></span>
              <?php endif; ?>
              <?php if ($a['duration']): ?>
              <span class="badge badge-teal"><?= htmlspecialchars($a['duration']) ?></span>
              <?php endif; ?>
              <?php if ($a['experience_level']): ?>
              <span class="badge" style="background:rgba(255,107,107,.12);color:#FF6B6B"><?= htmlspecialchars($a['experience_level']) ?></span>
              <?php endif; ?>
            </div>

            <?php if ($a['cover_letter']): ?>
            <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-sm);padding:10px 12px;font-size:13px;color:var(--text-sub);line-height:1.6">
              <?= nl2br(htmlspecialchars(substr($a['cover_letter'], 0, 140))) ?><?= strlen($a['cover_letter']) > 140 ? '…' : '' ?>
            </div>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <?php else: ?>
      <div class="card">
        <div class="empty-state">
          <div class="empty-icon">📋</div>
          <h3>No applications <?= $filter ? "with status \"$filter\"" : '' ?></h3>
          <p>Go back to dashboard to browse and apply for jobs.</p>
          <a href="/flexhire/jobseeker/dashboard.php" class="btn btn-primary" style="margin-top:16px">Browse Jobs</a>
        </div>
      </div>
      <?php endif; ?>
    </div>

  </div>
</div>
<script src="/flexhire/assets/js/main.js"></script>
</body>
</html>
