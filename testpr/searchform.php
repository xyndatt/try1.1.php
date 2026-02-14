<!DOCTYPE html>
<html>
<head>
    <title>Search Students</title>
</head>
<body>
    <h2>Search and Filter Students</h2>
    <form action="filter.php" method="GET">
        <label>Search by Email or ID:</label><br>
        <input type="text" name="keyword" placeholder="Enter keyword..."><br><br>
        
        <label>Sort ID by:</label><br>
        <select name="sort_order">
            <option value="ASC">Ascending (Oldest First)</option>
            <option value="DESC">Descending (Newest First)</option>
        </select><br><br>
        
        <input type="submit" value="SEARCH">
        <a href="retrieve.php">View All</a>
    </form>
</body>
</html>