<?php
include("connect.php");

$sid = $_POST["id"];
$email = $_POST["email"];
$password = $_POST["password"];

$sql = "INSERT INTO students VALUES ('$sid','$email','$password')";
if ($conn->query($sql)== TRUE){
    echo"Registered Successfully <br><br>";
    echo "<a href='regform.php'>GO BACK</a>";
}else{
    echo "Failed". $conn->error;
}
?>