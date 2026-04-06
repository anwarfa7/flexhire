<?php $activePage = $activePage ?? ''; ?>
<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="logo-text">Flex<span>Hire</span></div>
    <div class="sidebar-badge" style="background:var(--accent3);color:#0A0A0F">Seeker</div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section-label">My Space</div>
    <a href="/flexhire/jobseeker/dashboard.php" class="nav-link <?= $activePage==='dashboard' ? 'active' : '' ?>">
      <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
      </svg>
      Dashboard
    </a>
    <a href="/flexhire/jobseeker/applications/index.php" class="nav-link <?= $activePage==='apps' ? 'active' : '' ?>">
      <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
      </svg>
      My Applications
    </a>
    <a href="/flexhire/jobseeker/profile/index.php" class="nav-link <?= $activePage==='profile' ? 'active' : '' ?>">
      <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
      </svg>
      My Profile
    </a>
  </nav>
  <div class="sidebar-footer">
    <div class="user-chip">
      <div class="avatar" style="background:linear-gradient(135deg,var(--accent3),var(--accent))"><?= strtoupper(substr($_SESSION['name']??'J',0,1)) ?></div>
      <div class="user-info">
        <div class="u-name"><?= htmlspecialchars($_SESSION['name']??'') ?></div>
        <div class="u-role">Job Seeker</div>
      </div>
    </div>
    <a href="/flexhire/auth/logout.php" class="btn btn-secondary" style="width:100%;justify-content:center;margin-top:10px;">Sign Out</a>
  </div>
</aside>
