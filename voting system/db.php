<?php
$conn = mysqli_connect("localhost","root","","online voting");

if(!$conn){
    echo "Database not connected";
}
?>