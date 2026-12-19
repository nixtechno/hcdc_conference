<?php

namespace App\Services;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;

/**
 * Draws a QR code as an HTML table of coloured cells. Email clients such as Gmail don't show SVG
 * or data-URI images, but every client renders table cells, so this shows the QR code inline
 * without attachments or a hosted image.
 */
class QrHtml
{
    public static function table(string $text, int $module = 7, string $dark = '#0d1f19', string $light = '#ffffff', int $quiet = 3): string
    {
        $matrix = Encoder::encode($text, ErrorCorrectionLevel::M(), 'UTF-8')->getMatrix();
        $size = $matrix->getWidth();
        $total = $size + 2 * $quiet;
        $px = $total * $module;

        $rows = '';
        for ($y = -$quiet; $y < $size + $quiet; $y++) {
            $cells = '';
            $run = 0;
            $runDark = null;
            for ($x = -$quiet; $x <= $size + $quiet; $x++) {
                $isDark = $x < $size + $quiet
                    && $x >= 0 && $y >= 0 && $x < $size && $y < $size
                    && $matrix->get($x, $y) === 1;
                $end = $x === $size + $quiet;
                if (! $end && ($runDark === null || $runDark === $isDark)) {
                    $runDark = $isDark;
                    $run++;
                    continue;
                }
                $color = $runDark ? $dark : $light;
                $span = $run > 1 ? ' colspan="'.$run.'"' : '';
                $cells .= '<td'.$span.' width="'.($run * $module).'" height="'.$module.'" bgcolor="'.$color.'" style="background:'.$color.';width:'.($run * $module).'px;height:'.$module.'px;line-height:'.$module.'px;font-size:0;padding:0"></td>';
                $runDark = $isDark;
                $run = 1;
            }
            $rows .= '<tr>'.$cells.'</tr>';
        }

        return '<table role="img" aria-label="QR code '.e($text).'" cellpadding="0" cellspacing="0" border="0" width="'.$px.'" style="border-collapse:collapse;width:'.$px.'px;table-layout:fixed;margin:0 auto">'.$rows.'</table>';
    }

    /**
     * The same QR code as a PNG data URI, drawn with GD, for PDFs (dompdf can't lay out the table
     * version reliably).
     */
    public static function pngDataUri(string $text, int $module = 12, int $quiet = 3): string
    {
        $matrix = Encoder::encode($text, ErrorCorrectionLevel::M(), 'UTF-8')->getMatrix();
        $size = $matrix->getWidth();
        $px = ($size + 2 * $quiet) * $module;

        $image = imagecreatetruecolor($px, $px);
        imagefill($image, 0, 0, imagecolorallocate($image, 255, 255, 255));
        $dark = imagecolorallocate($image, 13, 31, 25);
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                if ($matrix->get($x, $y) === 1) {
                    $left = ($x + $quiet) * $module;
                    $top = ($y + $quiet) * $module;
                    imagefilledrectangle($image, $left, $top, $left + $module - 1, $top + $module - 1, $dark);
                }
            }
        }

        ob_start();
        imagepng($image);
        $png = ob_get_clean();
        imagedestroy($image);

        return 'data:image/png;base64,'.base64_encode($png);
    }
}
