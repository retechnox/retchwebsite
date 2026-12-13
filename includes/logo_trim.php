<?php
/**
 * Crops outer transparent or near-white margin pixels around a GD logo image
 * so every uploaded logo fills its display box uniformly.
 */
function trimLogoGdResource($srcImg)
{
    if (!$srcImg) {
        return $srcImg;
    }

    $w = imagesx($srcImg);
    $h = imagesy($srcImg);
    if ($w < 10 || $h < 10) {
        return $srcImg;
    }

    if (function_exists('imageistruecolor') && !imageistruecolor($srcImg) && function_exists('imagepalettetotruecolor')) {
        imagepalettetotruecolor($srcImg);
    }

    $corners = [
        imagecolorat($srcImg, 0, 0),
        imagecolorat($srcImg, $w - 1, 0),
        imagecolorat($srcImg, 0, $h - 1),
        imagecolorat($srcImg, $w - 1, $h - 1),
    ];

    $transparentCorners = 0;
    $whiteCorners = 0;
    foreach ($corners as $c) {
        $a = ($c >> 24) & 0x7F;
        $r = ($c >> 16) & 0xFF;
        $g = ($c >> 8) & 0xFF;
        $b = $c & 0xFF;
        if ($a >= 110) {
            $transparentCorners++;
        } elseif ($r >= 240 && $g >= 240 && $b >= 240) {
            $whiteCorners++;
        }
    }

    if ($transparentCorners === 0 && $whiteCorners === 0) {
        return $srcImg;
    }

    $trimTransparent = ($transparentCorners >= $whiteCorners);
    $minX = $w;
    $minY = $h;
    $maxX = -1;
    $maxY = -1;

    for ($y = 0; $y < $h; $y++) {
        for ($x = 0; $x < $w; $x++) {
            $c = imagecolorat($srcImg, $x, $y);
            $a = ($c >> 24) & 0x7F;
            $r = ($c >> 16) & 0xFF;
            $g = ($c >> 8) & 0xFF;
            $b = $c & 0xFF;

            $isBg = $trimTransparent
                ? ($a >= 118)
                : ($a >= 118 || ($r >= 242 && $g >= 242 && $b >= 242));

            if (!$isBg) {
                if ($x < $minX) {
                    $minX = $x;
                }
                if ($y < $minY) {
                    $minY = $y;
                }
                if ($x > $maxX) {
                    $maxX = $x;
                }
                if ($y > $maxY) {
                    $maxY = $y;
                }
            }
        }
    }

    if ($maxX < $minX || $maxY < $minY) {
        return $srcImg;
    }

    $cropW = ($maxX - $minX) + 1;
    $cropH = ($maxY - $minY) + 1;
    if ($cropW < 8 || $cropH < 8 || ($cropW >= $w - 2 && $cropH >= $h - 2)) {
        return $srcImg;
    }

    $cropped = imagecreatetruecolor($cropW, $cropH);
    imagealphablending($cropped, false);
    imagesavealpha($cropped, true);
    $trans = imagecolorallocatealpha($cropped, 0, 0, 0, 127);
    imagefilledrectangle($cropped, 0, 0, $cropW, $cropH, $trans);
    imagecopy($cropped, $srcImg, 0, 0, $minX, $minY, $cropW, $cropH);
    imagedestroy($srcImg);

    return $cropped;
}
