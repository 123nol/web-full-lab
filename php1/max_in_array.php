<?php
$multiArray = array(
    array(2, 8, 4),
    array(15, 6, 10),
    array(7, 20, 3)
);

$maxValue = $multiArray[0][0];

foreach ($multiArray as $row) {
    foreach ($row as $value) {
        if ($value > $maxValue) {
            $maxValue = $value;
        }
    }
}

echo "Maximum value in the multi-dimensional array is: " . $maxValue;
?>