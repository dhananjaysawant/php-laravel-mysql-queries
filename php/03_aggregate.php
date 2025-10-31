<?php
require 'db_connection.php';

// Count employees per department
$sql = 'SELECT department, COUNT(*) AS total FROM employees GROUP BY department';
$stmt = $pdo->query($sql);
foreach ($stmt as $row) {
    echo $row['department'] . ': ' . $row['total'] . PHP_EOL;
}
