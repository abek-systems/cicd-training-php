<?php
declare(strict_types=1);
require dirname(__DIR__) . '/src/Course.php';
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$release = ['version' => '1.0.0', 'commit' => getenv('BUILD_COMMIT') ?: 'local-uncommitted', 'build' => getenv('BUILD_ID') ?: 'local'];
if ($path === '/health' || $path === '/version') {
    header('Content-Type: application/json');
    echo json_encode($path === '/health' ? ['status' => 'ok'] : $release, JSON_THROW_ON_ERROR);
    exit;
}
if ($path !== '/') { http_response_code(404); echo 'Not found'; exit; }
$total = null;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['seats'])) {
    $seats = filter_var($_GET['seats'], FILTER_VALIDATE_INT);
    try {
        if ($seats === false) throw new InvalidArgumentException('Enter a whole number of seats.');
        $total = courseTotal($seats, 5000);
    } catch (InvalidArgumentException $exception) { $error = $exception->getMessage(); }
}
function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>ABEK Systems · PHP Delivery Lab</title><link rel="stylesheet" href="/style.css"></head><body><header>ABEK SYSTEMS · PHP TRAINING</header><main><p>CONTINUOUS INTEGRATION & DELIVERY</p><h1>Test. Review. Release.</h1><p>A real PHP application for practising staging, approved deployment and rollback.</p><section><h2>This deployment</h2><dl><?php foreach ($release as $key => $value): ?><dt><?= e(ucfirst($key)) ?></dt><dd><?= e($value) ?></dd><?php endforeach ?></dl><a href="/version">Release metadata</a></section><section><h2>Course calculator</h2><p>Demonstration only: ₦5,000 per seat. No payments are collected.</p><form method="get"><label for="seats">Seats (1–100)</label><input id="seats" name="seats" type="number" min="1" max="100" value="2" required><button>Calculate</button></form><output><?= $total !== null ? '₦' . number_format($total) : e($error) ?></output></section></main><footer>ABEK Systems Ltd · Training sandbox</footer></body></html>
