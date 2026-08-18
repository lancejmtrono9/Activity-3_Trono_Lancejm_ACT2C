<?php

$averageGrade_Trono = 85.5;

$remarks_Trono = "";
$letterGrade_Trono = "";

if ($averageGrade_Trono >= 74.5) {
    $remarks_Trono = "Passed";
} else {
    $remarks_Trono = "Failed";
}

if ($averageGrade_Trono >= 90 && $averageGrade_Trono <= 100) {
    $letterGrade_Trono = "A";
} elseif ($averageGrade_Trono >= 80 && $averageGrade_Trono < 90) {
    $letterGrade_Trono = "B";
} elseif ($averageGrade_Trono >= 70 && $averageGrade_Trono < 80) {
    $letterGrade_Trono = "C";
} elseif ($averageGrade_Trono >= 60 && $averageGrade_Trono < 70) {
    $letterGrade_Trono = "D";
} elseif ($averageGrade_Trono >= 0 && $averageGrade_Trono < 60) {
    $letterGrade_Trono = "F";
} else {
    $letterGrade_Trono = "Invalid Grade";
}

echo "Average Grade: " . $averageGrade_Trono . "<br>";
echo "Remarks: " . $remarks_Trono . "<br>";
echo "Letter Grade: " . $letterGrade_Trono . "<br>";

?>




