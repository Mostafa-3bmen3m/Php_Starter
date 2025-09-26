<?php 

function createDataSelections ($yearsStart , $yearsEnd) {
    echo "<select name=year>";
    for ($year=$yearsStart; $year <= $yearsEnd; $year++) { 
        echo "<option value=$year>$year</option>";
    }
    echo "</select>";

    echo "<select name=months>";
    for ($month=1; $month <= 12; $month++) { 
        echo "<option value=$month>$month</option>";
    }
    echo "</select>";

    echo "<select name=days>";
    for ($day=1; $day <= 30; $day++) { 
        echo "<option value=$day>$day</option>";
    }
    echo "</select>";
}

createDataSelections(1970 , 2025);

?>