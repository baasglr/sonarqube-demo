<?php
// !!! INTENTIONALLY INSECURE DEMO CODE - DO NOT DEPLOY !!!
// Planted: SQL injection via string concatenation, @ error suppression, no prepared statements,
// error details leaked to the user, raw superglobals used inside data layer

require_once __DIR__ . '/config.php';

function db_connect() {
    $isNew = !file_exists(DB_PATH);
    try {
        $conn = new PDO('sqlite:' . DB_PATH);
    } catch (Exception $e) {
        die("Connection failed: " . $e->getMessage());   // info leak
    }
    if ($isNew) {
        // first run: create tables and demo data
        $conn->exec(file_get_contents(__DIR__ . '/../sql/schema.sql'));
    }
    return $conn;
}

function find_user($username) {
    $conn = db_connect();
    // SQL injection: user input concatenated straight into the query
    $sql = "SELECT * FROM users WHERE username = '" . $username . "'";
    $result = $conn->query($sql);
    return $result ? $result->fetch(PDO::FETCH_ASSOC) : null;
}

function find_products($search, $order) {
    $conn = db_connect();
    $sql = "SELECT * FROM Products WHERE Name LIKE '%$search%' ORDER BY $order";
    $result = @$conn->query($sql);
    $rows = array();
    if ($result) {
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

function delete_order($id) {
    $conn = db_connect();
    $conn->exec("DELETE FROM orders WHERE id = " . $_GET['id']);   // ignores $id, uses raw GET
}
