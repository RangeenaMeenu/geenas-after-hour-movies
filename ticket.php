<?php
declare(strict_types=1);
require __DIR__ . '/config/database.php';
$token = (string)($_GET['token'] ?? '');
if (!preg_match('/^[a-f0-9]{48}$/', $token)) { http_response_code(404); exit('Ticket not found.'); }
$stmt = $pdo->prepare('SELECT booking_reference, movie_title, snacks_json, addons_json, coupon_applied, kiss_total, created_at FROM bookings WHERE ticket_token = ? LIMIT 1');
$stmt->execute([$token]);
$b = $stmt->fetch();
if (!$b) { http_response_code(404); exit('Ticket not found.'); }
$snacks = json_decode($b['snacks_json'], true) ?: [];
$addons = json_decode($b['addons_json'], true) ?: [];
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Verified movie date ticket</title><link rel="stylesheet" href="assets/css/style.css"></head><body><main class="shell narrow-shell"><section class="confirmation-card"><p class="eyebrow">MOVIE DATE CLUB · VERIFIED TICKET</p><h1>You're <em>booked.</em></h1><div class="ticket"><div class="ticket-body"><p class="eyebrow">FEATURE PRESENTATION</p><h2><?= htmlspecialchars($b['movie_title']) ?></h2><p class="ticket-ref"><?= htmlspecialchars($b['booking_reference']) ?></p><div class="ticket-meta"><div><small>SNACKS</small><strong><?= $snacks ? htmlspecialchars(implode(', ', $snacks)) : 'None' ?></strong></div><div><small>EXTRAS</small><strong><?= $addons ? htmlspecialchars(implode(', ', $addons)) : 'None' ?></strong></div></div><div class="ticket-total"><span>TOTAL TO PAY</span><strong><?= (int)$b['kiss_total'] ?> kisses</strong></div><p class="ticket-ref">Booked <?= htmlspecialchars(date('j M Y, g:i a', strtotime($b['created_at']))) ?></p></div></div></section></main></body></html>