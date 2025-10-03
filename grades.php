<?php
$grade = 85; // change this value to test

if ($grade >= 90 && $grade <= 100) {
    echo "Grade: A";
} elseif ($grade >= 80 && $grade <= 89) {
    echo "Grade: B";
} elseif ($grade >= 70 && $grade <= 79) {
    echo "Grade: C";
} else {
    echo "Grade: Fail";
}
?>
