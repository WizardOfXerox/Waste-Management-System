<?php
declare(strict_types=1);

$dbHost = '127.0.0.1';
$dbName = 'smart_waste';
$dbUser = 'root';
$dbPass = '';

$binsData = [];
$dbError = null;

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    $sql = "
        SELECT
            wb.bin_id,
            wb.bin_code,
            wb.location,
            wb.is_active,
            sr.reading_id,
            sr.recorded_at,
            sr.distance_cm,
            sr.fill_percent,
            sr.weight_kg,
            sr.ir_detected,
            sr.bin_status,
            sr.led_on,
            sr.buzzer_on,
            sr.lcd_message
        FROM waste_bins wb
        LEFT JOIN sensor_readings sr
            ON sr.reading_id = (
                SELECT s2.reading_id
                FROM sensor_readings s2
                WHERE s2.bin_id = wb.bin_id
                ORDER BY s2.reading_id DESC
                LIMIT 1
            )
        WHERE wb.bin_code IN ('BIN_01', 'BIN_02')
        ORDER BY wb.bin_code ASC
    ";

    $binsData = $pdo->query($sql)->fetchAll();

    if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'ok' => true,
            'server_time' => date('Y-m-d H:i:s'),
            'bins' => $binsData,
        ]);
        exit;
    }
} catch (Throwable $e) {
    $dbError = 'Database connection error: ' . $e->getMessage();
    if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => $dbError]);
        exit;
    }
}

function statusBadgeClass(?string $status): string
{
    return match ($status) {
        'full' => 'bg-danger',
        'near_full' => 'bg-warning text-dark',
        'error' => 'bg-dark',
        'normal' => 'bg-success',
        default => 'bg-secondary',
    };
}

