
<?php
declare(strict_types=1);

session_start();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

function respond(int $status, array $data): never
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}

// Only accept POST requests.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, [
        'success' => false,
        'message' => 'Invalid request.'
    ]);
}

// Verify the CSRF token.
$csrf = $_POST['csrf'] ?? '';

if (
    !is_string($csrf) ||
    empty($_SESSION['csrf']) ||
    !hash_equals($_SESSION['csrf'], $csrf)
) {
    respond(403, [
        'success' => false,
        'message' => 'Your session has expired. Please refresh the page.'
    ]);
}

// Check the current booking draft.
$draftToken = $_POST['draft_token'] ?? '';

if (
    !is_string($draftToken) ||
    empty($_SESSION['draft_token']) ||
    !hash_equals($_SESSION['draft_token'], $draftToken)
) {
    respond(409, [
        'success' => false,
        'message' => 'This booking session is no longer active. Refresh the page.'
    ]);
}

// Get and validate the coupon code.
$couponCode = trim($_POST['coupon_code'] ?? '');

if ($couponCode === '') {
    respond(422, [
        'success' => false,
        'message' => 'Please enter a coupon code first.'
    ]);
}

if (strlen($couponCode) > 80) {
    respond(422, [
        'success' => false,
        'message' => 'That code is too long.'
    ]);
}

// Do not allow the coupon to be claimed twice.
if (!empty($_SESSION['coupon_claimed'])) {
    respond(409, [
        'success' => false,
        'message' => 'Your special offer has already been claimed!'
    ]);
}

// Permanently claim the coupon for this booking draft.
$_SESSION['coupon_claimed'] = true;
$_SESSION['coupon_code'] = $couponCode;

respond(200, [
    'success' => true,
    'message' => 'Special offer successfully claimed!',
    'coupon_claimed' => true,
    'additional_kisses' => 10
]);
