
<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

date_default_timezone_set('Australia/Melbourne');

function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

try {
    $stmt = $pdo->query("
        SELECT
            booking_reference,
            ticket_token,
            movie_title,
            total_kisses,
            created_at
        FROM bookings
        ORDER BY created_at DESC
    ");

    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $exception) {
    http_response_code(500);
    exit('Unable to load bookings. Please check the database configuration.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Bookings | Geena's After Hour Movies</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .admin-header {
            margin-bottom: 30px;
        }

        .admin-header h1 {
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(28px, 5vw, 40px);
            font-weight: normal;
            margin: 0 0 8px;
        }

        .admin-header p {
            color: var(--muted);
            margin: 0;
            font-size: 14px;
        }

        .booking-count {
            color: var(--gold-light);
            font-size: 13px;
            margin-bottom: 15px;
        }

        .empty-state {
            text-align: center;
            padding: 45px 20px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            color: var(--muted);
        }

        .view-link {
            color: var(--gold-light);
            font-weight: bold;
            white-space: nowrap;
        }

        .reference {
            color: var(--gold);
            font-weight: bold;
            white-space: nowrap;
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

    <div class="admin-header">
        <h1>Booking Records</h1>
        <p>All your cinema bookings, newest first.</p>
    </div>

    <div class="booking-count">
        <?= count($bookings) ?> booking<?= count($bookings) === 1 ? '' : 's' ?>
    </div>

    <?php if (empty($bookings)): ?>

        <div class="empty-state">
            <h2>No bookings yet</h2>
            <p>Your movie bookings will appear here.</p>
        </div>

    <?php else: ?>

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Booking reference</th>
                        <th>Movie</th>
                        <th>Kisses</th>
                        <th>Date and time</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td>
                                <span class="reference">
                                    <?= e($booking['booking_reference']) ?>
                                </span>
                            </td>

                            <td>
                                <?= e($booking['movie_title']) ?>
                            </td>

                            <td>
                                <?= e($booking['total_kisses']) ?> ♥
                            </td>

                            <td>
                                <?= e(date(
                                    'd M Y, g:i A',
                                    strtotime($booking['created_at'])
                                )) ?>
                            </td>

                            <td>
                                <a
                                    class="view-link"
                                    href="booking-details.php?token=<?= urlencode($booking['ticket_token']) ?>"
                                >
                                    View details →
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>

</main>

<footer>
    <div class="container">
        Geena's After Hour Movies <span class="footer-heart">♥</span>
    </div>
</footer>

</body>
</html>
