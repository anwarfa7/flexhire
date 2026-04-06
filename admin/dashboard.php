<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /flexhire/auth/login.php'); exit;
}
require_once $_SERVER['DOCUMENT_ROOT'].'/flexhire/config/db.php';

$totalUsers    = $pdo->query("SELECT COUNT(*) FROM users WHERE role != 'admin'")->fetchColumn();
$totalJobs     = $pdo->query("SELECT COUNT(*) FROM jobs")->fetchColumn();
$totalApps     = $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();
$totalContracts= $pdo->query("SELECT COUNT(*) FROM contracts")->fetchColumn();

$recentUsers = $pdo->query("SELECT * FROM users WHERE role != 'admin' ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recentJobs  = $pdo->query("SELECT j.*, u.name as employer_name FROM jobs j LEFT JOIN users u ON j.user_id=u.id ORDER BY j.created_at DESC LIMIT 5")->fetchAll();

$activePage = 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard — FlexHire</title>
<link rel="stylesheet" href="/flexhire/assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include $_SERVER['DOCUMENT_ROOT'].'/flexhire/partials/admin-sidebar.php'; ?>
  <div class="main-content">

    <!-- Topbar -->
    <header class="topbar">
      <div class="page-title">Dashboard</div>
      <div class="topbar-actions">
        <span style="font-size:13px;color:var(--text-muted);">
          <?= date('D, d M Y') ?>
        </span>
      </div>
    </header>

    <!-- Body -->
    <div class="page-body">

      <!-- Stats -->
      <div class="stats-grid">
        <div class="stat-card accent fade-up delay-1">
          <div class="stat-icon accent">👥</div>
          <div class="stat-value"><?= $totalUsers ?></div>
          <div class="stat-label">Total Users</div>
        </div>
        <div class="stat-card accent2 fade-up delay-2">
          <div class="stat-icon accent2">💼</div>
          <div class="stat-value"><?= $totalJobs ?></div>
          <div class="stat-label">Active Jobs</div>
        </div>
        <div class="stat-card accent3 fade-up delay-3">
          <div class="stat-icon accent3">📋</div>
          <div class="stat-value"><?= $totalApps ?></div>
          <div class="stat-label">Applications</div>
        </div>
        <div class="stat-card success fade-up delay-4">
          <div class="stat-icon success">📑</div>
          <div class="stat-value"><?= $totalContracts ?></div>
          <div class="stat-label">Contracts</div>
        </div>
      </div>

      <!-- Two columns -->
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

        <!-- Recent Users -->
        <div class="card fade-up">
          <div class="card-header">
            <span class="card-title">Recent Users</span>
            <a href="/flexhire/admin/manage-users/index.php" class="btn btn-secondary btn-sm">View All</a>
          </div>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Role</th>
                  <th>Joined</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($recentUsers as $u): ?>
                <tr>
                  <td><strong><?= htmlspecialchars($u['name']) ?></strong><br>
                      <span style="font-size:12px;color:var(--text-muted)"><?= htmlspecialchars($u['email']) ?></span>
                  </td>
                  <td>
                    <span class="badge <?= $u['role'] === 'employer' ? 'badge-purple' : 'badge-teal' ?>">
                      <?= ucfirst($u['role']) ?>
                    </span>
                  </td>
                  <td><?= date('d M', strtotime($u['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$recentUsers): ?>
                <tr><td colspan="3" style="text-align:center;color:var(--text-muted);padding:30px;">No users yet.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Recent Jobs -->
        <div class="card fade-up delay-2">
          <div class="card-header">
            <span class="card-title">Recent Jobs</span>
            <a href="/flexhire/admin/manage-jobs/index.php" class="btn btn-secondary btn-sm">View All</a>
          </div>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Title</th>
                  <th>Employer</th>
                  <th>Salary</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($recentJobs as $j): ?>
                <tr>
                  <td><strong><?= htmlspecialchars($j['title']) ?></strong></td>
                  <td><?= htmlspecialchars($j['employer_name'] ?? '—') ?></td>
                  <td><?= $j['salary'] ? '$'.number_format($j['salary']) : '—' ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$recentJobs): ?>
                <tr><td colspan="3" style="text-align:center;color:var(--text-muted);padding:30px;">No jobs yet.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div><!-- /page-body -->
  </div><!-- /main-content -->
</div>
<script src="/flexhire/assets/js/main.js"></script>
</body>
</html>
