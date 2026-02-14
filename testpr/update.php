<?php
include("connect.php");
$sid = $_POST["id"];
$newpw = $_POST["newpw"];

$sql = "UPDATE students set password ='$newpw' where id = '$sid'";
if($conn->query($sql)=== TRUE){
    echo"UPDATED SUCCESSFULLY <br><br>";
    echo"<a href='regform.php'>GO BACK</a>";
}else{
    echo "Failed". $conn->error;
}
?>