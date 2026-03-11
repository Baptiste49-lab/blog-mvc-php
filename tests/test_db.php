<?php
// http://localhost/blog/tests/test_db.php

require_once '../config/database.php';

echo "<h2>TESTING THE CONNECTION TO THE DATABASE</h2>";

$db = new Database();
$conn = $db->getConnection();

if ($conn) {
    echo "<p style='color:green;'>SUCCESS : The connection to the database is working perfectly !</p>";
} else {
    echo "<p style='color:red;'>FAILURE : Unable to connect to the database !</p>";
}
?>