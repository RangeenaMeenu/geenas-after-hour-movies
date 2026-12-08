<?php
declare(strict_types=1);
require __DIR__ . '/../config/database.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(404); exit('Booking not found.'); }
$stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$b = $stmt->fetch();
if (!$b) { http_response_code(404); exit('Booking not found.'); }
$snacks = json_decode($b['snacks_json'], true) ?: [];
$addons = json_decode($b['addons_json'], true) ?: [];
$snackCost = count($snacks) * 4;
$addonCost = count($addons) * 10;
$ticketUrl = rtrim((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . dirname(dirname($_SERVER['SCRIPT_NAME'])), '/') . '/ticket.php?token=' . urlencode($b['ticket_token']);
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow,noarchive"><title><?= htmlspecialchars($b['booking_reference']) ?> · Booking details</title><link rel="stylesheet" href="../assets/css/style.css"></head><body><header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">M</span> MOVIE DATE CLUB</a><a class="details-link" href="index.php">← All bookings</a></header><main class="shell narrow-shell"><section class="confirmation-card"><p class="eyebrow">BOOKING DETAILS</p><h1><?= htmlspecialchars($b['booking_reference']) ?></h1><div class="detail-list">
<div class="detail-row"><span>Movie selection</span><strong><?= htmlspecialchars($b['movie_title']) ?></strong></div>
<div class="detail-row"><span>Snacks</span><strong><?= $snacks ? htmlspecialchars(implode(', ', $snacks)) : 'None selected' ?></strong></div>
<div class="detail-row"><span>Add-ons</span><strong><?= $addons ? htmlspecialchars(implode(', ', $addons)) : 'None selected' ?></strong></div>
<div class="detail-row"><span>Coupon status</span><strong><?= $b['coupon_applied'] ? 'Claimed (+10 kisses)' : 'Not claimed' ?></strong></div>
<div class="detail-row"><span>Movie</span><strong>10 kisses</strong></div>
<div class="detail-row"><span>Snacks (<?= count($snacks) ?>)</span><strong><?= $snackCost ?> kisses</strong></div>
<div class="detail-row"><span>Add-ons (<?= count($addons) ?>)</span><strong><?= $addonCost ?> kisses</strong></div>
<?php if ($b['coupon_applied']): ?><div class="detail-row"><span>Special offer</span><strong>+10 kisses</strong></div><?php endif; ?>
<div class="detail-row total-row"><span>Total payment</span><strong><?= (int)$b['kiss_total'] ?> kisses</strong></div>
<div class="detail-row"><span>Exact submission date/time</span><strong><?= htmlspecialchars(date('l, j F Y \a\t g:i:s a', strtotime($b['created_at']))) ?></strong></div>
</div><div class="admin-qr"><div id="qrcode" data-url="<?= htmlspecialchars($ticketUrl, ENT_QUOTES) ?>"></div><div><strong>QR ticket</strong><p class="subcopy">Scan to open the public ticket view.</p><a class="details-link" href="<?= htmlspecialchars($ticketUrl, ENT_QUOTES) ?>" target="_blank" rel="noopener">Open ticket →</a></div></div></section></main><script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script><script>const q=document.getElementById('qrcode'); if(window.QRCode) new QRCode(q,{text:q.dataset.url,width:150,height:150}); else q.textContent='QR library unavailable';</script></body></html>