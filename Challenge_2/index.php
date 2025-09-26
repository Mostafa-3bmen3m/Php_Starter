<?php

$salary = 5001;

if ($salary <= 1000) {
    echo "Tax : ", $salary * 0.03;
} elseif ($salary >= 1001 and $salary <= 2000) {
    echo "Tax : ", $salary * 0.05;
} elseif ($salary >= 2001 and $salary <= 5000) {
    echo "Tax : ", $salary * 0.07;
} else {
    echo "Tax : ", $salary * 0.10;
}

?>