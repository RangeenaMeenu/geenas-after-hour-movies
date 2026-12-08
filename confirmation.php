<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

date_default_timezone_set('Australia/Melbourne');

$token = $_GET['token'] ?? '';

if (
    !is_string($token) ||
    !preg_match('/^[a-f0-9]{64}$/', $token)
) {
    http_response_code(404);
    exit('Ticket not found.');
}

$stmt = $pdo->prepare(
    'SELECT * FROM bookings WHERE ticket_token = :token LIMIT 1'
);

$stmt->execute([':token' => $token]);

$booking = $stmt->fetch();

if (!$booking) {
    http_response_code(404);
    exit('Ticket not found.');
}

$snacks = json_decode($booking['snacks_json'], true) ?? [];
$addons = json_decode($booking['addons_json'], true) ?? [];

$createdAt = new DateTime(
    $booking['created_at'],
    new DateTimeZone('Australia/Melbourne')
);

$ticketUrl =
    'https://' . $_SERVER['HTTP_HOST'] .
    rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') .
    '/ticket.php?token=' . urlencode($token);

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

?>
<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="robots" content="noindex, nofollow">

    <meta name="theme-color" content="#111014">

    <title>Your Cinema Ticket | Geena's After Hour Movies</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .ticket-page {
            max-width: 680px;
            margin: 50px auto;
            padding: 20px;
        }

        .ticket-success {
            text-align: center;
            margin-bottom: 30px;
        }

        .ticket-success .success-icon {
            font-size: 42px;
            color: #d7b46a;
            margin-bottom: 12px;
        }

        .ticket {
            background: #f7f1e7;
            color: #211e20;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 70px rgba(0,0,0,.35);
        }

        .ticket-header {
            background: #211e20;
            color: #e6c782;
            text-align: center;
            padding: 30px 20px;
        }

        .ticket-header h2 {
            font-family: Georgia, serif;
            font-size: 24px;
            letter-spacing: 2px;
            margin: 12px 0;
        }

        .ticket-header p {
            font-size: 11px;
            letter-spacing: 3px;
        }

        .ticket-movie {
            padding: 30px 22px;
            text-align: center;
            border-bottom: 1px dashed #b9ad9c;
        }

        .ticket-movie h1 {
            font-family: Georgia, serif;
            font-size: clamp(27px, 6vw, 38px);
            margin: 12px 0;
            color: #211e20;
        }

        .ticket-reference {
            display: inline-block;
            background: #e9dfcf;
            padding: 9px 15px;
            border-radius: 5px;
            font-weight: bold;
            letter-spacing: 1.5px;
            font-size: 13px;
        }

        .ticket-details {
            padding: 24px;
        }

        .ticket-detail {
            display: flex;
            justify-content: space-between;
            gap: 18px;
            padding: 13px 0;
            border-bottom: 1px solid #e4dbce;
        }

        .ticket-detail span {
            color: #71685e;
            font-size: 13px;
            flex-shrink: 0;
        }

        .ticket-detail strong {
            text-align: right;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .ticket-qr {
            text-align: center;
            padding: 25px 20px;
            border-top: 1px dashed #b9ad9c;
        }

        #qrcode {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            background: white;
            padding: 12px;
            border-radius: 8px;
            min-width: 180px;
            min-height: 180px;
        }

        #qrcode img {
            display: block;
        }

        .ticket-qr p {
            font-size: 11px;
            letter-spacing: 2px;
            margin-top: 15px;
        }

        .ticket-total {
            background: #e9dfcf;
            padding: 22px;
            text-align: center;
        }

        .ticket-total span {
            display: block;
            font-size: 11px;
            letter-spacing: 2px;
            color: #71685e;
        }

        .ticket-total strong {
            display: block;
            font-family: Georgia, serif;
            font-size: 30px;
            margin-top: 8px;
        }

        .counter-message {
            background: #211e20;
            color: #e6c782;
            text-align: center;
            padding: 22px 16px;
            font-weight: bold;
            font-size: 13px;
            letter-spacing: 1.5px;
            line-height: 1.7;
        }

        .ticket-footer {
            padding: 25px 20px;
            text-align: center;
            font-family: Georgia, serif;
            font-style: italic;
        }

        .ticket-actions {
            text-align: center;
            margin-top: 25px;
        }

        .ticket-actions button {
            cursor: pointer;
        }

        @media print {
            body {
                background: white !important;
            }

            .topbar,
            .ticket-success,
            .ticket-actions,
            .footer {
                display: none !important;
            }

            .ticket-page {
                margin: 0 auto;
                padding: 0;
            }

            .ticket {
                box-shadow: none;
                border: 1px solid #ccc;
            }
        }
    </style>

