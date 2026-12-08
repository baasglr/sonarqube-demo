<?php
// !!! INTENTIONALLY INSECURE DEMO CODE - DO NOT DEPLOY !!!
// Planted: hardcoded credentials, secrets in source, debug mode, global variables, == comparisons

// Safety net for the demo: refuse anything that is not a local request.
// (This guard is the only "good" code in the project.)
if (PHP_SAPI !== 'cli' && !in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Demo only runs on localhost.');
}

define('DB_PATH', __DIR__ . '/../data/demo.sqlite');
define('DB_ENCRYPTION_KEY', 'SuperSecret123!');       // hardcoded key
define('SMTP_PASSWORD', 'P@ssw0rd2024');             // hardcoded password

$API_KEY = "sk_live_DEMO0000000000000000000000";   // fake key, but looks like a secret
$aws_secret_access_key = "wJalrXUtnFEMI/K7MDENG/bPxRfiCYDEMOKEYONLY";
$JWT_SECRET = "changeme";

$password = "admin";  // another hardcoded credential

ini_set('display_errors', 1);   // leaks stack traces
error_reporting(E_ALL);

$GLOBALS['debug'] = true;
$Unused_Config_Value = 42;

function GetConfig($Key) {
    global $API_KEY, $JWT_SECRET;
    if ($Key == "api") return $API_KEY;
    if ($Key == "jwt") return $JWT_SECRET;
    if ($Key == "smtp") return SMTP_PASSWORD;
    return null;
}
