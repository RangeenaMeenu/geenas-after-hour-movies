<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/config/database.php';
function fail(string $message, int $status = 400): never {
    http_response_code($status);
    echo '<!doctype html><html><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="assets/css/style.css"><body><main class="shell"><section class="confirmation-card"><p class="eyebrow">OOPS</p><h1>Something went wrong.</h1><p>'.htmlspecialchars($message, ENT_QUOTES).'</p><a class="button button-primary" href="index.php">Back to the date planner</a></section></main></body></html>';
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Please start from the booking page.', 405);
if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? '')) || !hash_equals($_SESSION['draft_token'] ?? '', (string)($_POST['draft_token'] ?? ''))) fail('Your booking session expired. Please start again.', 403);
$draft = (string)$_POST['draft_token'];
if (!empty($_SESSION['completed_drafts'][$draft])) { header('Location: confirmation.php?ref='.urlencode($_SESSION['completed_drafts'][$draft])); exit; }
$movie = trim((string)($_POST['movie_title'] ?? ''));
if ($movie === '' || mb_strlen($movie) > 150) fail('Please choose or enter a movie title.');
$allowedSnacks = ['Pretzels', 'Pepsi Max', 'Thick Shake', 'Chocolate', 'Skittles', 'Lightly Sparkling Water', 'Raspberry liquorice', "Apple Pie McDonald's"];
$allowedAddons = ['Back scratches', 'Head/neck scratches', 'Blue lingerie', 'Black lingerie'];
$snacks = array_values(array_unique(array_intersect($allowedSnacks, is_array($_POST['snacks'] ?? null) ? $_POST['snacks'] : [])));
$addons = array_values(array_unique(array_intersect($allowedAddons, is_array($_POST['addons'] ?? null) ? $_POST['addons'] : [])));
$coupon = !empty($_SESSION['coupon_claimed']);
$total = 10 + count($snacks)*4 + count($addons)*10 + ($coupon ? 10 : 0);
$reference = 'MDC-' . strtoupper(bin2hex(random_bytes(3)));
$ticketToken = bin2hex(random_bytes(24));
$submissionToken = $draft;
try {
    $stmt = $pdo->prepare('INSERT INTO bookings (booking_reference, ticket_token, submission_token, movie_title, snacks_json, addons_json, coupon_applied, coupon_code, kiss_total, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())');
    $stmt->execute([$reference, $ticketToken, $submissionToken, $movie, json_encode($snacks, JSON_UNESCAPED_UNICODE), json_encode($addons, JSON_UNESCAPED_UNICODE), $coupon ? 1 : 0, $coupon ? (string)($_SESSION['coupon_code'] ?? '') : null, $total]);
    $_SESSION['completed_drafts'][$draft] = $reference;
    $_SESSION['last_booking_ref'] = $reference;
    // Rotate the draft so a fresh visit can create a separate booking.
    $_SESSION['draft_token'] = bin2hex(random_bytes(24));
    $_SESSION['coupon_claimed'] = false;
    unset($_SESSION['coupon_code']);
    header('Location: confirmation.php?ref='.urlencode($reference));
    exit;
} catch (PDOException $e) {
    if ($e->getCode() === '23000') fail('This booking has already been submitted. Please open your confirmation.', 409);
    error_log($e->getMessage());
    fail('We could not save your booking. Check the database setup and try again.', 500);
}