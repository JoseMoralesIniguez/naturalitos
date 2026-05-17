<?php
require 'core/Database.php';
$conn = Database::getConnection();
$res = $conn->query('SELECT * FROM orders')->fetchAll(PDO::FETCH_ASSOC);
print_r($res);
