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

// Set this on the PHP server, rather than putting the token in public code.
// Example environment variable: SMART_WASTE_API_TOKEN
$expectedToken = getenv('SMART_WASTE_API_TOKEN');
$providedToken = $_SERVER['HTTP_X_API_KEY'] ?? '';

if (!$expectedToken || !hash_equals($expectedToken, $providedToken)) {
    respond(401, ['ok' => false, 'error' => 'Unauthorized']);
}

$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
if (stripos($contentType, 'application/json') === false) {
    respond(415, ['ok' => false, 'error' => 'Content-Type must be application/json']);
}

$rawBody = file_get_contents('php://input');
if ($rawBody === false || strlen($rawBody) > 4096) {
    respond(413, ['ok' => false, 'error' => 'Request body is missing or too large']);
}

$data = json_decode($rawBody, true);
if (!is_array($data)) {
    respond(400, ['ok' => false, 'error' => 'Invalid JSON']);
}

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

$distanceCm = optionalNumber($data, 'distance_cm', 0, 1000);
$fillPercent = optionalNumber($data, 'fill_percent', 0, 100);
$weightKg = optionalNumber($data, 'weight_kg', 0, 100000);

$irDetected = $data['ir_detected'] ?? null;
$ledOn = $data['led_on'] ?? null;
$buzzerOn = $data['buzzer_on'] ?? null;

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
$binStatus = $data['bin_status'] ?? 'normal';
if (!is_string($binStatus) || !in_array($binStatus, $allowedStatuses, true)) {
    respond(400, ['ok' => false, 'error' => 'Invalid bin_status']);
}

$lcdMessage = $data['lcd_message'] ?? null;
if ($lcdMessage !== null && (!is_string($lcdMessage) || strlen($lcdMessage) > 100)) {
    respond(400, ['ok' => false, 'error' => 'Invalid lcd_message']);
}

try {
    // Replace these settings with your local MySQL connection details.
    $pdo = new PDO(
        'mysql:host=localhost;dbname=smart_waste;charset=utf8mb4',
        'YOUR_DB_USERNAME',
        'YOUR_DB_PASSWORD',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    $binQuery = $pdo->prepare(
        'SELECT bin_id FROM waste_bins WHERE bin_code = :bin_code AND is_active = 1 LIMIT 1'
    );
    $binQuery->execute(['bin_code' => $binCode]);
    $binId = $binQuery->fetchColumn();

    if ($binId === false) {
        respond(404, ['ok' => false, 'error' => 'Bin not found or inactive']);
    }

    $insert = $pdo->prepare(
        'INSERT INTO sensor_readings
            (bin_id, distance_cm, fill_percent, weight_kg, ir_detected,
             bin_status, led_on, buzzer_on, lcd_message)
         VALUES
            (:bin_id, :distance_cm, :fill_percent, :weight_kg, :ir_detected,
             :bin_status, :led_on, :buzzer_on, :lcd_message)'
    );

    $insert->execute([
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

    respond(201, [
        'ok' => true,
        'reading_id' => (int) $pdo->lastInsertId(),
    ]);
} catch (Throwable $e) {
    error_log('Smart waste reading endpoint error: ' . $e->getMessage());
    respond(500, ['ok' => false, 'error' => 'Server error']);
}
