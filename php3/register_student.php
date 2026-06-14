<?php
include "auth.php";
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $full_name = $_POST["full_name"];
    $gender = $_POST["gender"];
    $dob = $_POST["dob"];
    $age = $_POST["age"];
    $department = $_POST["department"];
    $address = $_POST["address"];
    $other_info = $_POST["other_info"];

    $stmt = $conn->prepare("INSERT INTO student (id, full_name, gender, dob, age, department, address, other_info) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssisss", $id, $full_name, $gender, $dob, $age, $department, $address, $other_info);

    if ($stmt->execute()) {
        $message = "Student registered successfully.";
    } else {
        $message = "Failed to register student. ID may already exist.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Student</title>
</head>
<body>
    <h2>Register Student</h2>
    <form method="post">
        ID No: <input type="number" name="id" required><br><br>
        Full Name: <input type="text" name="full_name" required><br><br>

        Gender:
        <input type="radio" name="gender" value="Male" required> Male
        <input type="radio" name="gender" value="Female" required> Female
        <br><br>

        Date of Birth: <input type="date" name="dob" required><br><br>
        Age: <input type="number" name="age" required><br><br>
        Department: <input type="text" name="department" required><br><br>
        Address: <textarea name="address" required></textarea><br><br>
        Other Information: <textarea name="other_info"></textarea><br><br>

        <input type="submit" value="Register">
    </form>

    <p><?php echo $message; ?></p>
    <a href="dashboard.php">Back</a>
</body>
</html>