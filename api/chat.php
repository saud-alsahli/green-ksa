<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json; charset=utf-8');

$in = json_decode(file_get_contents('php://input'), true) ?: [];
if (!csrf_ok($in['csrf'] ?? null)) { http_response_code(403); echo json_encode(['error' => 'Invalid token']); exit; }
$msg = trim((string)($in['message'] ?? ''));
if ($msg === '' || mb_strlen($msg) > 300) { http_response_code(422); echo json_encode(['error' => 'Message must be 1–300 characters.']); exit; }

[$reply, $topic, $conf] = chatbot_reply($msg);
$u = current_user();
db()->prepare('INSERT INTO chat_messages (user_id, user_message, bot_reply, matched_topic, confidence) VALUES (?,?,?,?,?)')
    ->execute([$u['id'] ?? null, $msg, $reply, $topic, min(9.99, $conf)]);
echo json_encode(['reply' => $reply, 'topic' => $topic, 'confidence' => $conf], JSON_UNESCAPED_UNICODE);
