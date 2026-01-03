<?php 
    $config = mysqli_connect("localhost","root","","finals");

    if(!$config){
        die("Connection Failed" . mysqli_connect_error());
    }
?>