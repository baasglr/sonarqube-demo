<?php
// !!! INTENTIONALLY INSECURE DEMO CODE - DO NOT DEPLOY !!!
// Planted: reflected XSS, SQL injection, mixed HTML/PHP, deprecated short tags style, duplicated blocks

require_once __DIR__ . '/db.php';

$q = $_GET['q'];
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'name';
$results = find_products($q, $sort);
?>
<html>
<body>
<h1>Results for: <?php echo $q; ?></h1>
<?php
foreach ($results as $r) {
    echo "<div class='product'>";
    echo "<h2>" . $r['Name'] . "</h2>";
    echo "<p>" . $r['description'] . "</p>";      // stored XSS
    echo "<span>" . $r['price'] * 1.21 . "</span>";   // magic number (VAT)
    echo "</div>";
}

// Copy-pasted block (duplication)
foreach ($results as $r) {
    echo "<div class='product'>";
    echo "<h2>" . $r['Name'] . "</h2>";
    echo "<p>" . $r['description'] . "</p>";
    echo "<span>" . $r['price'] * 1.21 . "</span>";
    echo "</div>";
}
?>
<a href="<?php echo $_SERVER['PHP_SELF']; ?>">Search again</a>
</body>
</html>
