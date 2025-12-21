<?php
// 共有シークレット（Vercelの環境変数で設定）
$secret = getenv('NFC_ATTENDANCE_SECRET');
// Teams Incoming Webhook URL（同じく環境変数）
$teamsWebhook = getenv('TEAMS_INCOMING_WEBHOOK');

// POSTされたJSONを取得
$input = file_get_contents('php://input');
$data  = json_decode($input, true) ?: [];

// 簡易認証
if (($data['secret'] ?? '') !== $secret) {
  http_response_code(401);
  echo 'unauthorized';
  exit;
}

// 値を取得
// $user = $data['user'] ?? 'unknown';
// $type = $data['type'] ?? 'checkin';
// $ts   = $data['ts']   ?? date('c');

// Teamsに送る文面
// $message = sprintf(
//   "【勤怠】%s：%s\n時刻：%s",
//   $user,
//   $type === 'checkout' ? '退勤' : '出勤',
//   $ts
// );

$message = 'テスト';

// Teams WebhookへPOST
$payload = json_encode(['text' => $message], JSON_UNESCAPED_UNICODE);

$ch = curl_init($teamsWebhook);
curl_setopt_array($ch, [
  CURLOPT_POST => true,
  CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
  CURLOPT_POSTFIELDS => $payload,
  CURLOPT_RETURNTRANSFER => true,
]);

curl_exec($ch);
curl_close($ch);

echo 'ok';
