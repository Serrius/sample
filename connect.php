<?php
$host = "localhost";
$username = "myapp_karl@localhost";
$password = "gwapo@21";
$database = "gwapo";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Error in connection" . mysqli_connect_error());
}
else{
    // echo "Connection successfull";
}

?>