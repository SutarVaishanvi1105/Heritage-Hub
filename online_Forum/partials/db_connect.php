<?php
$servername="localhost";
$username="root";
$password="";
$database="iforum";

//create a connection 
$conn=mysqli_connect($servername,$username,$password,$database);

//die if connection was unsuccessful
if(!$conn){
    // die("Sorry we failed to connect: ".mysqli_connect_error());
    die("Sory We failed to connect due to some technical issues.");
    // echo "Sory We failed to connect due to some technical issues.";
}
?>