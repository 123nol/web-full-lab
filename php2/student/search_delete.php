<?php
$message = "";
$file = "student.txt";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST["action"];
    $searchText = trim($_POST["searchText"]);
    $newText = trim($_POST["newText"] ?? "");

    if (file_exists($file)) {
        $content = file_get_contents($file);

        if ($action == "search") {
            if (strpos($content, $searchText) !== false) {
                $message = "Text found in file.";
            } else {
                $message = "Text not found.";
            }
        }

        if ($action == "update") {
            if (strpos($content, $searchText) !== false) {
                $content = str_replace($searchText, $newText, $content);
                file_put_contents($file, $content);
                $message = "Text updated successfully.";
            } else {
                $message = "Text to update not found.";
            }
        }

        if ($action == "delete") {
            if (strpos($content, $searchText) !== false) {
                $content = str_replace($searchText, "", $content);
                file_put_contents($file, $content);
                $message = "Text deleted successfully.";
            } else {
                $message = "Text to delete not found.";
            }
        }
    } else {
        $message = "student.txt file does not exist.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Student File</title>
</head>
<body>
    <h2>Search, Update, and Delete from File</h2>

    <form method="post">
        Search Text: <input type="text" name="searchText"><br><br>
        New Text (for update): <input type="text" name="newText"><br><br>

        <button type="submit" name="action" value="search">Search</button>
        <button type="submit" name="action" value="update">Update</button>
        <button type="submit" name="action" value="delete">Delete</button>
    </form>

    <p><?php echo $message; ?></p>
</body>
</html>