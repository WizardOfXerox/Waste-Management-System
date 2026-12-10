<?php
// Expects $pageTitle (string), $activePage (string), $pdo (PDO), and $content (string)
$unreadCount = getUnreadNotificationCount($pdo);

$navItems = [
    'dashboard'     => ['file' => 'index.php',         'icon' => 'bi-speedometer2',      'label' => 'Dashboard & Analytics'],
    'bins'          => ['file' => 'bins.php',          'icon' => 'bi-trash3',            'label' => 'Bin Management'],
    'monitoring'    => ['file' => 'monitoring.php',    'icon' => 'bi-bar-chart-steps',   'label' => 'Waste Level Monitoring'],
    'records'       => ['file' => 'records.php',       'icon' => 'bi-journal-check',     'label' => 'Waste Collection Records'],
    'schedules'     => ['file' => 'schedules.php',     'icon' => 'bi-calendar-event',    'label' => 'Collection Schedules'],
    'devices'       => ['file' => 'devices.php',       'icon' => 'bi-cpu',               'label' => 'Sensor & Device Health'],
    'notifications' => ['file' => 'notifications.php', 'icon' => 'bi-bell',              'label' => 'Notifications & Alerts'],
    'reports'       => ['file' => 'reports.php',       'icon' => 'bi-file-earmark-bar-graph', 'label' => 'Daily/Weekly/Monthly Reports'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> — SWMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    body { background-color: #f4f6f9; }
    .sidebar {
      min-height: 100vh;
      background-color: #1b2631;
      color: #fff;
    }
    .sidebar .nav-link {
      color: rgba(255, 255, 255, 0.78);
      border-radius: 0.5rem;
      padding: 0.65rem 0.9rem;
      margin-bottom: 0.25rem;
      font-size: 0.93rem;
    }
    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
      background-color: #2c3e50;
      color: #fff;
      font-weight: 600;
    }
    .card-clean {
      border: none;
      border-radius: 0.75rem;
      box-shadow: 0 0.125rem 0.5rem rgba(0, 0, 0, 0.06);
    }
    .lcd-screen {
      font-family: Consolas, "Courier New", monospace;
      background-color: #16222a;
      color: #7dcea0;
      padding: 0.65rem 0.85rem;
      border-radius: 0.5rem;
      font-size: 0.88rem;
    }
    @media print {
      .sidebar, .top-navbar, .no-print { display: none !important; }
      .main-col { width: 100% !important; max-width: 100% !important; flex: 0 0 100% !important; }
    }
  </style>
</head>
<body>
  <div class="container-fluid">
    <div class="row">
      <!-- Left Sidebar Navigation -->
      <aside class="col-12 col-md-3 col-xl-2 px-3 py-3 sidebar">
        <div class="d-flex align-items-center mb-3 pb-2 border-bottom border-secondary">
          <i class="bi bi-recycle fs-4 text-success me-2"></i>
          <div>
            <div class="fw-bold lh-1">Smart Waste</div>
            <small class="text-secondary">Management System</small>
          </div>
        </div>
        <nav class="nav flex-column">
          <?php foreach ($navItems as $key => $item): ?>
            <a class="nav-link d-flex justify-content-between align-items-center <?= $activePage === $key ? 'active' : '' ?>"
               href="<?= e($item['file']) ?>">
              <span><i class="bi <?= e($item['icon']) ?> me-2"></i><?= e($item['label']) ?></span>
              <?php if ($key === 'notifications' && $unreadCount > 0): ?>
                <span class="badge rounded-pill bg-danger"><?= $unreadCount ?></span>
              <?php endif; ?>
            </a>
          <?php endforeach; ?>
        </nav>
      </aside>

      <!-- Main Workspace -->
      <div class="col-12 col-md-9 col-xl-10 px-0 main-col">
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center top-navbar">
          <h4 class="mb-0 fw-bold text-dark"><?= e($pageTitle) ?></h4>
          <div class="d-flex align-items-center gap-3">
            <a href="notifications.php" class="btn btn-outline-secondary btn-sm position-relative">
              <i class="bi bi-bell-fill"></i> Alerts
              <?php if ($unreadCount > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                  <?= $unreadCount ?>
                </span>
              <?php endif; ?>
            </a>
            <span class="text-muted small"><i class="bi bi-clock me-1"></i><?= date('M d, Y h:i A') ?></span>
          </div>
        </header>

        <main class="p-4">
          <?= $content ?>
        </main>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>