<?php
declare(strict_types=1);

$dbHost = '127.0.0.1';
$dbName = 'smart_waste';
$dbUser = 'root';
$dbPass = '';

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
} catch (Throwable $e) {
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}

function e(mixed $val): string
{
    return htmlspecialchars((string)($val ?? ''), ENT_QUOTES, 'UTF-8');
}

function statusBadge(?string $status): string
{
    return match ($status) {
        'full'      => '<span class="badge bg-danger">FULL</span>',
        'near_full' => '<span class="badge bg-warning text-dark">NEARLY FULL</span>',
        'error'     => '<span class="badge bg-dark">SENSOR ERROR</span>',
        'normal'    => '<span class="badge bg-success">AVAILABLE</span>',
        default     => '<span class="badge bg-secondary">NO DATA</span>',
    };
}

function getUnreadNotificationCount(PDO $pdo): int
{
    try {
        return (int)$pdo->query("SELECT COUNT(*) FROM notifications WHERE read_at IS NULL")->fetchColumn();
    } catch (Throwable) {
        return 0;
    }
}