<?php 
    session_start();
    include("database/config.php");
    if(isset($_POST['login'])){
        $email = $_POST['email'];
        $pass = $_POST['pass'];

        $query = mysqli_query($config,"SELECT * FROM users WHERE email = '$email' AND password = '$pass'");
        if(mysqli_num_rows($query)){
            $row = mysqli_fetch_assoc($query);

            if($row['userType'] == "Admin"){
                $_SESSION['id'] = $row['userID'];
                mysqli_query($config,"UPDATE users SET  status = 'online' WHERE email = '$email' AND password = '$pass'");
                header("location: screensPHP/admin.php");
            }else if($row['userType'] == 'Faculty'){
                mysqli_query($config,"UPDATE users SET  status = 'online' WHERE email = '$email' AND password = '$pass'");
                $_SESSION['id'] = $row['userID'];
                header("location: screensPHP/faculty.php");
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <section class="header">
        <ul>
            <li><a href="">Home</a></li>
            <div class="boxR">
                <li><a href="screensPHP/register.php">Register</a></li>
            </div>
        </ul>
    </section>
    <section class="box">
        <h3 class="mb-4">Login</h3>
        <form action="" method="post">
            <div class="form-floating mb-3">
                <input type="email" class="form-control" placeholder="" name="email">
                <label >Email</label>
            </div>
            <div class="form-floating mb-3">
                <input type="password" class="form-control" placeholder="" name="pass">
                <label for="" class="">Password</label>
            </div>
            <div class="d-grid">
                <button class="btn btn-primary" name="login">Login</button>
            </div>
        </form>
    </section>
</body>
</html>