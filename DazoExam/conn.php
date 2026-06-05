<?php
$server="localhost";
$username="root";
$password="";
$dbaname="ravensdb";
$tablelog="tablelog";
$tablelogin="tablelogin";


$conn = mysqli_connect("$server", "$username", "$password", "$dbaname")
or die("cannot connect to database");

if(mysqli_connect_errno()){
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
}


?>