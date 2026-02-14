<?php
include "connect.php";

$keyword = $_GET['keyword'];
$sort = $_GET['sort_order'];

$sql = "SELECT * FROM students WHERE 
        email LIKE '%$keyword%' OR 
        id LIKE '%$keyword%' 
        ORDER BY id $sort";

$result = $conn->query($sql);

echo "<h2>Search Results</h2>";
echo "<table border='1'>
        <tr>
            <th>ID</th>
            <th>EMAIL</th>
            <th>ACTION</th>
        </tr>";

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td><a href='view.php?id=" . $row['id'] . "'>VIEW DETAILS</a></td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='3'>No results found.</td></tr>";
}
echo "</table><br>";
echo "<a href='searchform.php'>Search Again</a>";
?>