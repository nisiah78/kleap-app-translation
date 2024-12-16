<?php

declare(strict_types=1);

namespace App\Helper;

class DataHelper
{
    public static function isBase64Encoded(string $s): bool
    {
        if ((bool) preg_match('/^[a-zA-Z0-9\/\r\n+]*={0,2}$/', $s) === false) {
            return false;
        }
        $decoded = base64_decode($s, true);
        if ($decoded === false) {
            return false;
        }
        $encoding = mb_detect_encoding($decoded, null, true);
        if (! in_array($encoding, ['UTF-8', 'ASCII'], true)) {
            return false;
        }
        return base64_encode($decoded) === $s;
    }
}
