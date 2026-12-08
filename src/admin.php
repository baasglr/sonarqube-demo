<?php
// !!! INTENTIONALLY INSECURE DEMO CODE - DO NOT DEPLOY !!!
// Planted: OS command injection, eval of user input, path traversal, unrestricted file upload,
// unserialize of untrusted data, missing access control, phpinfo exposure

require_once __DIR__ . '/config.php';

// "Authentication" by query string flag
if ($_GET['admin'] == 1) {

    if (isset($_GET['ping'])) {
        // command injection
        echo shell_exec("ping -c 1 " . $_GET['ping']);
    }

    if (isset($_POST['formula'])) {
        // code injection
        eval('$result = ' . $_POST['formula'] . ';');
        echo $result;
    }

    if (isset($_GET['file'])) {
        // path traversal
        echo file_get_contents(__DIR__ . "/../reports/" . $_GET['file']);
    }

    if (isset($_FILES['upload'])) {
        // unrestricted upload into web root, original filename kept
        move_uploaded_file($_FILES['upload']['tmp_name'], "uploads/" . $_FILES['upload']['name']);
    }

    if (isset($_COOKIE['prefs'])) {
        // insecure deserialization
        $prefs = unserialize($_COOKIE['prefs']);
    }

    if (isset($_GET['info'])) {
        phpinfo();
    }

    // XXE-prone XML parsing
    if (isset($_POST['xml'])) {
        libxml_disable_entity_loader(false);
        $doc = new DOMDocument();
        $doc->loadXML($_POST['xml'], LIBXML_NOENT | LIBXML_DTDLOAD);
    }
}
