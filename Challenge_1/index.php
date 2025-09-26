<?php 

$score = 84;

if ($score > 100 or $score < 0) {
    echo "Invalid Score";
}
elseif ($score >= 85) {
    echo "Excellent";
}
elseif ($score >= 75 and $score <= 84) {
    echo "Very good";
}
elseif ($score >= 65 and $score <= 74) {
    echo "Good";
}
elseif ($score >= 50 and $score <= 64) {
    echo "Pass";
}
else {
    echo "Failed";
}
?>