<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok'=>false,'message'=>'Method not allowed.']); exit; }
$input = json_decode(file_get_contents('php://input'), true) ?? [];
if (!hash_equals($_SESSION['csrf'] ?? '', (string)($input['csrf'] ?? '')) || !hash_equals($_SESSION['draft_token'] ?? '', (string)($input['draft_token'] ?? ''))) {
    http_response_code(403); echo json_encode(['ok'=>false,'message'=>'Please refresh the page and try again.']); exit;
}
$code = trim((string)($input['code'] ?? ''));
if ($code === '') { echo json_encode(['ok'=>false,'message'=>'Enter something first.']); exit; }
if (!empty($_SESSION['coupon_claimed'])) { echo json_encode(['ok'=>true,'claimed'=>true,'message'=>'Already claimed. This one is locked in.']); exit; }
$_SESSION['coupon_claimed'] = true;
$_SESSION['coupon_code'] = mb_substr($code, 0, 80);
echo json_encode(['ok'=>true,'claimed'=>true,'message'=>'Offer claimed! That is an extra 10 kisses. No take-backs.']);