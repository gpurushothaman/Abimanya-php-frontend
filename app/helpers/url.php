
<?php
require_once dirname(__DIR__, 2) . '/app/config/env.php';
$basePath = getenv('APP_BASE_PATH');
$encryptKey = getenv('APP_URL_ENCRYPT_KEY');

// if ($basePath === false) {
//     $basePath = '/abimanyaphp';
// }

define('BASE_PATH', rtrim($basePath, '/'));
define('ENCRYPT_KEY', rtrim($encryptKey, '/'));


function url(string $path = ''): string
{
    $base = rtrim(BASE_PATH, '/');

    return $base . '/' . ltrim($path, '/');
}


function assets(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}


function source(string $path = ''): string
{
    return url('source/' . ltrim($path, '/'));
}


function main(string $path = ''): string
{
    return url('main/' . ltrim($path, '/'));
}

function encryptData($data)
{
    $key = hash('sha256', ENCRYPT_KEY, true);
    $iv = random_bytes(12);

    $json = json_encode($data);

    if ($json === false) {
        return false;
    }

    $encrypted = openssl_encrypt(
        $json,
        'aes-256-gcm',
        $key,
        OPENSSL_RAW_DATA,
        $iv,
        $tag
    );

    if ($encrypted === false) {
        return false;
    }

    // Combine IV + TAG + ENCRYPTED DATA
    $combined = $iv . $tag . $encrypted;

    // URL-safe Base64
    return rtrim(strtr(base64_encode($combined), '+/', '-_'), '=');
}

function decryptData($encryptedData)
{
    if (!is_string($encryptedData) || $encryptedData === '') {
        return false;
    }

    $key = hash('sha256', ENCRYPT_KEY, true);

    // Restore standard Base64
    $base64 = strtr($encryptedData, '-_', '+/');

    $base64 .= str_repeat('=', (4 - strlen($base64) % 4) % 4);

    $decoded = base64_decode($base64, true);

    if ($decoded === false || strlen($decoded) < 29) {
        return false;
    }

    $iv = substr($decoded, 0, 12);
    $tag = substr($decoded, 12, 16);
    $encrypted = substr($decoded, 28);

    $decrypted = openssl_decrypt(
        $encrypted,
        'aes-256-gcm',
        $key,
        OPENSSL_RAW_DATA,
        $iv,
        $tag
    );

    if ($decrypted === false) {
        return false;
    }

    return json_decode($decrypted, true);
}
