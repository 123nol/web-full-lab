<?php
echo "<h2>Student Records</h2>";

$file = "student.txt";

if (file_exists($file)) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $lineNumber => $line) {
        echo "Record " . ($lineNumber + 1) . ": " . htmlspecialchars($line) . "<br>";
    }
} else {
    echo "student.txt file does not exist.";
}
?>