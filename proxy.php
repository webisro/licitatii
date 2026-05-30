<?php
// SSL Bypass Mirror Proxy v8
$uri = $_SERVER['REQUEST_URI'];
$uri = ltrim($uri, '/');

if (empty($uri) || $uri === 'packages.json') {
    $uri = 'https://repo.packagist.org/packages.json';
} elseif (preg_match('/^https?:\/\//', $uri)) {
    // Absolute
} elseif (strpos($uri, 'api/') === 0) {
    $uri = 'https://packagist.org/' . $uri;
} else {
    $uri = 'https://repo.packagist.org/' . $uri;
}

file_put_contents('proxy.log', "[" . date('Y-m-d H:i:s') . "] " . $_SERVER['REQUEST_METHOD'] . " $uri\n", FILE_APPEND);

$ch = curl_init($uri);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
if (defined('CURLSSLOPT_NO_REVOKE')) {
    curl_setopt($ch, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NO_REVOKE);
}

// ALWAYS PROVIDE A USER AGENT FOR GITHUB
curl_setopt($ch, CURLOPT_USERAGENT, 'Composer/2.7.2 (PHP 8.4.16; Windows NT 10.0; x64)');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, file_get_contents('php://input'));
}

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);

if (curl_errno($ch)) {
    $err = curl_error($ch);
    file_put_contents('proxy.log', "  Error: $err\n", FILE_APPEND);
    header("HTTP/1.1 500 Proxy Error");
    echo json_encode(["error" => $err]);
    die();
}
curl_close($ch);

file_put_contents('proxy.log', "  Response: $httpCode, $contentType (" . strlen($response) . " bytes)\n", FILE_APPEND);

// Replace HTTPS with HTTP for metadata
if (strpos($contentType, 'json') !== false) {
    $response = str_replace('https://repo.packagist.org', 'http://localhost:8080', $response);
    $response = str_replace('https://packagist.org', 'http://localhost:8080', $response);
    $response = str_replace('https://api.github.com', 'http://localhost:8080/https://api.github.com', $response);
    $response = str_replace('https://github.com', 'http://localhost:8080/https://github.com', $response);
}

header("Content-Type: $contentType");
echo $response;
