<?php
// Expects $pageTitle (string), $activePage (string), $pdo (PDO), and $content (string)
$unreadCount = getUnreadNotificationCount($pdo);

$navItems = [
    'dashboard'     => ['file' => 'landing.php',         'icon' => 'bi-columns-gap',      'label' => 'Dashboard & Analytics'],
    'devices'       => ['file' => 'devices.php',       'icon' => 'bi-broadcast-pin',               'label' => 'Sensor & Device Health'],
    'notifications' => ['file' => 'notifications.php', 'icon' => 'bi-bell',              'label' => 'Notifications & Alerts'],
    // 'users'         => ['file' => 'users.php',         'icon' => 'bi-people',              'label' => 'User Management'],
    'bins'          => ['file' => 'bins.php',          'icon' => 'bi-trash3',            'label' => 'Bin Management'],
    'monitoring'    => ['file' => 'monitoring.php',    'icon' => 'bi-bar-chart-steps',   'label' => 'Waste Level Monitoring'],
    'records'       => ['file' => 'records.php',       'icon' => 'bi-truck',     'label' => 'Collection Records'],
    'schedules'     => ['file' => 'schedules.php',     'icon' => 'bi-calendar-event',    'label' => 'Collection Schedules'],
    'reports'       => ['file' => 'reports.php',       'icon' => 'bi-file-earmark-bar-graph', 'label' => 'Waste Management Reports'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> — SWMS</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
  <script src="https://kit.fontawesome.com/f4985fb1b7.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <div class="container-fluid">
    <div class="row">
      
      <!-- Left Sidebar Navigation -->
      <aside class="col-12 col-md-3 col-xl-2 px-3 py-3 sidebar">
<<<<<<< HEAD
<<<<<<< HEAD
        <h1 class="fw-bolder mx-3 py-3"><i class="fa-solid fa-recycle me-3"></i>SWMS</h1>
=======
        <h1 class="fw-bolder mx-5 py-3"><i class="fa-solid fa-recycle me-3"></i>SWMS</h1>
>>>>>>> 0bc94594c68a00aa2c96da7f52ff038237a2e731
=======
        <h1 class="fw-bolder mx-5 py-3"><i class="fa-solid fa-recycle me-3"></i>SWMS</h1>
>>>>>>> 0bc94594c68a00aa2c96da7f52ff038237a2e731
        <div class="sidebar-user">
          <i class="bi bi-person-check avatar"></i>

          <div class="user-info">
            <div class="label-name" id="currentName"></div>
            <span class="label-user fs-5 fw-bold">Julius <i class="bi bi-chevron-down fs-5 ms-2"></i> </span>
            <span class="label-user">Admin</span>
          </div>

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

        <div class="sidebar-footer mt-5">
            <button class="btn btn-danger px-5 py-2 mx-4" data-bs-toggle="modal" data-bs-target="#exitModal"><i class="bi bi-box-arrow-left fs-5 me-3 ms-2"></i>Exit System
            </button>
        </div>
        </nav>
      </aside>

      <!-- Main Workspace -->
      <div class="col-12 col-md-9 col-xl-10 px-0 main-col">
        <header class="px-4 py-5 rounded-4 d-flex justify-content-between align-items-center top-navbar">
          
        <div class="sys-sch ms-3">
          <img src="waste-mgmt.png" alt="Smart Waste Management" class="img-fluid top-sidebar">
          <h4 class="mb-0 fw-bold sect-title"><?= e($pageTitle) ?></h4>
          <div class="mt-1 swms">Smart Waste Management System</div>
        </div>

          <div class="d-flex align-items-center gap-3">
            <a href="notifications.php" class="btn btn-sm btn-warning top-notif">
              <i class="bi bi-exclamation-triangle-fill px-1 "></i> Alerts
              <?php if ($unreadCount > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                  <?= $unreadCount ?>
                </span>
              <?php endif; ?>         
            </a>
            <span class="date-time"><i class="bi bi-clock"></i>
            <div class="date">Monday, December 2, 2026</div>
                <div class="time">12:30 PM</div>
          </span>
            <!-- <div class="date-time">
                <div class="date">Monday, December 2, 2026</div>
                <div class="time">12:30 PM</div>
            </div> -->

          </div>
        </header>

        <main class="p-4 main-content">
          <?= $content ?>
        </main>
      </div>

    </div>

    <!-- ============== EXIT SYSTEM ============== -->
        <div class="modal fade" id="exitModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header" style="background-color: rgba(160, 20, 20, 0.95);">
                        <i class="bi bi-exclamation-diamond-fill  bi-exclamation-diamond-lg me-2 text-white"></i>
                        <h3 style="color: white; margin: auto 4px;">Exit System</h3>
                        <button class="btn-close me-2" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">Do you really want to exit the system?</div>
                    <form>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">No</button>
                            <button type="submit" class="btn btn-sm btn-primary" formaction="index.php">Yes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>

        const timeElement = document.querySelector(".time");
        const dateElement = document.querySelector(".date");

        /**
         *
         * @param {Date} date
         */

        function formatTime(date) {
            const hours12 = date.getHours() % 12 || 12;
            const minutes = date.getMinutes();
            const amPm = date.getHours() >= 12 ? "PM" : "AM";

            return `${hours12.toString().padStart(2, "0")}:${minutes.toString().padStart(2, "0")} ${amPm}`;
        }

        /**
         *
         * @param {Date} date
         */

        function formatDate(date) {
            const DAYS = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday",];
            const MONTHS = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December",];

            return `${DAYS[date.getDay()]}, ${date.getDate()} ${MONTHS[date.getMonth()]} ${date.getFullYear()}`;
        }
        setInterval(() => {
            const now = new Date();

            dateElement.textContent = formatDate(now);
            timeElement.textContent = ` ${formatTime(now)}`;

        }, 200);

  </script>

</body>
</html>