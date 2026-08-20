<?php
$orduna_CTWA = 85;
$orduna_CCIM = 88;
$orduna_GE_STS = 90;
$orduna_MAD = 86;
$orduna_CTWD = 86;
$orduna_average = (
    $orduna_CTWA +
    $orduna_CCIM +
    $orduna_GE_STS +
    $orduna_MAD +
    $orduna_CTWD
) / 5;

if ($orduna_average >= 74.5) {
    $orduna_remarks = "Passed";
} else {
    $orduna_remarks = "Failed";
}

if ($orduna_average >= 90) {
    $orduna_letter_grade = "A";
} elseif ($orduna_average >= 80) {
    $orduna_letter_grade = "B";
} elseif ($orduna_average >= 70) {
    $orduna_letter_grade = "C";
} elseif ($orduna_average >= 60) {
    $orduna_letter_grade = "D";
} else {
    $orduna_letter_grade = "F";
}

echo "Grade niya yan gaisr<br>";
echo "CTWA: " . $orduna_CTWA . "<br>";
echo "CCIM: " . $orduna_CCIM . "<br>";
echo "GE-STS: " . $orduna_GE_STS . "<br>";
echo "MAD: " . $orduna_MAD . "<br>";
echo "CTWD: " . $orduna_CTWD . "<br>";
echo "Average Grade: " . $orduna_average . "<br>";
echo "Remarks: " . $orduna_remarks . "<br>";
echo "Letter Grade: " . $orduna_letter_grade . "<br>";

?>