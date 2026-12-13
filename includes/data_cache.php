<?php
/**
 * Lightweight local /tmp JSON cache for public read-heavy queries.
 * Eliminates remote MySQL connection + query latency on normal visitor clicks.
 */

function rtxCacheDir(): string
{
    $dir = sys_get_temp_dir() . '/rtx_data_cache';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    return $dir;
}

function rtxCachePath(string $key): string
{
    $safe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $key);
    return rtxCacheDir() . '/' . $safe . '.json';
}

function rtxCacheGet(string $key, int $ttlSeconds = 120): ?array
{
    $path = rtxCachePath($key);
    if (!is_file($path)) {
        return null;
    }
    $mtime = @filemtime($path);
    if ($mtime === false || (time() - $mtime) > $ttlSeconds) {
        return null;
    }
    $raw = @file_get_contents($path);
    if ($raw === false || $raw === '') {
        return null;
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : null;
}

function rtxCacheSet(string $key, array $data): void
{
    $path = rtxCachePath($key);
    $encoded = json_encode($data, JSON_UNESCAPED_UNICODE);
    if ($encoded !== false) {
        @file_put_contents($path, $encoded, LOCK_EX);
    }
}

function rtxCacheInvalidate(string ...$keys): void
{
    foreach ($keys as $key) {
        $path = rtxCachePath($key);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
