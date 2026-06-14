<?php
include "auth.php";
include "db.php";

$student = null;
$message = "";

if (isset($_POST["search"])) {
    $id = $_POST["id"];

    $stmt = $conn->prepare("SELECT * FROM student WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();

    if (!$student) {
        $message = "Student not found.";
    }
}

if (isset($_POST["update"])) {
    $id = $_POST["id"];
    $full_name = $_POST["full_name"];
    $gender = $_POST["gender"];
    $dob = $_POST["dob"];
    $age = $_POST["age"];
    $department = $_POST["department"];
    $address = $_POST["address"];
    $other_info = $_POST["other_info"];

    $stmt = $conn->prepare("UPDATE student SET full_name=?, gender=?, dob=?, age=?, department=?, address=?, other_info=? WHERE id=?");
    $stmt->bind_param("sssisssi", $full_name, $gender, $dob, $age, $department, $address, $other_info, $id);

    if ($stmt->execute()) {
        $message = "Student updated successfully.";
    } else {
        $message = "Update failed.";
    }

    $stmt->close();
}

if (isset($_POST["delete"])) {
    $id = $_POST["id"];

    $stmt = $conn->prepare("DELETE FROM student WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $message = "Student deleted successfully.";
        $student = null;
    } else {
        $message = "Delete failed.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Update Delete Student</title>
</head>
<body>
    <h2>Search Student by ID</h2>

    <form method="post">
        Student ID: <input type="number" name="id" required>
        <input type="submit" name="search" value="Search">
    </form>

    <p><?php echo $message; ?></p>

    <?php if ($student) { ?>
    <h3>Student Information</h3>
    <form method="post">
        <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

        Full Name: <input type="text" name="full_name" value="<?php echo htmlspecialchars($student['full_name']); ?>"><br><br>

        Gender:
        <input type="radio" name="gender" value="Male" <?php if ($student['gender'] == 'Male') echo 'checked'; ?>> Male
        <input type="radio" name="gender" value="Female" <?php if ($student['gender'] == 'Female') echo 'checked'; ?>> Female
        <br><br>

        DOB: <input type="date" name="dob" value="<?php echo $student['dob']; ?>"><br><br>
        Age: <input type="number" name="age" value="<?php echo $student['age']; ?>"><br><br>
        Department: <input type="text" name="department" value="<?php echo htmlspecialchars($student['department']); ?>"><br><br>
        Address: <textarea name="address"><?php echo htmlspecialchars($student['address']); ?></textarea><br><br>
        Other Info: <textarea name="other_info"><?php echo htmlspecialchars($student['other_info']); ?></textarea><br><br>

        <input type="submit" name="update" value="Update">
        <input type="submit" name="delete" value="Delete" onclick="return confirm('Are you sure?');">
    </form>
    <?php } ?>

    <br>
    <a href="dashboard.php">Back</a>
</body>
</html>