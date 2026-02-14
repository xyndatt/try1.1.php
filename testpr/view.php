<?php
include "connect.php";

// Get the ID from the URL (e.g., view.php?id=1)
$sid = $_GET['id'];

$sql = "SELECT * FROM students WHERE id = '$sid'";
$result = $conn->query($sql);

if ($row = $result->fetch_assoc()) {
    echo "<h2>Student Profile</h2>";
    echo "<strong>Student ID:</strong> " . $row['id'] . "<br>";
    echo "<strong>Email Address:</strong> " . $row['email'] . "<br>";
    echo "<strong>Password (Plain):</strong> " . $row['password'] . "<br><br>";
    
    echo "<a href='retrieve.php'>Back to List</a> | ";
    echo "<a href='updateform.php?id=".$row['id']."'>Edit</a>";
} else {
    echo "Student not found.";
}
?>