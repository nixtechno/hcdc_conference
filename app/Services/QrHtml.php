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
}
