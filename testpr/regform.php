<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <h2>Registration Form</h2>
    <form action="register.php" method="post">
        <label for="id">ID</label><br>
        <input type="text" name="id" id="id"><br>

        <label for="email">Email</label><br>
        <input type="text" name="email" id="email"><br>

        <label for="password">Password</label><br>
        <input type="password" name="password" id="password"><br><br>
        <input type="submit" value="REGISTER"><br><br>
        <a href="updateform.php">UPDATE</a>
    </form>
    <?php include "retrieve.php"; ?>
</body>
</html>