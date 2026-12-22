<?php require __DIR__ . '/header.php'; ?>
<main class="page-wrapper">

<?php
// Route to sub-views based on $view param
$view = $view ?? 'hero';
$allowedViews = ['hero', 'dashboard', 'login', 'fees', 'students', 'schools'];
if (!in_array($view, $allowedViews)) {
    $view = 'hero';
}

// --- Landing hero ---
if ($view === 'hero'): ?>
  <section class="hero">
    <div class="container">
      <div class="hero-left" style="display:flex;flex-direction:column;gap:24px;">
        <div class="hero-eyebrow">
          <span>✓</span> Trusted by 120+ Schools Across Bangladesh
        </div>
        <h1>The smarter way to manage <span class="accent">school fees &amp; payments</span></h1>
        <p class="lead">Collect tuition, track payments in real time, and keep parents informed — all from one secure platform built for Bangladeshi schools.</p>
        <div class="hero-cta">
          <a href="/users/login" class="btn btn-primary btn-lg" style="padding:14px 30px;">Start Collecting Fees</a>
          <a href="#tracking" class="btn btn-ghost btn-lg" style="padding:14px 30px;">See Payment Tracking</a>
        </div>
        <div class="hero-stats">
          <div class="stat"><strong>120+</strong><span>Schools on board</span></div>
          <div class="stat"><strong>BDT 45M+</strong><span>Collected monthly</span></div>
          <div class="stat"><strong>99%</strong><span>Successful payments</span></div>
        </div>
      </div>
      <div class="hero-right">
        <div class="hero-card">
          <div class="card-top">
            <span class="tag">Payment Verified</span>
            <span style="font-size:12px;color:var(--slate-500);font-family:var(--font-mono);">14 Dec 2026 • 10:42 AM</span>
          </div>
          <table>
            <thead><tr><th>Item</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody>
              <tr><td>Tuition Fee — Grade 8</td><td>3,500 BDT</td><td><span class="status-pill status-paid">Paid</span></td></tr>
              <tr><td>Transport Fee</td><td>800 BDT</td><td><span class="status-pill status-paid">Paid</span></td></tr>
              <tr><td>Exam Fee</td><td>1,200 BDT</td><td><span class="status-pill status-paid">Paid</span></td></tr>
              <tr style="font-weight:700;"><td>Total Paid</td><td>5,500 BDT</td><td><span class="status-pill status-paid">Paid</span></td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-alt" id="features">
    <div class="container">
      <div class="section-head">
        <span class="kicker">Built for schools</span>
        <h2>Everything you need to run fee collection</h2>
        <p>From creating fee structures to verifying payments and sending receipts — done in minutes.</p>
      </div>
      <div class="features-grid">
        <div class="feature-card">
          <div class="feature-icon">💳</div>
          <h3>Multiple Payment Gateways</h3>
          <p>SSLCommerz, bKash, Nagad, and Rocket integration — parents pay from their phone in BDT.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">📊</div>
          <h3>Real-time Payment Tracking</h3>
          <p>Every transaction is tracked from initiation to receipt — school admins and parents see live status.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">🧾</div>
          <h3>Instant Receipts</h3>
          <p>Auto-generated payment receipts are emailed and downloadable the moment a payment succeeds.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">🏫</div>
          <h3>Multi-School Ready</h3>
          <p>Run one platform for many schools with role-based access for admins, staff, students, and parents.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">📱</div>
          <h3>Mobile-First Design</h3>
          <p>Works flawlessly on phones, tablets, and desktops — built for parents on the go.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">🔒</div>
          <h3>Secure &amp; Compliant</h3>
          <p>Bank-grade encryption, role-based access, and audit trails for every fee transaction.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="how-it-works">
    <div class="container">
      <div class="section-head">
        <span class="kicker">Simple, transparent flow</span>
        <h2>How fee collection works</h2>
        <p>Three steps from fee creation to verified payment.</p>
      </div>
      <div class="steps-grid">
        <div class="step-card">
          <h3>1. Create Fees</h3>
          <p>School staff create fee items — tuition, transport, exams — and assign them to students.</p>
        </div>
        <div class="step-card">
          <h3>2. Parent Pays</h3>
          <p>Parents pay via SSLCommerz, bKash, Nagad, or Rocket directly from the portal.</p>
        </div>
        <div class="step-card">
          <h3>3. Track &amp; Receipt</h3>
          <p>Payment status updates in real time. Instant receipts are generated and shared.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-alt" id="gateways">
    <div class="container">
      <div class="section-head">
        <span class="kicker">Bangladeshi payment gateways</span>
        <h2>Accept payments the way your parents prefer</h2>
        <p>All major Bangladeshi gateways supported with sandbox testing for development.</p>
      </div>
      <div class="gateways-strip">
        <div class="gateway-chip">SSLCommerz <span style="font-size:10px;opacity:0.7;">BDT • Cards • bKash • Nagad • Rocket</span></div>
        <div class="gateway-chip">bKash <span style="font-size:10px;opacity:0.7;">Mobile Money</span></div>
        <div class="gateway-chip">Nagad <span style="font-size:10px;opacity:0.7;">Mobile Money</span></div>
        <div class="gateway-chip">Rocket <span style="font-size:10px;opacity:0.7;">Mobile Money</span></div>
        <div class="gateway-chip">Manual <span style="font-size:10px;opacity:0.7;">Cash / Bank Deposit</span></div>
      </div>
    </div>
  </section>

  <section class="tracking-band" id="tracking">
    <div class="container">
      <div class="tracking-left">
        <h2>Track every payment in real time</h2>
        <p>Never wonder whether a fee was paid. See live status, transaction IDs, and timestamps for every payment.</p>
        <ul class="tick-list">
          <li><span>Instant payment status updates</span></li>
          <li><span>Transaction IDs for every payment</span></li>
          <li><span>Auto-generated receipts on success</span></li>
          <li><span>Email &amp; SMS notifications to parents</span></li>
          <li><span>Export payment reports (CSV)</span></li>
        </ul>
      </div>
      <div class="tracking-right">
        <div class="timeline-card">
          <h4 style="font-size:15px;color:var(--slate-500);font-weight:600;margin-bottom:4px;">Transaction #OSG-6f2a9c</h4>
          <div class="tran-id">OSG-6f2a9c1e44b2</div>
          <ul class="timeline">
            <li class="done"><div class="t-title">Payment Initiated</div><div class="t-time">10:12 AM • 14 Dec</div></li>
            <li class="done"><div class="t-title">Gateway Redirect</div><div class="t-time">10:13 AM • 14 Dec</div></li>
            <li class="done"><div class="t-title">Parent Completed Payment</div><div class="t-time">10:14 AM • 14 Dec</div></li>
            <li class="active"><div class="t-title">Verified by Gateway</div><div class="t-time">10:15 AM • 14 Dec</div></li>
            <li><div class="t-title">Receipt Issued</div><div class="t-time">Pending</div></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="cta-band">
    <div class="container">
      <h2>Ready to digitize your school's fee collection?</h2>
      <p>Join 120+ schools collecting BDT 45M+ monthly with zero setup fees.</p>
      <a href="/users/login" class="btn btn-primary btn-lg" style="padding:14px 32px;">Create Free Account</a>
    </div>
  </section>

<?php elseif ($view === 'dashboard'): ?>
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
          <span><?= htmlspecialchars($user['user_name'] ?? 'User') ?> (<?= htmlspecialchars($user['user_role'] ?? 'Student') ?>)</span>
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
<?php endif; ?>

</main>
<?php require __DIR__ . '/footer.php'; ?>