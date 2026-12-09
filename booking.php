<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/database.php';

date_default_timezone_set('Australia/Melbourne');

// Only accept booking submissions.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Invalid request.');
}

// Check CSRF token.
$csrf = $_POST['csrf'] ?? '';

if (
    !is_string($csrf) ||
    empty($_SESSION['csrf']) ||
    !hash_equals($_SESSION['csrf'], $csrf)
) {
    http_response_code(403);
    exit('Your session has expired. Please refresh the booking page.');
}

// Check booking draft token.
$draftToken = $_POST['draft_token'] ?? '';

if (
    !is_string($draftToken) ||
    empty($_SESSION['draft_token']) ||
    !hash_equals($_SESSION['draft_token'], $draftToken)
) {
    http_response_code(409);
    exit('This booking session is no longer active. Please refresh the page.');
}

// Prevent duplicate submissions from the same session.
if (
    isset($_SESSION['completed_drafts'][$draftToken]) &&
    is_string($_SESSION['completed_drafts'][$draftToken])
) {
    header(
        'Location: confirmation.php?token=' .
        urlencode($_SESSION['completed_drafts'][$draftToken])
    );
    exit;
}

// --------------------------------------------------
// VALIDATE MOVIE
// --------------------------------------------------

$movie = trim($_POST['movie_title'] ?? '');

if ($movie === '' || mb_strlen($movie) > 150) {
    http_response_code(422);
    exit('Please select a valid movie.');
}

// --------------------------------------------------
// VALIDATE SNACKS
// --------------------------------------------------

$allowedSnacks = [
    'Pretzels',
    'Chips',
    'Pepsi Max',
    'Thick Shake',
    'Chocolate',
    'Skittles',
    'Lightly Sparkling Water',
    'Raspberry liquorice',
    'Fairy Floss',
    "Apple Pie McDonald's",
    'Popcorn'
];

$snacks = $_POST['snacks'] ?? [];

if (!is_array($snacks)) {
    http_response_code(422);
    exit('Invalid snack selection.');
}

$snacks = array_values(array_unique($snacks));

foreach ($snacks as $snack) {
    if (
        !is_string($snack) ||
        !in_array($snack, $allowedSnacks, true)
    ) {
        http_response_code(422);
        exit('An invalid snack was selected.');
    }
}

// --------------------------------------------------
// VALIDATE ADD-ONS
// --------------------------------------------------

$allowedAddons = [
    'Back scratches',
    'Head/neck scratches',
    'Blue lingerie',
    'Black lingerie'
];

$addons = $_POST['addons'] ?? [];

if (!is_array($addons)) {
    http_response_code(422);
    exit('Invalid add-on selection.');
}

$addons = array_values(array_unique($addons));

foreach ($addons as $addon) {
    if (
        !is_string($addon) ||
        !in_array($addon, $allowedAddons, true)
    ) {
        http_response_code(422);
        exit('An invalid add-on was selected.');
    }
}

// --------------------------------------------------
// CALCULATE KISS PAYMENT ON THE SERVER
// --------------------------------------------------

$moviePrice = 10;
$snackPrice = 4;
$addonPrice = 10;
$couponPrice = 10;

$couponClaimed = !empty($_SESSION['coupon_claimed']);

$snackTotal = count($snacks) * $snackPrice;
$addonTotal = count($addons) * $addonPrice;
$couponTotal = $couponClaimed ? $couponPrice : 0;

$totalKisses =
    $moviePrice +
    $snackTotal +
    $addonTotal +
    $couponTotal;

// Save the coupon code only if it was claimed.
$couponCode = $couponClaimed
    ? ($_SESSION['coupon_code'] ?? '')
    : null;

// --------------------------------------------------
// GENERATE BOOKING IDENTIFIERS
// --------------------------------------------------

$bookingReference = 'GAM-' .
    date('Ymd') . '-' .
    strtoupper(bin2hex(random_bytes(3)));

$ticketToken = bin2hex(random_bytes(32));

// --------------------------------------------------
// SAVE BOOKING TO DATABASE
// --------------------------------------------------

try {
    $sql = "
        INSERT INTO bookings (
            booking_reference,
            ticket_token,
            draft_token,
            movie_title,
            snacks_json,
            addons_json,
            coupon_claimed,
            coupon_code,
            total_kisses,
            created_at
        ) VALUES (
            :booking_reference,
            :ticket_token,
            :draft_token,
            :movie_title,
            :snacks_json,
            :addons_json,
            :coupon_claimed,
            :coupon_code,
            :total_kisses,
            NOW()
        )
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':booking_reference' => $bookingReference,
        ':ticket_token' => $ticketToken,
        ':draft_token' => $draftToken,
        ':movie_title' => $movie,
        ':snacks_json' => json_encode(
            $snacks,
            JSON_UNESCAPED_UNICODE
        ),
        ':addons_json' => json_encode(
            $addons,
            JSON_UNESCAPED_UNICODE
        ),
        ':coupon_claimed' => $couponClaimed ? 1 : 0,
        ':coupon_code' => $couponCode,
        ':total_kisses' => $totalKisses
    ]);

} catch (PDOException $e) {

    error_log('Booking error: ' . $e->getMessage());

    // Handle a repeated submission if the database
    // reports that the draft token already exists.
    if ($e->getCode() === '23000') {
        $check = $pdo->prepare(
            'SELECT ticket_token FROM bookings
             WHERE draft_token = :draft_token
             LIMIT 1'
        );

        $check->execute([
            ':draft_token' => $draftToken
        ]);

        $existing = $check->fetch();

        if ($existing) {
            $_SESSION['completed_drafts'][$draftToken] =
                $existing['ticket_token'];

            header(
                'Location: confirmation.php?token=' .
                urlencode($existing['ticket_token'])
            );
            exit;
        }
    }

    http_response_code(500);
    exit('We could not save your booking. Please try again.');
}

// --------------------------------------------------
// MARK THIS DRAFT AS COMPLETED
// --------------------------------------------------

$_SESSION['completed_drafts'][$draftToken] = $ticketToken;

// Start a fresh booking draft for the next visit.
$_SESSION['draft_token'] = bin2hex(random_bytes(24));
$_SESSION['coupon_claimed'] = false;
unset($_SESSION['coupon_code']);

// Keep the completed draft mapping for duplicate protection.
session_write_close();

// --------------------------------------------------
// REDIRECT TO CONFIRMATION
// --------------------------------------------------

header(
    'Location: confirmation.php?token=' .
    urlencode($ticketToken)
);

exit;
