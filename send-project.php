<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
function reply(int $code, bool $ok): void {
    http_response_code($code);
    echo json_encode(['ok' => $ok]);
    exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') reply(405, false);
if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 20000) reply(413, false);
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$host = $_SERVER['HTTP_HOST'] ?? '';
if ($origin !== '' && parse_url($origin, PHP_URL_HOST) !== explode(':', $host)[0]) reply(403, false);
function field(string $key, int $limit): string {
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) reply(400, false);
    $value = trim($value);
    if (strlen($value) > $limit) reply(400, false);
    return $value;
}
if (field('website', 200) !== '') reply(400, false);
$name = field('name', 480);
$email = field('email', 254);
$telegram = field('telegram', 320);
$whatsapp = field('whatsapp', 160);
$channel = field('channel', 720);
$format = field('format', 20);
$platform = field('platform', 20);
$brief = field('brief', 18000);
if ($name === '' || $channel === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || preg_match('/[\r\n]/', $email) || !in_array($format, ['vertical','horizontal'], true)
    || !in_array($platform, ['instagram','youtube','tiktok','other'], true)) reply(400, false);
// Configure a verified sender on the hosting server.
$from = getenv('PROJECT_MAIL_FROM') ?: '';
if (!filter_var($from, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $from)) reply(503, false);
session_start();
if (isset($_SESSION['last_project_send']) && time() - (int)$_SESSION['last_project_send'] < 30) reply(429, false);
$body = "New editing project request\n\nName: $name\nEmail: $email\nTelegram: $telegram\nWhatsApp: $whatsapp\nChannel: $channel\nFormat: $format\nPlatform: $platform\n\nBrief:\n$brief\n";
$headers = "From: $from\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8\r\n";
if (!mail('mahmooddamghani@gmail.com', 'New editing project request', $body, $headers)) reply(503, false);
$_SESSION['last_project_send'] = time();
reply(200, true);
