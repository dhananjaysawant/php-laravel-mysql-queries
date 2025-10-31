<?php
require 'db_connection.php';

// Employees earning above average salary
$sql = 'SELECT * FROM employees WHERE salary > (SELECT AVG(salary) FROM employees)';
$stmt = $pdo->query($sql);
foreach ($stmt as $row) {
    echo $row['name'] . ' - ' . $row['salary'] . PHP_EOL;
}