</head>

<body>

<header class="topbar">

    <a class="brand" href="index.php">
        <span class="brand-mark">G</span>
        GEENA'S AFTER HOUR MOVIES
    </a>

</header>


<main class="ticket-page">

    <section class="ticket-success">

        <div class="success-icon">♥</div>

        <p class="eyebrow">BOOKING CONFIRMED</p>

        <h1>Lukie, your ticket is ready!</h1>

        <p class="hero-copy">
            Your movie date is officially booked.
        </p>

    </section>


    <article class="ticket">

        <header class="ticket-header">

            <p>YOUR PRIVATE CINEMA EXPERIENCE</p>

            <h2>GEENA'S AFTER HOUR MOVIES</h2>

            <p>ONE NIGHT. ONE MOVIE. US.</p>

        </header>


        <section class="ticket-movie">

            <p class="eyebrow">ADMIT ONE + LEO</p>

            <h1><?= e($booking['movie_title']) ?></h1>

            <div class="ticket-reference">
                <?= e($booking['booking_reference']) ?>
            </div>

        </section>


        <section class="ticket-details">

            <div class="ticket-detail">

                <span>Movie</span>

                <strong><?= e($booking['movie_title']) ?></strong>

            </div>


            <div class="ticket-detail">

                <span>Snacks</span>

                <strong>
                    <?= $snacks
                        ? e(implode(', ', $snacks))
                        : 'None selected' ?>
                </strong>

            </div>


            <div class="ticket-detail">

                <span>Add-ons</span>

                <strong>
                    <?= $addons
                        ? e(implode(', ', $addons))
                        : 'None selected' ?>
                </strong>

            </div>


            <div class="ticket-detail">

                <span>Special offer</span>

                <strong>
                    <?= $booking['coupon_claimed']
                        ? 'Claimed (+10 kisses)'
                        : 'Not claimed' ?>
                </strong>

            </div>


            <div class="ticket-detail">

                <span>Booking date</span>

                <strong>
                    <?= $createdAt->format('d M Y, g:i A') ?>
                </strong>

            </div>

        </section>


        <section class="ticket-qr">

            <div id="qrcode"></div>

            <p>SCAN TO VIEW YOUR TICKET</p>

        </section>


        <section class="ticket-total">

            <span>TOTAL PAYMENT</span>

            <strong>
                <?= (int)$booking['total_kisses'] ?> KISSES
            </strong>

        </section>


        <section class="counter-message">

            DON'T FORGET TO SHOW THIS TICKET AT THE COUNTER

        </section>


        <footer class="ticket-footer">

            <p>No refunds. No exchanges.</p>

            <h3>Can't wait to see you ♥</h3>

        </footer>

    </article>


    <div class="ticket-actions">

        <button
            class="button button-primary"
            onclick="window.print()"
            type="button"
        >
            Print / Save Ticket
        </button>

        <p class="fine-print">
            Keep this ticket handy for your movie date.
        </p>

    </div>

</main>


<footer class="footer">

    GEENA'S AFTER HOUR MOVIES
    <span>♥</span>

</footer>


<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const qrElement = document.getElementById('qrcode');

    if (typeof QRCode !== 'undefined') {

        new QRCode(qrElement, {
            text: <?= json_encode($ticketUrl) ?>,
            width: 180,
            height: 180,
            colorDark: '#211e20',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });

    } else {

        qrElement.textContent = 'QR code unavailable';

    }

});
</script>

</body>
</html>
