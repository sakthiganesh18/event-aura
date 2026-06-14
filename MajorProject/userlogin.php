<?php 
   session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./assets/style/login.css">
    <!-- Font awesome cdn link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" >
</head>
<body>
    <div class="container">
        <div class="box form-box">
            <?php  
              include("php/config.php");
              if(isset($_POST['submit'])){
                $email = mysqli_real_escape_string($con,$_POST['email']);
                $password = mysqli_real_escape_string($con,$_POST['password']);

                $result = mysqli_query($con,"SELECT * FROM user WHERE Email='$email' AND Password='$password' ") or die("Select Error");
                $row = mysqli_fetch_assoc($result);

                if(is_array($row) && !empty($row)){
                    $_SESSION['valid'] = $row['Email'];
                    $_SESSION['collegename'] = $row['Collegename'];
                    $_SESSION['departmentname'] = $row['Departmentname'];
                    $_SESSION['eventname'] = $row['Eventname'];
                    // $_SESSION['age'] = $row['Age'];
                    $_SESSION['id'] = $row['ID'];
                }else{
                    echo "<div class='message'>
                      <p>Wrong Username or Password</p>
                       </div> <br>";
                   echo "<a href='userlogin.php'><button class='btn'>Go Back</button>";
         
                }
                if(isset($_SESSION['valid'])){
                    header("Location: userinterface.php");
                }
              }else{

            
            ?>
            <header>User Login</header>
            <form action="" method="post">
                <div class="field input">
                    <label for="username">Email</label>
                    <input type="email" name="email" id="email" required><span><i class="fa-regular fa-envelope" id="icon"></i></span>
                </div>
                <div class="field input">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required><span><i class="fa-solid fa-lock password" id="icon"></i></span>
                </div>
                <div class="field">
                    <input type="submit" class="btn" name="submit" value="Login" required>
                </div>
                <div class="links">
                    Don't have an account ? <a href="userregister.php">Register</a>
                </div>
            </form>
        </div>
        <?php } ?>
    </div>
</body>
</html>