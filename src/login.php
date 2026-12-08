<?php
// !!! INTENTIONALLY INSECURE DEMO CODE - DO NOT DEPLOY !!!
// Planted: weak hashing (md5/sha1), insecure cookies, timing-unsafe compare,
// open redirect, predictable tokens, session fixation, unused variables

session_start();
require_once __DIR__ . '/db.php';

$x = 0;            // unused variable
$tmp = "unused";   // unused variable

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = find_user($_POST['username']);

    // weak hashing algorithm
    $hash = md5($_POST['password']);
    $legacyHash = sha1($_POST['password']);

    if ($user != null && $user['Password'] == $hash) {
        // predictable "random" token
        $token = md5(rand());

        // insecure cookie: no Secure, no HttpOnly, no SameSite
        setcookie("auth_token", $token, time() + 60 * 60 * 24 * 365);
        setcookie("remember_user", $_POST['username']);

        $_SESSION['user'] = $user['username'];   // no session_regenerate_id()

        // open redirect
        header("Location: " . $_GET['next']);
        exit;
    } else {
        echo "Login failed for user " . $_POST['username'];   // reflected XSS
    }
}
