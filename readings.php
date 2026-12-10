<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, ['ok' => false, 'error' => 'Method not allowed']);
}

$expectedToken = getenv('SMART_WASTE_API_TOKEN') ?: 'LOCAL_SMART_WASTE_DEV_TOKEN';
$providedToken = $_SERVER['HTTP_X_API_KEY'] ?? '';

if (!hash_equals($expectedToken, $providedToken)) {
    respond(401, ['ok' => false, 'error' => 'Unauthorized']);
}

$rawBody = file_get_contents('php://input');
$data = json_decode($rawBody ?: '', true);
if (!is_array($data)) {
    respond(400, ['ok' => false, 'error' => 'Invalid JSON']);
}

$binCode = $data['bin_code'] ?? null;
if (!is_string($binCode) || !preg_match('/^[A-Za-z0-9_-]{1,20}$/', $binCode)) {
    respond(400, ['ok' => false, 'error' => 'Invalid bin_code']);
}

$distanceCm  = isset($data['distance_cm']) && is_numeric($data['distance_cm']) ? (float)$data['distance_cm'] : null;
$fillPercent = isset($data['fill_percent']) && is_numeric($data['fill_percent']) ? (float)$data['fill_percent'] : null;
$weightKg    = isset($data['weight_kg']) && is_numeric($data['weight_kg']) ? (float)$data['weight_kg'] : null;
$irDetected  = isset($data['ir_detected']) ? (int)filter_var($data['ir_detected'], FILTER_VALIDATE_BOOLEAN) : null;
$ledOn       = isset($data['led_on']) ? (int)filter_var($data['led_on'], FILTER_VALIDATE_BOOLEAN) : null;
$buzzerOn    = isset($data['buzzer_on']) ? (int)filter_var($data['buzzer_on'], FILTER_VALIDATE_BOOLEAN) : null;
$lcdMessage  = isset($data['lcd_message']) && is_string($data['lcd_message']) ? mb_substr(trim($data['lcd_message']), 0, 100) : null;

$allowedStatuses = ['normal', 'near_full', 'full', 'error'];
$binStatus = in_array($data['bin_status'] ?? '', $allowedStatuses, true) ? $data['bin_status'] : 'normal';

try {
    $pdo = new PDO(
        'mysql:host=127.0.0.1;dbname=smart_waste;charset=utf8mb4',
        'root',
        '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    $pdo->beginTransaction();

    $binStmt = $pdo->prepare('SELECT bin_id, location FROM waste_bins WHERE bin_code = :code AND is_active = 1 LIMIT 1');
    $binStmt->execute(['code' => $binCode]);
    $bin = $binStmt->fetch(PDO::FETCH_ASSOC);

    if (!$bin) {
        $pdo->rollBack();
        respond(404, ['ok' => false, 'error' => 'Bin not found or inactive']);
    }

    $binId = (int)$bin['bin_id'];
    $location = $bin['location'] ?: $binCode;

    // Inspect previous reading for weight delta & status transition
    $prevStmt = $pdo->prepare('SELECT weight_kg, bin_status FROM sensor_readings WHERE bin_id = :id ORDER BY reading_id DESC LIMIT 1');
    $prevStmt->execute(['id' => $binId]);
    $prev = $prevStmt->fetch(PDO::FETCH_ASSOC);

    $ins = $pdo->prepare(
        'INSERT INTO sensor_readings
            (bin_id, distance_cm, fill_percent, weight_kg, ir_detected, bin_status, led_on, buzzer_on, lcd_message)
         VALUES
            (:bin_id, :distance_cm, :fill_percent, :weight_kg, :ir_detected, :bin_status, :led_on, :buzzer_on, :lcd_message)'
    );
    $ins->execute([
        'bin_id'       => $binId,
        'distance_cm'  => $distanceCm,
        'fill_percent' => $fillPercent,
        'weight_kg'    => $weightKg,
        'ir_detected'  => $irDetected,
        'bin_status'   => $binStatus,
        'led_on'       => $ledOn,
        'buzzer_on'    => $buzzerOn,
        'lcd_message'  => $lcdMessage,
    ]);
    $readingId = (int)$pdo->lastInsertId();

    // Auto-record waste deposit when weight rises by >= 0.02 kg
    if ($weightKg !== null && $prev && $prev['weight_kg'] !== null) {
        $deltaKg = round($weightKg - (float)$prev['weight_kg'], 3);
        if ($deltaKg >= 0.02) {
            $pdo->prepare(
                'INSERT INTO waste_records (bin_id, weight_added_kg, event_type, notes)
                 VALUES (:bin_id, :kg, "deposit", :notes)'
            )->execute([
                'bin_id' => $binId,
                'kg'     => $deltaKg,
                'notes'  => $irDetected === 1 ? 'IR + Load cell deposit' : 'Load cell weight increase',
            ]);
        }
    }

    // Auto-create notification when entering near_full, full, or error state
    $prevStatus = $prev['bin_status'] ?? 'normal';
    if ($binStatus !== 'normal' && $binStatus !== $prevStatus) {
        $notifMap = [
            'near_full' => ['bin_near_full', "{$binCode} is Nearly Full", "{$binCode} ({$location}) reached {$fillPercent}% fill ({$weightKg} kg). Schedule pickup soon."],
            'full'      => ['bin_full',      "{$binCode} is FULL!",       "URGENT: {$binCode} ({$location}) reached {$fillPercent}% capacity ({$weightKg} kg). Immediate collection needed."],
            'error'     => ['sensor_error',  "{$binCode} Sensor Error",  "Sensor malfunction detected on {$binCode} ({$location}). Inspect Ultrasonic, HX711, or IR wiring."],
        ];
        if (isset($notifMap[$binStatus])) {
            [$type, $title, $msg] = $notifMap[$binStatus];
            $pdo->prepare(
                'INSERT INTO notifications (bin_id, notification_type, channel, title, message, status, sent_at)
                 VALUES (:bin_id, :type, "dashboard", :title, :msg, "sent", NOW())'
            )->execute([
                'bin_id' => $binId,
                'type'   => $type,
                'title'  => $title,
                'msg'    => $msg,
            ]);
        }
    }

    $pdo->commit();
    respond(201, ['ok' => true, 'reading_id' => $readingId, 'bin_status' => $binStatus]);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    respond(500, ['ok' => false, 'error' => 'Server error']);
}