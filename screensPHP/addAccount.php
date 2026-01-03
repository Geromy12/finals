<?php 
    include("../database/config.php");

    if(isset($_POST['add'])){
        $fname = $_POST['fname'];
        $lname = $_POST['lname'];
        $age = $_POST['age'];
        $gender = $_POST['gender'];

        //
        $type = $_POST['userType'];
        $email = $_POST['email'];

        $pass = $_POST['pass'];
        $confirm = $_POST['confirmPass'];

        $images = "../images/";
        $profile = $_FILES['image']['name'];
        $temp = $_FILES['image']['tmp_name'];
        $size = $_FILES['image']['size'];

        $targetFile = $images . basename($profile);
        if(!empty($fname) && !empty($lname) && !empty($age) && !empty($age) && !empty($gender) && !empty($type) && !empty($email) && !empty($pass) && !empty($confirm) && !empty($profile)){
            if($confirm == $pass){

                $fileType = strtolower(pathinfo($targetFile,PATHINFO_EXTENSION));
                $allowedType = ['png','jpg','jfif','webpg','jpeg'];

                if(!is_dir($images)){
                    mkdir($images,0777,true);
                }

                if(file_exists($targetFile)){
                    $newfile = uniqid("file_",true) . " " . $fileType;
                    $targetFile = $images . $newfile;
                }

                if(in_array($fileType,$allowedType)){
                    if($size < 20 * (1024 * 1024)){
                        if(move_uploaded_file($temp,$targetFile)){
                            $query = mysqli_query($config, "INSERT INTO users(profile,firstname,lastname,age,gender,userType,email,password,status) VALUES('$profile','$fname','$lname',$age,'$gender','$type','$email','$confirm', 'offline')");

                            if($query){
                                header("location: admin.php");
                            }
                        }
                    }
                }
            }
        }

    }



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/add.css">
    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
</head>
<body>
     <section class="header">
        <h1 style="color: white; margin-top: 15px">Hello! Admin</h1>
        <ul>
            <li><a href="">Home</a></li>
            <div class="boxR">
                <li><a href="../login.php">Logout</a></li>
            </div>
        </ul>
    </section>
    <section class="hero">
        <h3>Personal Information</h3>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="avatar">
              <input type="file" class="image" accept="" name="image">
                <span class="txt"><i class="fa-solid fa-camera"></i></span>
                <img id="preview" alt="Preview" style=" object-fit:contain">
                <div class="overlay"><i class="fa-solid fa-arrow-up-from-bracket"></i></div>
            </div>
            <div class="divider">
                <div class="form-floating" style="width: 100%;">
                <input type="text" class="form-control" placeholder="" name="fname">
                <label >Firstname</label>
            </div>
            <div class="form-floating " style="width: 100%;">
                <input type="text" class="form-control" placeholder="" name="lname">
                <label >Lastname</label>
            </div>
            </div>
            <div class="divider">
            <div class="form-floating" style="width: 100%;">
                <input type="text" class="form-control" placeholder="" name="age">
                <label>Age</label>
            </div>
            <div class="form-floating " style="width: 100%;">
                <select name="userType" class="form-select" id="">
                    <option value="" selected hidden>..</option>
                    <option value="Faculty">Faculty</option>
                    <option value="Admin">Admin</option>
                </select>
                <label for="">User Type</label>
            </div>
            <div class="form-floating " style="width: 100%;">
                <select name="gender" class="form-select" id="">
                    <option value="" selected hidden>..</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
                <label for="">Gender</label>
            </div>
            </div>
            <div class="divider">
                <div class="form-floating " style="width: 100%;">
                <input type="text" class="form-control" placeholder="" name="email">
                <label >Email</label>
                <span><?$span?></span>
            </div>
            <div class="form-floating" style="width: 100%;">
                <input type="password" class="form-control" placeholder="" name="pass">
                <label >Password</label>
            </div>
            <div class="form-floating" style="width: 100%;">
                <input type="password" class="form-control" placeholder="" name="confirmPass">
                <label >Confirm Password</label>
            </div>
            </div>
            <div class="d-grid mt-4" style="width: 100%;">
                <button class="btn btn-primary" name="add">Add</button>
            </div>
        </form>
    </section>

    <script src="../javascript/uploadImage.js"></script>
</body>
</html>