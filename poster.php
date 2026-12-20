<?php
/**
 * Streams DB-stored base64 image payloads as binary HTTP responses with strong browser caching,
 * local /tmp disk caching (zero MySQL queries after first fetch), and optional thumbnail resizing.
 */
$type = $_GET['type'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$ver = isset($_GET['v']) ? preg_replace('/[^0-9]/', '', (string)$_GET['v']) : '0';
$isThumb = isset($_GET['thumb']) && $_GET['thumb'] === '1';

if ($id <= 0 || !in_array($type, ['event', 'gallery', 'partner', 'internship', 'workshop', 'tuition_topic', 'tut_qr', 'reg_qr'], true)) {
    http_response_code(400);
    exit;
}

$acceptWebp = strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'image/webp') !== false && function_exists('imagewebp');
$isTrimPartner = ($type === 'partner') && isset($_GET['trim']);
$modeKey = $isThumb ? ($acceptWebp ? 'thumb_v2_webp' : 'thumb_v2_jpg') : ($isTrimPartner ? 'partner_trim_v2' : 'full');

$cacheDir = sys_get_temp_dir() . '/rtx_poster_cache';
$cacheBase = $cacheDir . '/' . $type . '_' . $id . '_' . ($ver !== '' ? $ver : '0') . '_' . $modeKey;
$cacheDataFile = $cacheBase . '.bin';
$cacheMetaFile = $cacheBase . '.meta';

function serveCachedPoster(string $binary, string $mime, string $etag): void
{
    header('Content-Type: ' . $mime);
    header('Cache-Control: public, max-age=2592000');
    header('ETag: ' . $etag);
    header('Vary: Accept');
    header('X-Content-Type-Options: nosniff');

    $ifNoneMatch = $_SERVER['HTTP_IF_NONE_MATCH'] ?? '';
    if ($ifNoneMatch !== '' && trim($ifNoneMatch) === $etag) {
        http_response_code(304);
        exit;
    }

    header('Content-Length: ' . strlen($binary));
    echo $binary;
    exit;
}

// Fast path: serve from /tmp disk cache without connecting to MySQL
if (is_file($cacheDataFile) && is_file($cacheMetaFile)) {
    $metaRaw = @file_get_contents($cacheMetaFile);
    $binary = @file_get_contents($cacheDataFile);
    if ($metaRaw !== false && $binary !== false && $binary !== '') {
        $meta = json_decode($metaRaw, true);
        if (is_array($meta) && !empty($meta['mime']) && !empty($meta['etag'])) {
            serveCachedPoster($binary, $meta['mime'], $meta['etag']);
        }
    }
}

$pdo = include __DIR__ . '/db.php';

