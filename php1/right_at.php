<?php
function thirdSide($a, $b) {
    return sqrt(($a * $a) + ($b * $b));
}

$side1 = 3;
$side2 = 4;

echo "Side 1: " . $side1 . "<br>";
echo "Side 2: " . $side2 . "<br>";
echo "Third side: " . thirdSide($side1, $side2);
?>