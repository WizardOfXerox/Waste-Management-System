<?php
require_once 'config.php';

// Latest reading per active bin
$bins = $pdo->query("
SELECT wb.*, sr.fill_percent, sr.weight_kg, sr.distance_cm, sr.ir_detected,
        sr.bin_status, sr.lcd_message, sr.recorded_at
FROM waste_bins wb
LEFT JOIN sensor_readings sr ON sr.reading_id = (
    SELECT s2.reading_id FROM sensor_readings s2 WHERE s2.bin_id = wb.bin_id ORDER BY s2.reading_id DESC LIMIT 1
)
ORDER BY wb.bin_code ASC
")->fetchAll();

// Summary KPIs
$totalBins      = count($bins);
$fullAlerts     = count(array_filter($bins, fn($b) => in_array($b['bin_status'] ?? '', ['full', 'near_full'], true)));
$todayCollected = (float)$pdo->query("SELECT COALESCE(SUM(weight_collected_kg), 0) FROM collection_logs WHERE DATE(collected_at) = CURDATE()")->fetchColumn();
$pendingScheds  = (int)$pdo->query("SELECT COUNT(*) FROM collection_schedules WHERE status = 'scheduled'")->fetchColumn();

// 7-day analytics for Chart.js
$chartRows = $pdo->query("
SELECT DATE(detected_at) AS day_label,
        COALESCE(SUM(CASE WHEN event_type = 'deposit' THEN weight_added_kg ELSE 0 END), 0) AS deposited_kg
FROM waste_records
WHERE detected_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
GROUP BY DATE(detected_at)
ORDER BY day_label ASC
")->fetchAll();

$labels = array_column($chartRows, 'day_label');
$values = array_map('floatval', array_column($chartRows, 'deposited_kg'));

ob_start();
?>

<!-- KPI Row -->
<div class="row card-stat mb-4">
    <div class="col-sm-2">
        <div class="btn stat-card" style="background-color: #268d3c;">
            <i class="bi bi-trash-fill stat-icon"></i>
            <div>
                <div class="fs-3 fw-bold text-light"><?= $totalBins ?></div>
                <small class="text-light stat-label">Total Bins</small>
            </div>
        </div>
    </div>
    <div class="col-sm-2">
        <div class="btn stat-card" style="background-color: #3cac20;">
            <i class="bi bi-check-circle-fill stat-icon"></i>
            <div>
                
                <div class="fs-3 fw-bold text-light"><?= $fullAlerts ?></div>
                <small class="text-light stat-label">Available</small>
            </div>
        </div>
    </div>
    <div class="col-sm-2">
        <div class="btn stat-card bg-warning">
            <i class="bi bi-exclamation-triangle-fill stat-icon"></i>
            <div>
                
                <div class="fs-3 fw-bold text-light"><?= $fullAlerts ?></div>
                <small class="text-light stat-label">Near-full</small>
            </div>
        </div>
    </div>
    <div class="col-sm-2">
        <div class="btn stat-card bg-danger">
            <i class="bi bi-exclamation-triangle-fill stat-icon"></i>
            <div>
                
                <div class="fs-3 fw-bold text-light"><?= $fullAlerts ?></div>
                <small class="text-light stat-label"> Full bins</small>
            </div>
        </div>
    </div>
    <div class="col-sm-2">
        <div class="btn stat-card bg-primary" style="background-color: #045224;">
            <i class="bi bi-leaf-fill stat-icon"></i>
            <div>
            <div class="fs-3 fw-bold text-light "><?= number_format($todayCollected, 2) ?> kg</div>
                <small class="text-light stat-label">Total Waste </small>
            </div>
        </div>
    </div>
    <!-- <div class="col-sm-2">
        <div class="btn stat-card bg-info">
            <i class="bi bi-truck stat-icon"></i>
            <div>
                
                <div class="fs-3 fw-bold text-light "><?= number_format($todayCollected, 2) ?> kg</div>
                <small class="text-light stat-label">Collected Today</small>
            </div>
        </div>
    </div> -->
    <div class="col-sm-2">
        <div class="btn stat-card bg-info">
            <i class="bi bi-calendar-event-fill stat-icon"></i>
            <div>
                <div class="fs-3 fw-bold text-light"><?= $pendingScheds ?></div>
                <small class="text-light stat-label">Collections</small>
            </div>
        </div>
    </div>
</div>



<!-- Live Bin Status Cards -->
<div class="row g-4 mb-5">
    <?php foreach ($bins as $bin): ?>
    <?php
        $fill = (float)($bin['fill_percent'] ?? 0);
        $barColor = $fill >= 90 ? 'bg-danger' : ($fill >= 70 ? 'bg-warning' : 'bg-success');
    ?>
    <div class="col-12 col-lg-6">
        <div class="card card-clean h-100">
            
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <div>
                <h5 class="mb-0 fw-bold"><i class="bi bi-trash-fill me-2 fs-4"></i><?= e($bin['bin_code']) ?></h5>
                <small class="text-muted"><?= e($bin['location'] ?: 'Unassigned Location') ?></small>
            </div>
            <?= statusBadge($bin['bin_status'] ?? null) ?>
        </div>
        <div class="card-body ">
            <div class="d-flex justify-content-between small fw-semibold mb-1">
                <span class="fs-6"><i class="bi bi-bar-chart-steps me-2"></i>Fill Level</span>
                <span class="fs-6"><?= number_format($fill, 1) ?>%</span>
            </div>
            <div class="progress mb-3 mt-2" style="height: 40px;">
                <div class="progress-bar <?= $barColor ?>" style="width: <?= min(100, max(0, $fill)) ?>%;">
                    <?= number_format($fill, 0) ?>%
                </div>
            </div>
            <div class="row text-center g-2 mb-3">
                <div class="col-4 bg-light rounded p-2 mt-3">
                    <i class="fa-solid fa-weight-hanging"></i>
                    <div class="small text-muted mt-2">Weight</div>
                    <div class="fw-bold"><?= $bin['weight_kg'] !== null ? number_format((float)$bin['weight_kg'], 2) . ' kg' : 'N/A' ?></div>
                </div>
                <div class="col-4 bg-light rounded p-2">
                    <i class="bi bi-arrows fs-4 text-black"></i>
                    <div class="small text-muted">Distance</div>
                    <div class="fw-bold"><?= $bin['distance_cm'] !== null ? number_format((float)$bin['distance_cm'], 1) . ' cm' : 'N/A' ?></div>
                </div>
                <div class="col-4 bg-light rounded p-2">
                    <i class="bi bi-broadcast-pin fs-4 text-primary"></i>
                    <div class="small text-muted">IR Sensor</div>
                    <div class="fw-bold"><?= (int)($bin['ir_detected'] ?? 0) === 1 ? 'DETECTED' : 'CLEAR' ?></div>
                </div>
            </div>
            <div class="lcd-screen mb-2"><?= e($bin['lcd_message'] ?: 'Waiting for ESP32 telemetry...') ?></div>
        </div>
        <div class="card-footer bg-warning small text-muted p-2">
            <span class="fw-bold mx-3"><i class="bi bi-exclamation-circle-fill fs-5 me-2"></i>Last update:  </span><?= e($bin['recorded_at'] ?: 'Never') ?>
        </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Waste Deposit Analytics Chart -->
<!-- <div class="card card-clean p-4">
<h5 class="fw-bold mb-3"><i class="fa-solid fa-truck me-2 text-primary fs-4"></i>7-Day Waste Deposit Trend (kg)</h5>
<canvas id="wasteChart" height="100"></canvas>
</div> -->

        <!-- Recent Activities and Trash Bin Monitoring -->

    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow-md bot-analytics w-100">
                <div class="card-body">
                    <h2 class="h6 card-title ms-2 mt-2"><i class="bi bi-clock-history fs-4 me-3"></i> Recent Waste Management Activities</h2>
                    <span class=""><a href="#"  class="text-decoration-none det">View details <i class="bi bi-arrow-right-short"></i></a></span>
                    <div class="table-responsive">
                        <table class="table lms-table table-striped">
                            <thead>
                                <tr>
                                    <th>Date &amp; Time</th>
                                    <th>Activity</th>
                                    <th>Details</th>
                                    <th>Waste Level</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>2026-11-12 12:00:00</td>
                                    <td>Sensor Update</td>
                                    <td>BIN-01: 30%</td>
                                    <td><span class="badge-status badge-low ms-3">Low</span></td>
                                    
                                </tr>
                                <tr>
                                    <td>2026-11-12 12:00:00</td>
                                    <td>Sensor Update</td>
                                    <td>BIN-01: 30%</td>
                                    <td><span class="badge-status badge-low ms-3">Low</span></td>
                                    
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>


        <!-- // Trash Bin Monitoring. -->
        <div class="col-lg-6">
            <div class="card shadow-md bot-analytics w-100">
                <div class="card-body">
                    <h2 class="h6 card-title ms-2  mt-2"> <i class="bi bi-trash-fill fs-4 me-3"></i>Trash Bin Monitoring</h2>
                    <span class=""><a href="#"  class="text-decoration-none det">View details <i class="bi bi-arrow-right-short"></i></a></span>
                    <div class="table-responsive">
                        <table class="table lms-table table-striped">
                            <thead>
                                <tr>
                                    <th>Bin ID</th>
                                    <th>Fill Level</th>
                                    <th>Weight</th>
                                    <th>Distance</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>BIN_01</td>
                                    <td>30%</td>
                                    <td>5.2 kg</td>
                                    <td>120 cm</td>
                                    <td><span class="badge-status badge-low">Available</span></td>
                                </tr>
                                <tr>
                                    <td>BIN_01</td>
                                    <td>30%</td>
                                    <td>5.2 kg</td>
                                    <td>120 cm</td>
                                    <td><span class="badge-status badge-low">Available</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>



    </div>





<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('wasteChart'), {
type: 'bar',
data: {
labels: <?= json_encode($labels ?: ['No Data']) ?>,
datasets: [{
    label: 'Waste Deposited (kg)',
    data: <?= json_encode($values ?: [0]) ?>,
    backgroundColor: '#198754',
    borderRadius: 6
}]
},
options: { responsive: true, scales: { y: { beginAtZero: true } } }
});
</script>
<?php
$content = ob_get_clean();
$pageTitle = 'Dashboard & Analytics';
$activePage = 'dashboard';
require 'layout.php';