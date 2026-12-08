<?php
declare(strict_types=1);
require __DIR__ . '/../config/database.php';
$rows = $pdo->query('SELECT id, booking_reference, movie_title, kiss_total, created_at FROM bookings ORDER BY created_at DESC, id DESC')->fetchAll();
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow,noarchive"><title>Movie Date Club · Bookings</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<header class="topbar"><a class="brand" href="../index.php"><span class="brand-mark">M</span> MOVIE DATE CLUB</a><span class="top-note">PRIVATE BOOKING LIST</span></header>
<main class="shell"><section class="admin-head"><p class="eyebrow">CINEMA CONTROL</p><h1>Bookings</h1><p class="hero-copy"><?= count($rows) ?> booking<?= count($rows) === 1 ? '' : 's' ?> · Newest first</p></section>
<div class="table-wrap"><table class="booking-table"><thead><tr><th>Booking reference</th><th>Movie</th><th>Total</th><th>Submitted</th><th></th></tr></thead><tbody>
<?php if (!$rows): ?><tr><td colspan="5" class="empty-state">No bookings yet. Your first movie date is waiting.</td></tr><?php endif; ?>
<?php foreach ($rows as $r): ?><tr><td class="ref-cell"><?= htmlspecialchars($r['booking_reference']) ?></td><td><?= htmlspecialchars($r['movie_title']) ?></td><td><?= (int)$r['kiss_total'] ?> kisses</td><td><?= htmlspecialchars(date('j M Y, g:i:s a', strtotime($r['created_at']))) ?></td><td><a class="details-link" href="booking-details.php?id=<?= (int)$r['id'] ?>">View details →</a></td></tr><?php endforeach; ?>
</tbody></table></div></main><footer class="footer">KEEP THIS LINK PRIVATE <span>♥</span></footer></body></html>