try {
    if ($type === 'event') {
        $stmt = $pdo->prepare('SELECT poster_data FROM upcoming_events WHERE id = ? LIMIT 1');
    } elseif ($type === 'internship') {
        $stmt = $pdo->prepare('SELECT poster_data FROM internships WHERE id = ? LIMIT 1');
    } elseif ($type === 'workshop') {
        $stmt = $pdo->prepare('SELECT poster_data FROM workshops WHERE id = ? LIMIT 1');
    } elseif ($type === 'tuition_topic') {
        $stmt = $pdo->prepare('SELECT poster_data FROM tut_topics WHERE id = ? LIMIT 1');
    } elseif ($type === 'tut_qr') {
        $stmt = $pdo->prepare("SELECT setting_value FROM tut_settings WHERE setting_key = 'qr_image_data' LIMIT 1");
    } elseif ($type === 'reg_qr') {
        $stmt = $pdo->prepare("SELECT setting_value FROM reg_settings WHERE setting_key = 'qr_image_data' LIMIT 1");
    } elseif ($type === 'partner') {
        $stmt = $pdo->prepare('SELECT image_data FROM partner_logos WHERE id = ? LIMIT 1');
    } else {
        $stmt = $pdo->prepare('SELECT image_data FROM gallery_photos WHERE id = ? LIMIT 1');
    }
    if ($type === 'tut_qr' || $type === 'reg_qr') {
        $stmt->execute();
    } else {
        $stmt->execute([$id]);
    }
    $dataUri = $stmt->fetchColumn();
    if (!$dataUri && $type === 'internship') {
        $fb = $pdo->prepare('SELECT poster_data FROM upcoming_events WHERE register_link = ? AND poster_data IS NOT NULL LIMIT 1');
        $fb->execute(['internship_register.php?intern_id=' . $id]);
        $dataUri = $fb->fetchColumn();
    }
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
if ($mime === 'image/jpg') {
    $mime = 'image/jpeg';
}
$allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
if (!in_array($mime, $allowedMimes, true)) {
    http_response_code(415);
    exit;
}

$binary = base64_decode($matches[2], true);
if ($binary === false || $binary === '') {
    http_response_code(404);
    exit;
}

// Auto-trim outer whitespace/transparent padding on partner logos so all logos scale to the same visual size
if ($type === 'partner' && $mime !== 'image/gif' && function_exists('imagecreatefromstring')) {
    require_once __DIR__ . '/includes/logo_trim.php';
    $img = @imagecreatefromstring($binary);
    if ($img !== false) {
        $trimmed = trimLogoGdResource($img);
        if ($trimmed !== false) {
            ob_start();
            $outMime = $mime;
            if ($mime === 'image/png' && function_exists('imagepng')) {
                imagealphablending($trimmed, false);
                imagesavealpha($trimmed, true);
                imagepng($trimmed, null, 6);
                $outMime = 'image/png';
            } elseif ($mime === 'image/webp' && function_exists('imagewebp')) {
                imagewebp($trimmed, null, 88);
                $outMime = 'image/webp';
            } elseif (function_exists('imagejpeg')) {
                imagejpeg($trimmed, null, 88);
                $outMime = 'image/jpeg';
            }
            $trimmedBytes = ob_get_clean();
            imagedestroy($trimmed);
            if ($trimmedBytes !== false && strlen($trimmedBytes) > 0) {
                $binary = $trimmedBytes;
                $mime = $outMime;
            }
        }
    }
}

// Optimize card thumbnails for fast mobile loading (max 600px width, WebP/JPEG 75)
if ($isThumb && $mime !== 'image/gif' && function_exists('imagecreatefromstring')) {
    $img = @imagecreatefromstring($binary);
    if ($img !== false) {
        $w = imagesx($img);
        $h = imagesy($img);
        $maxW = 600;
        if ($w > $maxW) {
            $nw = $maxW;
            $nh = max(1, (int)round($h * ($maxW / $w)));
            $resized = imagecreatetruecolor($nw, $nh);
            $white = imagecolorallocate($resized, 255, 255, 255);
            imagefill($resized, 0, 0, $white);
            imagecopyresampled($resized, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
            imagedestroy($img);
            $img = $resized;
        }
        ob_start();
        $outMime = $mime;
        if ($acceptWebp) {
            imagewebp($img, null, 75);
            $outMime = 'image/webp';
        } elseif (function_exists('imagejpeg')) {
            imagejpeg($img, null, 75);
            $outMime = 'image/jpeg';
        }
        $optimized = ob_get_clean();
        imagedestroy($img);
        if ($optimized !== false && strlen($optimized) > 0 && strlen($optimized) < strlen($binary)) {
            $binary = $optimized;
            $mime = $outMime;
        }
    }
}

$etag = '"' . $type . '-' . $id . '-' . $modeKey . '-' . md5($binary) . '"';

if (!is_dir($cacheDir)) {
    @mkdir($cacheDir, 0755, true);
}
@file_put_contents($cacheDataFile, $binary, LOCK_EX);
@file_put_contents($cacheMetaFile, json_encode(['mime' => $mime, 'etag' => $etag]), LOCK_EX);

serveCachedPoster($binary, $mime, $etag);
