<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $id = trim($_POST["id"]);
    $department = trim($_POST["department"]);

    $record = $name . " | " . $id . " | " . $department . PHP_EOL;
    file_put_contents("student.txt", $record, FILE_APPEND);

    echo "Student record saved successfully.<br>";
    echo "<a href='student_form.php'>Back</a>";
}
?>