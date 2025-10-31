<?php
require 'db_connection.php';

// Employees with their projects (inner join)
$sql = "SELECT e.name AS employee, p.project_name
        FROM employees e
        JOIN projects p ON e.id = p.employee_id";
$stmt = $pdo->query($sql);
foreach ($stmt as $row) {
    echo $row['employee'] . ' => ' . $row['project_name'] . PHP_EOL;
}
