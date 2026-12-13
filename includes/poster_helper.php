<?php
/**
 * Shared persistent poster helper: converts uploaded images (including multi-MB phone uploads)
 * into compressed data URIs stored safely in MySQL MEDIUMTEXT so images survive Render deploys.
 */

function rtxBuildPersistentPosterDataUri(string $absPath): ?string
{
    if ($absPath === '' || !is_file($absPath)) {
        return null;
    }
    $info = @getimagesize($absPath);
    if ($info === false || empty($info['mime'])) {
        return null;
    }

    $size = @filesize($absPath);
    if ($size !== false && $size <= 900000) {
        $raw = @file_get_contents($absPath);
        if ($raw !== false) {
            return 'data:' . $info['mime'] . ';base64,' . base64_encode($raw);
        }
    }

    if (function_exists('imagecreatefromstring') && (function_exists('imagejpeg') || function_exists('imagepng'))) {
        $raw = @file_get_contents($absPath);
        $img = $raw !== false ? @imagecreatefromstring($raw) : false;
        if ($img !== false) {
            $w = imagesx($img);
            $h = imagesy($img);
            $maxDim = 1400;
            if ($w > $maxDim || $h > $maxDim) {
                $scale = min($maxDim / $w, $maxDim / $h);
                $nw = max(1, (int)round($w * $scale));
                $nh = max(1, (int)round($h * $scale));
                $resized = imagecreatetruecolor($nw, $nh);
                $white = imagecolorallocate($resized, 255, 255, 255);
                imagefill($resized, 0, 0, $white);
                imagecopyresampled($resized, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
                imagedestroy($img);
                $img = $resized;
            }
            ob_start();
            imagejpeg($img, null, 82);
            $compressed = ob_get_clean();
            imagedestroy($img);
            if ($compressed !== false && $compressed !== '') {
                return 'data:image/jpeg;base64,' . base64_encode($compressed);
            }
        }
    }

    $raw = @file_get_contents($absPath);
    if ($raw !== false && strlen($raw) <= 3500000) {
        return 'data:' . $info['mime'] . ';base64,' . base64_encode($raw);
    }
    return null;
}
