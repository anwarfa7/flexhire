<?php
$activePage = $activePage ?? '';
?>
<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="logo-text">Flex<span>Hire</span></div>
    <div class="sidebar-badge">Admin</div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section-label">Overview</div>
    <a href="/flexhire/admin/dashboard.php" class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>">
      <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
      </svg>
      Dashboard
    </a>

    <div class="nav-section-label">Management</div>
    <a href="/flexhire/admin/manage-users/index.php" class="nav-link <?= $activePage === 'users' ? 'active' : '' ?>">
      <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2h5m6 0v-2a4 4 0 00-4-4H9a4 4 0 00-4 4v2"/>
      </svg>
      Manage Users
    </a>
    <a href="/flexhire/admin/manage-jobs/index.php" class="nav-link <?= $activePage === 'jobs' ? 'active' : '' ?>">
      <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
      </svg>
      Manage Jobs
    </a>
  </nav>

  <div class="sidebar-footer">
    <div class="user-chip">
      <div class="avatar"><?= strtoupper(substr($_SESSION['name'] ?? 'A', 0, 1)) ?></div>
      <div class="user-info">
        <div class="u-name"><?= htmlspecialchars($_SESSION['name'] ?? 'Admin') ?></div>
        <div class="u-role">Administrator</div>
      </div>
    </div>
    <a href="/flexhire/auth/logout.php" class="btn btn-secondary" style="width:100%;justify-content:center;margin-top:10px;">Sign Out</a>
  </div>
</aside>
