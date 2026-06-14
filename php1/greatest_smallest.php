<?php
$arr = array(12, 45, 7, 89, 23, 4, 67);

$greatest = $arr[0];
$smallest = $arr[0];

for ($i = 1; $i < count($arr); $i++) {
    if ($arr[$i] > $greatest) {
        $greatest = $arr[$i];
    }

    if ($arr[$i] < $smallest) {
        $smallest = $arr[$i];
    }
}

echo "Array: " . implode(", ", $arr) . "<br>";
echo "Greatest value: " . $greatest . "<br>";
echo "Smallest value: " . $smallest;
?>