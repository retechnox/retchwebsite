<?php
/**
 * Streams DB-stored base64 image payloads as binary HTTP responses with strong browser caching.
 * Eliminates multi-megabyte inline data-URI blobs from HTML responses.
 */
$type = $_GET['type'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0 || !in_array($type, ['event', 'gallery'], true)) {
    http_response_code(400);
    exit;
}

$pdo = include __DIR__ . '/db.php';

try {
    if ($type === 'event') {
        $stmt = $pdo->prepare('SELECT poster_data FROM upcoming_events WHERE id = ? LIMIT 1');
    } else {
        $stmt = $pdo->prepare('SELECT image_data FROM gallery_photos WHERE id = ? LIMIT 1');
    }
    $stmt->execute([$id]);
    $dataUri = $stmt->fetchColumn();
} catch (PDOException $e) {
    http_response_code(404);
    exit;
}

if (!$dataUri || strpos($dataUri, 'data:image/') !== 0) {
    http_response_code(404);
    exit;
}

if (!preg_match('#^data:(image/[a-zA-Z0-9.+-]+);base64,(.+)$#s', $dataUri, $matches)) {
    http_response_code(404);
    exit;
}

$mime = strtolower($matches[1]);
$allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'];
if (!in_array($mime, $allowedMimes, true)) {
    http_response_code(415);
    exit;
}

$binary = base64_decode($matches[2], true);
if ($binary === false || $binary === '') {
    http_response_code(404);
    exit;
}

$etag = '"' . $type . '-' . $id . '-' . md5($binary) . '"';
header('Content-Type: ' . ($mime === 'image/jpg' ? 'image/jpeg' : $mime));
header('Cache-Control: public, max-age=2592000');
header('ETag: ' . $etag);
header('X-Content-Type-Options: nosniff');

$ifNoneMatch = $_SERVER['HTTP_IF_NONE_MATCH'] ?? '';
if ($ifNoneMatch !== '' && trim($ifNoneMatch) === $etag) {
    http_response_code(304);
    exit;
}

header('Content-Length: ' . strlen($binary));
echo $binary;
