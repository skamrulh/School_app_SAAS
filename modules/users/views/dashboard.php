<?php require __DIR__ . '/header.php'; ?>
<main class="page-wrapper">

<?php
$user = Auth::user();
$userRole = $user['user_role'] ?? 'Student';
?>

<div class="app-shell">
  <aside class="app-sidebar">
    <div class="brand">
      <span class="brand-logo">OS</span>
      <span>One School</span>
    </div>
    <nav style="display:flex;flex-direction:column;gap:4px;">
      <a href="/dashboard" class="active" style="gap:10px;"><span style="font-size:16px;">🏠</span> Dashboard</a>
      <a href="/fees" style="gap:10px;"><span style="font-size:16px;">💰</span> Fees</a>
      <a href="/students" style="gap:10px;"><span style="font-size:16px;">👨‍🎓</span> Students</a>
      <a href="/schools" style="gap:10px;"><span style="font-size:16px;">🏫</span> Schools</a>
      <a href="/payments" style="gap:10px;"><span style="font-size:16px;">📊</span> Payment Tracking</a>
    </nav>
    <div class="spacer"></div>
    <a href="/users/logout" class="btn btn-sm btn-outline" style="width:auto;margin-top:10px;">Sign out</a>
  </aside>
  <main class="app-main">
    <header class="app-topbar">
      <h1>Dashboard</h1>
      <div class="user-chip">
        <span class="avatar"><?= strtoupper(substr($user['user_name'] ?? 'U', 0, 1)) ?></span>
        <span><?= htmlspecialchars($user['user_name'] ?? 'User') ?> (<?= htmlspecialchars($userRole) ?>)</span>
      </div>
    </header>
    <div class="app-content">
      <div class="stats-row">
        <div class="stat-tile">
          <div class="label">Total Fees</div>
          <div class="value">₨ 0</div>
          <div class="trend trend-up">▲ 0% this month</div>
        </div>
        <div class="stat-tile">
          <div class="label">Paid</div>
          <div class="value">₨ 0</div>
          <div class="trend trend-up">▲ 0%</div>
        </div>
        <div class="stat-tile">
          <div class="label">Pending</div>
          <div class="value">₨ 0</div>
          <div class="trend trend-down">▼ 0</div>
        </div>
        <div class="stat-tile">
          <div class="label">Students</div>
          <div class="value">0</div>
          <div class="trend trend-up">▲ 0</div>
        </div>
      </div>

      <div class="panel">
        <div class="panel-head">
          <h3>Recent Payments</h3>
          <a href="#" class="btn btn-sm btn-outline">View All</a>
        </div>
        <div class="panel-body">
          <div class="empty-state">
            <span class="icon">📊</span>
            <p>No payments yet. Start by creating fees for your students.</p>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>

</main>
<?php require __DIR__ . '/footer.php'; ?>