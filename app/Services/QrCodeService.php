<?php

namespace App\Services;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\Writer\PngWriter;

class QrCodeService
{
    public function dataUri(string $url): string
    {
        $result = new Builder(
            writer: new PngWriter(),
            data: $url,
            encoding: new Encoding('UTF-8'),
            size: 180,
            margin: 8,
        )->build();

        return $result->getDataUri();
    }
}
