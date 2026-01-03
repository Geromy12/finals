<?php 
    session_start();
    include("../database/config.php");
     $row = null;
    if(isset($_SESSION['id'])){
        $id  = $_SESSION['id'];

        $query = mysqli_query($config,"SELECT * FROM users WHERE userID = $id");
        if(mysqli_num_rows($query)){
            $row = mysqli_fetch_assoc($query);  
            $full = strtoupper($row['firstname'][0]).substr($row['firstname'],1) . " " . strtoupper($row['lastname'][0]).substr($row['lastname'],1);

            if(isset($_POST['delete'])){
                $delete = mysqli_query($config,"DELETE FROM users WHERE userID = $id");
                if($delete){
                    session_destroy();
                    header("location: ../login.php");
                }
            }
        }

        if(isset($_POST['logout'])){
            mysqli_query($config,"UPDATE users SET status = 'offline' WHERE userID = $id");
            session_destroy();
            header("location: ../login.php");
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty</title>
    <link rel="stylesheet" href="../css/faculty.css">
    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
</head>
<body>
     <section class="header">
        <h1 style="color: white; margin-top: 15px">Hello! Faculty</h1>
        <ul>
            <li><a href="">Home</a></li>
            <div class="boxR">
                <li><form action="" method="post">
                    <li><button style="background-color: transparent; border: none; color:white" name="logout"> Logout</button></li>
                </form></li>
            </div>
        </ul>
    </section>
    <section class="hero">
        <img src="../images/<?= $row['profile'] ?>" alt="">
        <div>
            <div>
            <h3>Welcome! <?= $full ?></h3>
            <h4>Age: <?$row['age']?></h4>
            <h4>Gender: <?= $row['gender'] ?></h4>
            <h4>Type: <?= $row['userType'] ?></h4>
        </div>

        <form action="" method="post">
            <div>
                <button class="btn btn-danger" name="delete">Delete Account</button>
            </div>
        </form>
        </div>
    </section>
</body>
</html>