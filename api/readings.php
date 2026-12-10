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

// Configure SMART_WASTE_API_TOKEN in your local web server / PHP environment.
// If unset locally during LAN testing, set a local fallback token if desired.
$expectedToken = getenv('SMART_WASTE_API_TOKEN') ?: 'LOCAL_SMART_WASTE_DEV_TOKEN';
$providedToken = $_SERVER['HTTP_X_API_KEY'] ?? '';

if (!hash_equals($expectedToken, $providedToken)) {
    respond(401, ['ok' => false, 'error' => 'Unauthorized']);
}

$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
if (stripos($contentType, 'application/json') === false) {
    respond(415, ['ok' => false, 'error' => 'Content-Type must be application/json']);
}

$rawBody = file_get_contents('php://input');
if ($rawBody === false || $rawBody === '' || strlen($rawBody) > 4096) {
    respond(413, ['ok' => false, 'error' => 'Request body is missing or too large']);
}

$data = json_decode($rawBody, true);
if (!is_array($data)) {
    respond(400, ['ok' => false, 'error' => 'Invalid JSON']);
}

// Validate bin identifier (e.g., "BIN_01" or "BIN_02" matching waste_bins.bin_code)
$binCode = $data['bin_code'] ?? null;
if (!is_string($binCode) || !preg_match('/^[A-Za-z0-9_-]{1,20}$/', $binCode)) {
    respond(400, ['ok' => false, 'error' => 'Invalid bin_code']);
}

function optionalNumber(array $data, string $key, float $min, float $max): ?float
{
    if (!array_key_exists($key, $data) || $data[$key] === null) {
        return null;
    }

    if (!is_numeric($data[$key])) {
        respond(400, ['ok' => false, 'error' => "Invalid $key"]);
    }

    $value = (float) $data[$key];
    if (!is_finite($value) || $value < $min || $value > $max) {
        respond(400, ['ok' => false, 'error' => "Out-of-range $key"]);
    }

    return $value;
}

// Ultrasonic, fill level, and load cell values
$distanceCm  = optionalNumber($data, 'distance_cm', 0, 1000);
$fillPercent = optionalNumber($data, 'fill_percent', 0, 100);
$weightKg    = optionalNumber($data, 'weight_kg', 0, 100000);

// IR sensor & indicator states (LED, Buzzer)
$irDetected = $data['ir_detected'] ?? null;
$ledOn      = $data['led_on'] ?? null;
$buzzerOn   = $data['buzzer_on'] ?? null;

foreach (['ir_detected' => &$irDetected, 'led_on' => &$ledOn, 'buzzer_on' => &$buzzerOn] as $key => &$value) {
    if ($value !== null && !is_bool($value) && !in_array($value, [0, 1, '0', '1'], true)) {
        respond(400, ['ok' => false, 'error' => "Invalid $key"]);
    }

    if ($value !== null) {
        $value = (int) filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }
}
unset($value);

$allowedStatuses = ['normal', 'near_full', 'full', 'error'];
$binStatus = $data['bin_status'] ?? null;

if ($binStatus === null) {
    // Derive status from fill_percent if omitted by the ESP32
    if ($fillPercent !== null && $fillPercent >= 90.0) {
        $binStatus = 'full';
    } elseif ($fillPercent !== null && $fillPercent >= 75.0) {
        $binStatus = 'near_full';
    } else {
        $binStatus = 'normal';
    }
} elseif (!is_string($binStatus) || !in_array($binStatus, $allowedStatuses, true)) {
    respond(400, ['ok' => false, 'error' => 'Invalid bin_status']);
}

$lcdMessage = $data['lcd_message'] ?? null;
if ($lcdMessage !== null) {
    if (!is_string($lcdMessage)) {
        respond(400, ['ok' => false, 'error' => 'Invalid lcd_message']);
    }
    $lcdMessage = mb_substr(trim($lcdMessage), 0, 100);
}

$wasteType = $data['waste_type'] ?? null;
if ($wasteType !== null && (!is_string($wasteType) || strlen($wasteType) > 50)) {
    respond(400, ['ok' => false, 'error' => 'Invalid waste_type']);
}

try {
    // Update with your local MySQL credentials (e.g., XAMPP root user on localhost)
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

    // Confirm the bin exists and is active (supports BIN_01, BIN_02, etc.)
    $binQuery = $pdo->prepare(
        'SELECT bin_id FROM waste_bins WHERE bin_code = :bin_code AND is_active = 1 LIMIT 1'
    );
    $binQuery->execute(['bin_code' => $binCode]);
    $binId = $binQuery->fetchColumn();

    if ($binId === false) {
        $pdo->rollBack();
        respond(404, ['ok' => false, 'error' => 'Bin not found or inactive']);
    }

    $binId = (int) $binId;

    // Fetch previous reading for this bin to detect weight additions/removals
    $prevQuery = $pdo->prepare(
        'SELECT weight_kg FROM sensor_readings WHERE bin_id = :bin_id ORDER BY reading_id DESC LIMIT 1'
    );
    $prevQuery->execute(['bin_id' => $binId]);
    $prevWeight = $prevQuery->fetchColumn();

    $insertReading = $pdo->prepare(
        'INSERT INTO sensor_readings
            (bin_id, distance_cm, fill_percent, weight_kg, ir_detected,
             bin_status, led_on, buzzer_on, lcd_message)
         VALUES
            (:bin_id, :distance_cm, :fill_percent, :weight_kg, :ir_detected,
             :bin_status, :led_on, :buzzer_on, :lcd_message)'
    );

    $insertReading->execute([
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

    $readingId = (int) $pdo->lastInsertId();
    $wasteRecordId = null;

    // Log a waste_records entry when weight increases by >= 0.02 kg (with or without IR trigger)
    if ($weightKg !== null && $prevWeight !== false && $prevWeight !== null) {
        $deltaKg = round($weightKg - (float) $prevWeight, 3);
        if ($deltaKg >= 0.02) {
            $insertWaste = $pdo->prepare(
                'INSERT INTO waste_records
                    (bin_id, weight_added_kg, event_type, waste_type, notes)
                 VALUES
                    (:bin_id, :weight_added_kg, :event_type, :waste_type, :notes)'
            );
            $insertWaste->execute([
                'bin_id'          => $binId,
                'weight_added_kg' => $deltaKg,
                'event_type'      => 'deposit',
                'waste_type'      => $wasteType,
                'notes'           => $irDetected === 1 ? 'IR + load cell deposit' : 'Load cell weight increase',
            ]);
            $wasteRecordId = (int) $pdo->lastInsertId();
        }
    }

    $pdo->commit();

    respond(201, [
        'ok'              => true,
        'bin_code'        => $binCode,
        'bin_status'      => $binStatus,
        'reading_id'      => $readingId,
        'waste_record_id' => $wasteRecordId,
    ]);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Smart waste reading endpoint error: ' . $e->getMessage());
    respond(500, ['ok' => false, 'error' => 'Server error']);
}