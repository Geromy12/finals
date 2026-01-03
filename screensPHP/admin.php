<?php 
    session_start();
    include("../database/config.php");

    if(isset($_SESSION['id'])){
        $id = $_SESSION['id'];
        $admin = mysqli_query($config,"SELECT * FROM users WHERE userID = $id");
        if(mysqli_num_rows($admin)){
            $row = mysqli_fetch_assoc($admin);
            $full = strtoupper($row['firstname'][0]).substr($row['firstname'], 1). " " . strtoupper($row['lastname'][0]).substr($row['lastname'], 1);
        }
        
        if(isset($_POST['logout'])){
            mysqli_query($config,"UPDATE users SET status = 'offline' WHERE userID = $id");
            session_destroy();
            header("location: ../login.php");
        }
    }

    $query = mysqli_query($config,"SELECT * FROM users");

    if(isset($_GET['sort']) && isset($_GET['value'])){
        $sort = $_GET['sort'];
        $value =$_GET['value'];

        $query = mysqli_query($config,"SELECT * FROM users ORDER BY $value $sort");
    }


    if(isset($_POST['search'])){
        $search = $_POST['value'];
        $query = mysqli_query($config,"SELECT * FROM users WHERE email LIKE '%$search%' OR firstname LIKE '%$search%' OR lastname LIKE '%$search%'");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>
<body>
    <section class="header">
        <h1 style="color: white; margin-top: 15px">Hello! Admin</h1>
        <ul>
            <li><a href="">Home</a></li>
            <div class="boxR">
                <form action="" method="post">
                    <li><button style="background-color: transparent; border: none; color:white" name="logout"> Logout</button></li>
                </form>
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
        </div>
    </section>
    <section class="container mt-5 mb-5" style="text-align: end">
        <div style="display: flex; justify-content: space-between">
            <form action="" style="display: flex; height: 40px; gap: 10px" method="post">
                <input type="text" class="form-control" placeholder="search" name="value">
                <button class="btn btn-primary" name="search">Search</button>
            </form>
            <a href="addAccount.php"><h3 class="btn btn-success mb-5">Add Account</h3></a>
        </div>
        <table class="table table-striped">
            <tr style="font-weight: bold; text-align: center">
                <td style="font-size: 15px;">ID</td>
                <td style="font-size: 15px;">Firstname
    <a href="admin.php?sort=ASC&value=firstname" style="margin-left:10px;text-decoration: none; font-size: 10px">
        <i class="fa-solid fa-arrow-up"></i>
    </a> |
    <a href="admin.php?sort=DESC&value=firstname" style="text-decoration: none; font-size: 10px">
        <i class="fa-solid fa-arrow-down"></i>
    </a>
</td>

<td style="font-size: 15px;">Lastname
    <a href="admin.php?sort=ASC&value=lastname" style="margin-left:10px;text-decoration: none; font-size: 10px">
        <i class="fa-solid fa-arrow-up"></i>
    </a> |
    <a href="admin.php?sort=DESC&value=lastname" style="text-decoration: none; font-size: 10px">
        <i class="fa-solid fa-arrow-down"></i>
    </a>
</td>

<td style="font-size: 15px;">Age
    <a href="admin.php?sort=ASC&value=age" style="margin-left:10px;text-decoration: none; font-size: 10px">
        <i class="fa-solid fa-arrow-up"></i>
    </a> |
    <a href="admin.php?sort=DESC&value=age" style="text-decoration: none; font-size: 10px">
        <i class="fa-solid fa-arrow-down"></i>
    </a>
</td>

<td style="font-size: 15px;">Gender
    <a href="admin.php?sort=ASC&value=gender" style="margin-left:10px;text-decoration: none; font-size: 10px">
        <i class="fa-solid fa-arrow-up"></i>
    </a> |
    <a href="admin.php?sort=DESC&value=gender" style="text-decoration: none; font-size: 10px">
        <i class="fa-solid fa-arrow-down"></i>
    </a>
</td>

<td style="font-size: 15px;">User Type
    <a href="admin.php?sort=ASC&value=userType" style="margin-left:10px;text-decoration: none; font-size: 10px">
        <i class="fa-solid fa-arrow-up"></i>
    </a> |
    <a href="admin.php?sort=DESC&value=userType" style="text-decoration: none; font-size: 10px">
        <i class="fa-solid fa-arrow-down"></i>
    </a>
</td>

<td style="font-size: 15px;">Email
    <a href="admin.php?sort=ASC&value=email" style="margin-left:10px;text-decoration: none; font-size: 10px">
        <i class="fa-solid fa-arrow-up"></i>
    </a> |
    <a href="admin.php?sort=DESC&value=email" style="text-decoration: none; font-size: 10px">
        <i class="fa-solid fa-arrow-down"></i>
    </a>
</td>

<td style="font-size: 15px;">Password
</td>

<td style="font-size: 15px;">Status
    <a href="admin.php?sort=ASC&value=status" style="margin-left:10px;text-decoration: none; font-size: 10px">
        <i class="fa-solid fa-arrow-up"></i>
    </a> |
    <a href="admin.php?sort=DESC&value=status" style="text-decoration: none; font-size: 10px">
        <i class="fa-solid fa-arrow-down"></i>
    </a>
</td>

                <td>..</td>
            </tr>
        <?php 
            $count = 1;
            if(mysqli_num_rows($query)){
                while($row = mysqli_fetch_assoc($query)){
        ?>
            <tr style="text-align: center;">
                <td><?= $count++ ?></td>
                <td><?= $row['firstname'] ?></td>
                <td><?= $row['lastname'] ?></td>
                <td><?= $row['age'] ?></td>
                <td><?= $row['gender'] ?></td>
                <td><?= $row['userType'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['password'] ?></td>
                <td style="<?= $row['status'] == "online"? "color: green;font-weight: bold;" : "color: red;font-weight: bold;" ?>"><?= $row['status']?></td>
                <td>
                   <a href="delete.php?id=<?= $row['userID'] ?>" class="btn btn-danger"> delete</a>
                </td>
            </tr>
        <?php           
                }
            }
        ?>
        </table>
    </section>
</body>
</html>