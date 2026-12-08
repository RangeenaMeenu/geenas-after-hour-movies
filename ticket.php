
<?php
declare(strict_types=1);

// Reuse the same ticket page for QR scans.
$token = $_GET['token'] ?? '';

if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/', $token)) {
    http_response_code(404);
    exit('Ticket not found.');
}

// Load the existing confirmation page with the same token.
$_GET['token'] = $token;

require __DIR__ . '/confirmation.php';
