<?php
include("connect.php");

$sid = $_GET["id"];
$sql = "DELETE from students where id ='$sid'";

if ($conn->query($sql)===TRUE){
    echo "DATA DELETED<br><br>";
    echo "<a href='regform.php'>GO BACK</a>";
}else{
    echo "not deleted". $conn->error;
}
?>