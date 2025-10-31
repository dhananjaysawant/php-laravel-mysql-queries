<?php
require 'db_connection.php';

// Select all employees
$stmt = $pdo->query('SELECT id, name, department FROM employees');
while ($row = $stmt->fetch()) {
    echo $row['id'] . ' | ' . $row['name'] . ' | ' . $row['department'] . PHP_EOL;
}
