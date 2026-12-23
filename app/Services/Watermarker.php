<?php

namespace App\Services;

class Watermarker
{
    public function apply(string $imagePath, string $userName, int $userId): string
    {
        $data = @file_get_contents($imagePath);
        if ($data === false) return '';

        $img = @imagecreatefromstring($data);
        if (!$img) return $data;

        $w = imagesx($img);
        $h = imagesy($img);

        $white = imagecolorallocatealpha($img, 255, 255, 255, 100);
        $gray  = imagecolorallocatealpha($img, 200, 200, 200, 100);

        $text = "{$userName} · ID {$userId}";
        $font = 4;

        // Always-available fallback: GD built-in small font
        for ($y = 60; $y < $h; $y += 300) {
            for ($x = 40; $x < $w; $x += 380) {
                imagestring($img, $font, $x, $y, $text, $white);
            }
        }

        // Bundled TTF (readable, diagonal)
        $fontCandidates = [
            resource_path('fonts/DejaVuSans-Bold.ttf'),
            base_path('resources/fonts/DejaVuSans-Bold.ttf'),
            '/usr/share/fonts/dejavu/DejaVuSans-Bold.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
            '/usr/share/fonts/truetype/freefont/FreeSansBold.ttf',
            '/usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf',
        ];

        $ttf = null;
        foreach ($fontCandidates as $candidate) {
            if (is_file($candidate)) {
                $ttf = $candidate;
                break;
            }
        }

        if ($ttf) {
            $fontSize = 28;
            $angle = -30;
            $label = "{$userName} (ID: {$userId})";

            for ($cy = 200; $cy < $h; $cy += 500) {
                for ($cx = 200; $cx < $w; $cx += 700) {
                    @imagettftext($img, $fontSize, $angle, $cx, $cy, $gray, $ttf, $label);
                }
            }
        }

        ob_start();
        imagejpeg($img, null, 80);
        $out = ob_get_clean();
        imagedestroy($img);
        return $out;
    }
}