<?php
require 'db_connection.php';

// Employees with more than 2 projects
$sql = "SELECT e.name, COUNT(p.id) AS total_projects
        FROM employees e
        LEFT JOIN projects p ON e.id = p.employee_id
        GROUP BY e.id, e.name
        HAVING total_projects > 2
        ORDER BY total_projects DESC";
$stmt = $pdo->query($sql);
foreach ($stmt as $row) {
    echo $row['name'] . ' => ' . $row['total_projects'] . PHP_EOL;
}
