<?php

$arrayOfEmployees = [
    "Mostafa" => 1250,
    "Jack" => 1500,
    "Max" => 2000,
    "Jane" => 1000,
];

$highestEmployee = null;
$highestSalary = null;
$totalSalary = 0;
$employeeCount = 0;

foreach ($arrayOfEmployees as $employee => $salary) {
    $totalSalary += $salary;
    $employeeCount++;

    if ($highestSalary === null || $salary > $highestSalary) {
        $highestSalary = $salary;
        $highestEmployee = $employee;
    }
}

if ($highestEmployee !== null) {
    echo "Highest Paid Employee: $highestEmployee with salary :  $highestSalary " . "<br>";
}

if ($employeeCount > 0) {
    $averageSalary = $totalSalary / $employeeCount;
    echo "Average Salary : $" . round($averageSalary , 2) . "<br>";
}

?>