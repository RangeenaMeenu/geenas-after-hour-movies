<?php
declare(strict_types=1);
require __DIR__ . '/config/database.php';
$ref = trim((string)($_GET['ref'] ?? ''));
$stmt = $pdo->prepare('SELECT * FROM bookings WHERE booking_reference = ? LIMIT 1');
$stmt->execute([$ref]);
$booking = $stmt->fetch();
if (!$booking) { http_response_code(404); exit('Booking not found.'); }
$snacks = json_decode($booking['snacks_json'], true) ?: [];
$addons = json_decode($booking['addons_json'], true) ?: [];
$snackCost = count($snacks) * 4;
$addonCost = count($addons) * 10;
$ticketUrl = rtrim((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']), '/') . '/ticket.php?token=' . urlencode($booking['ticket_token']);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#101014"><title>Your movie date ticket</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">M</span> MOVIE DATE CLUB</a><span class="top-note">YOUR BOOKING IS CONFIRMED</span></header>
<main class="shell narrow-shell"><section class="confirmation-card">
<p class="eyebrow">IT'S A DATE</p><h1>Your ticket <em>is ready.</em></h1><p class="hero-copy">One movie date, officially on the books.</p>
<div class="ticket">
<div class="ticket-top"><span>MOVIE DATE CLUB</span><span class="ticket-admit">ADMIT TWO</span></div>
<div class="ticket-body"><p class="eyebrow">FEATURE PRESENTATION</p><h2><?= htmlspecialchars($booking['movie_title']) ?></h2><p class="ticket-ref"><?= htmlspecialchars($booking['booking_reference']) ?></p>
<div class="ticket-meta"><div><small>SNACKS</small><strong><?= $snacks ? htmlspecialchars(implode(', ', $snacks)) : 'None selected' ?></strong></div><div><small>EXTRAS</small><strong><?= $addons ? htmlspecialchars(implode(', ', $addons)) : 'None selected' ?></strong></div></div>
<div class="ticket-total"><span>TOTAL TO PAY</span><strong><?= (int)$booking['kiss_total'] ?> kisses</strong></div>
<div class="qr-wrap"><div id="qrcode" data-url="<?= htmlspecialchars($ticketUrl, ENT_QUOTES) ?>"></div><small>SCAN TO VIEW YOUR TICKET</small></div>
</div><div class="ticket-bottom"><span>NO REFUNDS · NO EXCHANGES</span><span>♥</span></div></div>
<p class="fine-print">Keep this ticket somewhere safe. Your payment is due in person.</p>
<a class="button button-primary" href="index.php">Plan another movie date <span>→</span></a>
</section></main><footer class="footer">MADE WITH A LITTLE EXTRA LOVE <span>♥</span></footer>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script><script>
const qr = document.getElementById('qrcode');
if (window.QRCode && qr) new QRCode(qr, {text: qr.dataset.url, width: 150, height: 150, colorDark: '#15151a', colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.H});
else if (qr) qr.innerHTML = '<p class="qr-fallback">QR library unavailable. Use the booking reference: <?= htmlspecialchars($booking['booking_reference'], ENT_QUOTES) ?></p>';
</script></body></html>