function statusLabel(?string $status): string
{
    return match ($status) {
        'full' => 'FULL',
        'near_full' => 'NEARLY FULL',
        'error' => 'SENSOR ERROR',
        'normal' => 'AVAILABLE',
        default => 'NO DATA',
    };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Smart Waste Management Dashboard (BIN_01 &amp; BIN_02)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f6f9;
    }
    .bin-card {
      border-radius: 0.75rem;
      box-shadow: 0 0.125rem 0.5rem rgba(0, 0, 0, 0.06);
    }
    .lcd-box {
      font-family: Consolas, "Courier New", monospace;
      background-color: #1b2631;
      color: #7dcea0;
      border-radius: 0.5rem;
      padding: 0.75rem;
      font-size: 0.9rem;
      word-break: break-word;
    }
    .metric-value {
      font-size: 1.5rem;
      font-weight: 700;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
      <span class="navbar-brand mb-0 h1">Smart Waste Management System</span>
      <div class="d-flex align-items-center gap-2 text-light small">
        <span class="badge bg-info text-dark" id="refresh-indicator">Auto-Refresh: 5s</span>
        <span id="last-updated">Updated: <?= htmlspecialchars(date('H:i:s')) ?></span>
      </div>
    </div>
  </nav>

  <main class="container pb-5">
    <?php if ($dbError !== null): ?>
      <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($dbError) ?>
      </div>
    <?php endif; ?>

    <!-- Dynamic Alerts & Notifications Container -->
    <div id="alerts-container" class="mb-3">
      <?php foreach ($binsData as $bin): ?>
        <?php $st = $bin['bin_status'] ?? null; ?>
        <?php if ($st === 'full'): ?>
          <div class="alert alert-danger d-flex justify-content-between align-items-center alert-dismissible fade show" role="alert">
            <div>
              <strong>ALERT — <?= htmlspecialchars($bin['bin_code']) ?> is FULL!</strong>
              <?= htmlspecialchars($bin['location'] ?? 'Waste Bin') ?> has reached capacity (<?= htmlspecialchars((string)($bin['fill_percent'] ?? '0')) ?>% fill, <?= htmlspecialchars((string)($bin['weight_kg'] ?? '0')) ?> kg). Immediate collection recommended.
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        <?php elseif ($st === 'near_full'): ?>
          <div class="alert alert-warning d-flex justify-content-between align-items-center alert-dismissible fade show" role="alert">
            <div>
              <strong>Warning — <?= htmlspecialchars($bin['bin_code']) ?> is NEARLY FULL.</strong>
              <?= htmlspecialchars($bin['location'] ?? 'Waste Bin') ?> is at <?= htmlspecialchars((string)($bin['fill_percent'] ?? '0')) ?>% fill. Schedule pickup soon.
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        <?php elseif ($st === 'error'): ?>
          <div class="alert alert-dark text-white d-flex justify-content-between align-items-center alert-dismissible fade show" role="alert">
            <div>
              <strong>Sensor Error — <?= htmlspecialchars($bin['bin_code']) ?>.</strong>
              Check ultrasonic, HX711 load cell, or IR sensor connections.
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>

    <!-- Two Bins Grid (BIN_01 and BIN_02) -->
    <div class="row g-4" id="bins-grid">
      <?php foreach ($binsData as $bin): ?>
        <?php
          $code = htmlspecialchars($bin['bin_code']);
          $loc = htmlspecialchars($bin['location'] ?? 'Assigned Station');
          $status = $bin['bin_status'] ?? null;
          $fill = $bin['fill_percent'] !== null ? (float)$bin['fill_percent'] : 0.0;
          $weight = $bin['weight_kg'] !== null ? number_format((float)$bin['weight_kg'], 2) . ' kg' : 'N/A';
          $dist = $bin['distance_cm'] !== null ? number_format((float)$bin['distance_cm'], 1) . ' cm' : 'N/A';
          $irText = $bin['ir_detected'] === null ? 'N/A' : ((int)$bin['ir_detected'] === 1 ? 'DETECTED' : 'CLEAR');
          $irBadge = (int)($bin['ir_detected'] ?? 0) === 1 ? 'bg-primary' : 'bg-light text-dark border';
          $ledText = $bin['led_on'] === null ? 'N/A' : ((int)$bin['led_on'] === 1 ? 'ON' : 'OFF');
          $buzText = $bin['buzzer_on'] === null ? 'N/A' : ((int)$bin['buzzer_on'] === 1 ? 'ACTIVE' : 'SILENT');
          $lcdMsg = htmlspecialchars($bin['lcd_message'] ?? 'No LCD message received yet.');
          $recordedAt = htmlspecialchars($bin['recorded_at'] ?? 'Never');
          $barClass = $fill >= 90 ? 'bg-danger' : ($fill >= 70 ? 'bg-warning' : 'bg-success');
        ?>
        <div class="col-12 col-lg-6" data-bin-code="<?= $code ?>">
          <div class="card bin-card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
              <div>
                <h5 class="mb-0 fw-bold"><?= $code ?></h5>
                <small class="text-muted"><?= $loc ?></small>
              </div>
              <span class="badge <?= statusBadgeClass($status) ?> fs-6 px-3 py-2">
                <?= htmlspecialchars(statusLabel($status)) ?>
              </span>
            </div>

            <div class="card-body">
              <div class="mb-3">
                <div class="d-flex justify-content-between mb-1">
                  <span class="fw-semibold">Fill Percentage</span>
                  <span class="fw-bold"><?= number_format($fill, 1) ?>%</span>
                </div>
                <div class="progress" style="height: 22px;">
                  <div class="progress-bar <?= $barClass ?>" role="progressbar"
                       style="width: <?= min(100, max(0, $fill)) ?>%;"
                       aria-valuenow="<?= $fill ?>" aria-valuemin="0" aria-valuemax="100">
                    <?= number_format($fill, 0) ?>%
                  </div>
                </div>
              </div>

              <div class="row text-center g-3 mb-3">
                <div class="col-6">
                  <div class="p-3 bg-light rounded">
                    <div class="text-muted small">Weight</div>
                    <div class="metric-value"><?= htmlspecialchars($weight) ?></div>
                    <small class="text-muted">Dist: <?= htmlspecialchars($dist) ?></small>
                  </div>
                </div>
                <div class="col-6">
                  <div class="p-3 bg-light rounded">
                    <div class="text-muted small">IR Sensor State</div>
                    <div class="mt-1">
                      <span class="badge <?= $irBadge ?> fs-6 px-3 py-2"><?= htmlspecialchars($irText) ?></span>
                    </div>
                    <small class="text-muted d-block mt-1">
                      LED: <?= htmlspecialchars($ledText) ?> | Buzzer: <?= htmlspecialchars($buzText) ?>
                    </small>
                  </div>
                </div>
              </div>

              <div class="mb-2">
                <div class="small fw-semibold text-muted mb-1">Latest LCD Message</div>
                <div class="lcd-box"><?= $lcdMsg ?></div>
              </div>
            </div>

            <div class="card-footer bg-white text-muted small d-flex justify-content-between">
              <span>Last Reading: <?= $recordedAt ?></span>
              <span>Reading #<?= htmlspecialchars((string)($bin['reading_id'] ?? '-')) ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Notification Toast Area -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toast-container"></div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const notifiedKeys = new Set();

    function escapeHtml(str) {
      return String(str ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
    }

    function statusBadgeClassJs(status) {
      if (status === 'full') return 'bg-danger';
      if (status === 'near_full') return 'bg-warning text-dark';
      if (status === 'error') return 'bg-dark';
      if (status === 'normal') return 'bg-success';
      return 'bg-secondary';
    }

    function statusLabelJs(status) {
      if (status === 'full') return 'FULL';
      if (status === 'near_full') return 'NEARLY FULL';
      if (status === 'error') return 'SENSOR ERROR';
      if (status === 'normal') return 'AVAILABLE';
      return 'NO DATA';
    }

    function triggerToast(title, body, variantClass) {
      const container = document.getElementById('toast-container');
      const toastEl = document.createElement('div');
      toastEl.className = 'toast align-items-center text-bg-' + variantClass + ' border-0 show';
      toastEl.setAttribute('role', 'alert');
      toastEl.setAttribute('aria-live', 'assertive');
      toastEl.setAttribute('aria-atomic', 'true');
      toastEl.innerHTML = `
        <div class="d-flex">
          <div class="toast-body">
            <strong>${escapeHtml(title)}:</strong> ${escapeHtml(body)}
          </div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
      `;
      container.appendChild(toastEl);
      setTimeout(() => {
        toastEl.remove();
      }, 6000);
    }

    function renderDashboard(payload) {
      const bins = payload.bins || [];
      const alertsContainer = document.getElementById('alerts-container');
      const binsGrid = document.getElementById('bins-grid');

      let alertsHtml = '';
      let cardsHtml = '';

      bins.forEach((bin) => {
        const code = bin.bin_code || 'BIN';
        const loc = bin.location || 'Assigned Station';
        const status = bin.bin_status || null;
        const fillNum = bin.fill_percent !== null && bin.fill_percent !== undefined ? parseFloat(bin.fill_percent) : 0;
        const fillClamped = Math.min(100, Math.max(0, fillNum));
        const weightStr = (bin.weight_kg !== null && bin.weight_kg !== undefined)
          ? parseFloat(bin.weight_kg).toFixed(2) + ' kg'
          : 'N/A';
        const distStr = (bin.distance_cm !== null && bin.distance_cm !== undefined)
          ? parseFloat(bin.distance_cm).toFixed(1) + ' cm'
          : 'N/A';
        const irActive = bin.ir_detected !== null && bin.ir_detected !== undefined && Number(bin.ir_detected) === 1;
        const irStr = (bin.ir_detected === null || bin.ir_detected === undefined)
          ? 'N/A'
          : (irActive ? 'DETECTED' : 'CLEAR');
        const irBadge = irActive ? 'bg-primary' : 'bg-light text-dark border';
        const ledStr = (bin.led_on === null || bin.led_on === undefined)
          ? 'N/A'
          : (Number(bin.led_on) === 1 ? 'ON' : 'OFF');
        const buzStr = (bin.buzzer_on === null || bin.buzzer_on === undefined)
          ? 'N/A'
          : (Number(bin.buzzer_on) === 1 ? 'ACTIVE' : 'SILENT');
        const lcdMsg = bin.lcd_message || 'No LCD message received yet.';
        const recordedAt = bin.recorded_at || 'Never';
        const readingId = bin.reading_id || '-';
        const barClass = fillClamped >= 90 ? 'bg-danger' : (fillClamped >= 70 ? 'bg-warning' : 'bg-success');

        if (status === 'full') {
          alertsHtml += `
            <div class="alert alert-danger d-flex justify-content-between align-items-center fade show" role="alert">
              <div>
                <strong>ALERT — ${escapeHtml(code)} is FULL!</strong>
                ${escapeHtml(loc)} is at ${fillClamped.toFixed(1)}% fill (${escapeHtml(weightStr)}). Collection required.
              </div>
            </div>
          `;
          const notifKey = `${code}:full:${readingId}`;
          if (!notifiedKeys.has(notifKey)) {
            notifiedKeys.add(notifKey);
            triggerToast(`${code} FULL`, `${loc} reached ${fillClamped.toFixed(0)}% capacity`, 'danger');
          }
        } else if (status === 'near_full') {
          alertsHtml += `
            <div class="alert alert-warning d-flex justify-content-between align-items-center fade show" role="alert">
              <div>
                <strong>Warning — ${escapeHtml(code)} is NEARLY FULL.</strong>
                ${escapeHtml(loc)} is at ${fillClamped.toFixed(1)}% fill (${escapeHtml(weightStr)}).
              </div>
            </div>
          `;
          const notifKey = `${code}:near_full:${readingId}`;
          if (!notifiedKeys.has(notifKey)) {
            notifiedKeys.add(notifKey);
            triggerToast(`${code} Nearly Full`, `${loc} at ${fillClamped.toFixed(0)}% capacity`, 'warning');
          }
        } else if (status === 'error') {
          alertsHtml += `
            <div class="alert alert-dark text-white d-flex justify-content-between align-items-center fade show" role="alert">
              <div>
                <strong>Sensor Error — ${escapeHtml(code)}.</strong>
                Check ultrasonic, HX711, or IR wiring on ${escapeHtml(loc)}.
              </div>
            </div>
          `;
        }

        cardsHtml += `
          <div class="col-12 col-lg-6" data-bin-code="${escapeHtml(code)}">
            <div class="card bin-card h-100">
              <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <div>
                  <h5 class="mb-0 fw-bold">${escapeHtml(code)}</h5>
                  <small class="text-muted">${escapeHtml(loc)}</small>
                </div>
                <span class="badge ${statusBadgeClassJs(status)} fs-6 px-3 py-2">
                  ${escapeHtml(statusLabelJs(status))}
                </span>
              </div>

              <div class="card-body">
                <div class="mb-3">
                  <div class="d-flex justify-content-between mb-1">
                    <span class="fw-semibold">Fill Percentage</span>
                    <span class="fw-bold">${fillClamped.toFixed(1)}%</span>
                  </div>
                  <div class="progress" style="height: 22px;">
                    <div class="progress-bar ${barClass}" role="progressbar"
                         style="width: ${fillClamped}%;"
                         aria-valuenow="${fillClamped}" aria-valuemin="0" aria-valuemax="100">
                      ${fillClamped.toFixed(0)}%
                    </div>
                  </div>
                </div>

                <div class="row text-center g-3 mb-3">
                  <div class="col-6">
                    <div class="p-3 bg-light rounded">
                      <div class="text-muted small">Weight</div>
                      <div class="metric-value">${escapeHtml(weightStr)}</div>
                      <small class="text-muted">Dist: ${escapeHtml(distStr)}</small>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="p-3 bg-light rounded">
                      <div class="text-muted small">IR Sensor State</div>
                      <div class="mt-1">
                        <span class="badge ${irBadge} fs-6 px-3 py-2">${escapeHtml(irStr)}</span>
                      </div>
                      <small class="text-muted d-block mt-1">
                        LED: ${escapeHtml(ledStr)} | Buzzer: ${escapeHtml(buzStr)}
                      </small>
                    </div>
                  </div>
                </div>

                <div class="mb-2">
                  <div class="small fw-semibold text-muted mb-1">Latest LCD Message</div>
                  <div class="lcd-box">${escapeHtml(lcdMsg)}</div>
                </div>
              </div>

              <div class="card-footer bg-white text-muted small d-flex justify-content-between">
                <span>Last Reading: ${escapeHtml(recordedAt)}</span>
                <span>Reading #${escapeHtml(String(readingId))}</span>
              </div>
            </div>
          </div>
        `;
      });

      alertsContainer.innerHTML = alertsHtml;
      binsGrid.innerHTML = cardsHtml;
      document.getElementById('last-updated').textContent = 'Updated: ' + (payload.server_time || '');
    }

    async function pollDashboard() {
      try {
        const res = await fetch('dashboard.php?ajax=1', { cache: 'no-store' });
        if (!res.ok) return;
        const data = await res.json();
        if (data && data.ok) {
          renderDashboard(data);
        }
      } catch (err) {
        console.error('Dashboard refresh error:', err);
      }
    }

    setInterval(pollDashboard, 5000);
  </script>
</body>
</html>