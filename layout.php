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
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <div class="container-fluid">
    <div class="row">

      <!-- Left Sidebar Navigation -->
      <aside class="col-12 col-md-3 col-xl-2 px-3 py-3 sidebar">
        <div class="d-flex align-items-center mb-3 pb-2 border-bottom border-secondary">
          <img src="waste-mgmt.png" alt="Smart Waste Management">
          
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
          <div>
            <div class="fw-bold lh-1">Smart Waste</div>
            <small class="text-secondary">Management System</small>
          </div>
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