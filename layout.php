<?php
// Expects $pageTitle (string), $activePage (string), $pdo (PDO), and $content (string)
$unreadCount = getUnreadNotificationCount($pdo);

$navItems = [
    'dashboard'     => ['file' => 'index.php',         'icon' => 'bi-speedometer2',      'label' => 'Dashboard & Analytics'],
    'devices'       => ['file' => 'devices.php',       'icon' => 'bi-broadcast',               'label' => 'Sensor & Device Health'],
    'notifications' => ['file' => 'notifications.php', 'icon' => 'bi-bell',              'label' => 'Notifications & Alerts'],
    'bins'          => ['file' => 'bins.php',          'icon' => 'bi-trash3',            'label' => 'Bin Management'],
    'monitoring'    => ['file' => 'monitoring.php',    'icon' => 'bi-bar-chart-steps',   'label' => 'Waste Level Monitoring'],
    'records'       => ['file' => 'records.php',       'icon' => 'bi-truck',     'label' => 'Waste Collection Records'],
    'schedules'     => ['file' => 'schedules.php',     'icon' => 'bi-calendar-event',    'label' => 'Collection Schedules'],
    'reports'       => ['file' => 'reports.php',       'icon' => 'bi-file-earmark-bar-graph', 'label' => 'Reports'],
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
      
      <img src="waste-mgmt.png" alt="Smart Waste Management" class="img-fluid top-sidebar">
      <!-- Left Sidebar Navigation -->
      <aside class="col-12 col-md-3 col-xl-2 px-3 py-3 sidebar">
        <div class="sidebar-user">

          <i class="bi bi-person-check avatar"></i>
          <div class="user-info">
            <div class="label-name" id="currentName"></div>
            <span class="label-user">Admin</span>
          </div>
        </div>
        <div class="d-flex align-items-center mb-3 pb-2 border-bottom border-secondary">
          
        </div>
        <nav class="nav flex-column">
          <?php foreach ($navItems as $key => $item): ?>
            <a class="nav-link d-flex justify-content-between align-items-center mt-2 <?= $activePage === $key ? 'active' : '' ?>"
              href="<?= e($item['file']) ?>">
              <span class="d-flex align-items-center"><i class="bi <?= e($item['icon']) ?> me-3 fs-4"></i><?= e($item['label']) ?></span>
              <?php if ($key === 'notifications' && $unreadCount > 0): ?>
                <span class="badge rounded-pill bg-danger"><?= $unreadCount ?></span>
              <?php endif; ?>
            </a>
          <?php endforeach; ?>
        </nav>
      </aside>

      <!-- Main Workspace -->
      <div class="col-12 col-md-9 col-xl-10 px-0 main-col">
        <header class="bg-white border-bottom px-4 py-5 rounded-4 d-flex justify-content-between align-items-center top-navbar">
          
        <div class="sys-sch ms-3">
          <h4 class="mb-0 fw-bold sect-title"><?= e($pageTitle) ?></h4>
          <div class="mt-1 ">Smart Waste Management System</div>
        </div>

          <div class="d-flex align-items-center gap-3">
            <a href="notifications.php" class="btn btn-warning btn-sm position-relative me-3">
              <i class="bi bi-bell-fill px-1"></i> Alerts
              <?php if ($unreadCount > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                  <?= $unreadCount ?>
                </span>
              <?php endif; ?>         
            </a>
            <span class="text-dark medium me-3"><i class="bi bi-clock me-2"></i><?= date('M d, Y h:i A') ?></span>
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