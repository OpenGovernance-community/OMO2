<?php
declare(strict_types=1);

function commonQrPngDataUrl(string $contents): ?string
{
    if (!function_exists('imagepng')) return null;

    $matrix = (new TCPDF2DBarcode($contents, 'QRCODE,M'))->getBarcodeArray();
    $moduleSize = 5;
    $margin = 4;
    $width = ($matrix['num_cols'] + 2 * $margin) * $moduleSize;
    $height = ($matrix['num_rows'] + 2 * $margin) * $moduleSize;
    $image = imagecreate($width, $height);
    imagecolorallocate($image, 255, 255, 255);
    $black = imagecolorallocate($image, 0, 0, 0);
    foreach ($matrix['bcode'] as $row => $modules) {
        $y = ($row + $margin) * $moduleSize;
        foreach ($modules as $column => $dark) {
            if (!$dark) continue;
            $x = ($column + $margin) * $moduleSize;
            imagefilledrectangle($image, $x, $y, $x + $moduleSize - 1, $y + $moduleSize - 1, $black);
        }
    }
    ob_start();
    try {
        $png = imagepng($image) ? ob_get_contents() : false;
    } finally {
        ob_end_clean();
    }
    return is_string($png) ? 'data:image/png;base64,' . base64_encode($png) : null;
}
