
<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

date_default_timezone_set('Australia/Melbourne');

function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$token = $_GET['token'] ?? '';

if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/', $token)) {
    http_response_code(404);
    exit('Booking not found.');
}

$stmt = $pdo->prepare("
    SELECT *
    FROM bookings
    WHERE ticket_token = :token
    LIMIT 1
");

$stmt->execute(['token' => $token]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    http_response_code(404);
    exit('Booking not found.');
}

$snacks = json_decode($booking['snacks_json'], true);
$addons = json_decode($booking['addons_json'], true);

$snacks = is_array($snacks) ? $snacks : [];
$addons = is_array($addons) ? $addons : [];

$couponClaimed = (bool) $booking['coupon_claimed'];

$movieCost = 10;
$snackCost = count($snacks) * 4;
$addonCost = count($addons) * 10;
$couponCost = $couponClaimed ? 10 : 0;

$calculatedTotal = $movieCost + $snackCost + $addonCost + $couponCost;

$ticketUrl =
    'https://' . $_SERVER['HTTP_HOST'] .
    rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/') .
    '/confirmation.php?token=' . urlencode($token);

$submittedAt = date(
    'd F Y, g:i:s A',
    strtotime($booking['created_at'])
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Booking Details | Geena's After Hour Movies</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .details-header {
            margin-bottom: 28px;
        }

        .details-header h1 {
            font-family: Georgia, "Times New Roman", serif;
            font-weight: normal;
            font-size: 36px;
            margin: 0 0 8px;
        }

        .details-header p {
            color: var(--muted);
            margin: 0;
        }

        .details-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 20px;
        }

        .details-card h2 {
            font-family: Georgia, "Times New Roman", serif;
            font-weight: normal;
            color: var(--gold-light);
            font-size: 21px;
            margin: 0 0 18px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }

        .detail-row:last-child {
            border-bottom: 0;
        }

        .detail-label {
            color: var(--muted);
            font-size: 13px;
        }

        .detail-value {
            text-align: right;
            overflow-wrap: anywhere;
            font-size: 14px;
        }

        .selection-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .selection-list li {
            padding: 9px 0;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            font-size: 14px;
        }

        .selection-list li:last-child {
            border-bottom: 0;
        }

        .total-highlight {
            color: var(--gold);
            font-size: 23px;
            font-weight: bold;
        }

        .coupon-status {
            color: var(--gold-light);
        }

        .ticket-preview {
            background: #f5ead4;
            color: #211b13;
            border-radius: 14px;
            padding: 24px;
            text-align: center;
        }

        .ticket-preview h3 {
            font-family: Georgia, "Times New Roman", serif;
            font-size: 24px;
            font-weight: normal;
            margin: 0 0 8px;
        }

        .ticket-preview p {
            margin: 5px 0;
            font-size: 13px;
        }

        .ticket-preview .ticket-reference {
            font-weight: bold;
            letter-spacing: 2px;
            margin: 15px 0;
        }

        .qr-image {
            width: 170px;
            height: 170px;
            max-width: 100%;
            margin: 12px auto;
            display: block;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
        }

        @media (max-width: 500px) {
            .details-card {
                padding: 17px;
            }

            .detail-row {
                flex-direction: column;
                gap: 4px;
            }

            .detail-value {
                text-align: left;
            }
        }

        @media print {
            body {
                background: white;
                color: black;
            }

            header, footer, .back-link, .no-print {
                display: none !important;
            }

            .details-card {
                background: white;
                color: black;
                border: 1px solid #ccc;
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="container">
        <div class="brand">Geena's After Hour Movies</div>
        <div class="tagline">PRIVATE CINEMA BOOKINGS</div>
    </div>
</header>

<main class="container">

    <a class="back-link" href="index.php">← Back to bookings</a>

    <div class="details-header">
        <h1>Booking Details</h1>
        <p>Complete information for this cinema booking.</p>
    </div>

    <section class="details-card">
        <h2>Booking Information</h2>

        <div class="detail-row">
            <span class="detail-label">Booking reference</span>
            <span class="detail-value"><?= e($booking['booking_reference']) ?></span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Movie</span>
            <span class="detail-value"><?= e($booking['movie_title']) ?></span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Submitted on</span>
            <span class="detail-value"><?= e($submittedAt) ?> (Melbourne time)</span>
        </div>
    </section>

    <section class="details-card">
        <h2>Selected Snacks</h2>

        <?php if ($snacks): ?>
            <ul class="selection-list">
                <?php foreach ($snacks as $snack): ?>
                    <li><?= e($snack) ?> <span class="detail-label">· 4 kisses</span></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="detail-label">No snacks selected.</p>
        <?php endif; ?>
    </section>

    <section class="details-card">
        <h2>Selected Add-ons</h2>

        <?php if ($addons): ?>
            <ul class="selection-list">
                <?php foreach ($addons as $addon): ?>
                    <li><?= e($addon) ?> <span class="detail-label">· 10 kisses</span></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="detail-label">No add-ons selected.</p>
        <?php endif; ?>
    </section>

    <section class="details-card">
        <h2>Coupon</h2>

        <div class="detail-row">
            <span class="detail-label">Coupon status</span>
            <span class="detail-value coupon-status">
                <?= $couponClaimed ? 'Claimed ♥' : 'Not claimed' ?>
            </span>
        </div>

        <?php if ($couponClaimed): ?>
            <div class="detail-row">
                <span class="detail-label">Coupon code entered</span>
                <span class="detail-value"><?= e($booking['coupon_code'] ?? '') ?></span>
            </div>
        <?php endif; ?>

        <div class="detail-row">
            <span class="detail-label">Coupon kisses</span>
            <span class="detail-value"><?= $couponCost ?> kisses</span>
        </div>
    </section>

    <section class="details-card">
        <h2>Kiss Payment Breakdown</h2>

        <div class="detail-row">
            <span class="detail-label">Movie selection</span>
            <span class="detail-value">10 kisses</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">
                Snacks (<?= count($snacks) ?> × 4)
            </span>
            <span class="detail-value"><?= $snackCost ?> kisses</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">
                Add-ons (<?= count($addons) ?> × 10)
            </span>
            <span class="detail-value"><?= $addonCost ?> kisses</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Coupon</span>
            <span class="detail-value"><?= $couponCost ?> kisses</span>
        </div>

        <div class="detail-row">
            <strong>Total</strong>
            <span class="total-highlight">
                <?= e($booking['total_kisses']) ?> kisses
            </span>
        </div>

        <?php if ($calculatedTotal !== (int) $booking['total_kisses']): ?>
            <p class="detail-label">
                Note: The stored total differs from the itemised calculation.
                Please check this booking.
            </p>
        <?php endif; ?>
    </section>

    <section class="details-card">
        <h2>QR Ticket</h2>

        <div class="ticket-preview">
            <h3>Geena's After Hour Movies</h3>
            <p>ONE NIGHT. ONE MOVIE. US.</p>

            <p class="ticket-reference">
                <?= e($booking['booking_reference']) ?>
            </p>

            <p><strong><?= e($booking['movie_title']) ?></strong></p>

            <img
                class="qr-image"
                src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= urlencode($ticketUrl) ?>"
                alt="Booking QR code"
            >

            <p>DON'T FORGET TO SHOW THIS TICKET AT THE COUNTER</p>
            <p>Can't wait to see you. ♥</p>
        </div>

        <p class="helper-text" style="margin-top: 14px;">
            This QR code opens the public ticket for this booking.
        </p>

        <div class="no-print" style="margin-top: 18px;">
            <a
                class="btn"
                href="<?= e($ticketUrl) ?>"
                target="_blank"
                rel="noopener"
            >
                Open customer ticket
            </a>

            <button
                class="btn btn-secondary"
                type="button"
                onclick="window.print()"
            >
                Print booking details
            </button>
        </div>
    </section>

</main>

<footer>
    Geena's After Hour Movies <span class="footer-heart">♥</span>
</footer>

</body>
</html>
