<?php
    include("../database/config.php");

    if(isset($_GET['id'])){
        $id = $_GET['id'];

        mysqli_query($config,"DELETE FROM users WHERE userID = $id ");
        header("location: admin.php");
    }
?>