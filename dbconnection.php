<?php
$db_host = "localhost";
$db_user = "root";
$db_password = "";
$db_name = "osms_php";

// create a connetion
$conn = new mysqli($db_host,$db_user,$db_password,$db_name);
     
if($conn->connect_errno){
    die("connection failed");
}
// else{
//     echo "connect";
// }


?>