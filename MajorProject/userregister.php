<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./assets/style/login.css">
</head>
<body>
    <div class="container">
        <div class="box form-box">
            <?php 
         
         include("php/config.php");
         if(isset($_POST['submit'])){
            $collegename = $_POST['collegename'];
            $departmentname = $_POST['departmentname'];
            $eventname = $_POST['eventname'];
            $email = $_POST['email'];
            $password = $_POST['password'];

         //verifying the unique email

         $verify_query = mysqli_query($con,"SELECT Email FROM user WHERE Email='$email'");

         if(mysqli_num_rows($verify_query) !=0 ){
            echo "<div class='message'>
                      <p>This email is used, Try another One Please!</p>
                  </div> <br>";
            echo "<a href='javascript:self.history.back()'><button class='btn'>Go Back</button>";
         }
         else{

            mysqli_query($con,"INSERT INTO user(Collegename,Departmentname,Eventname,Email,Password) VALUES('$collegename','$departmentname','$eventname','$email','$password')") or die("Erroe Occured");

            echo "<div class='message'>
                      <p>Registration successfully!</p>
                  </div> <br>";
            echo "<a href='userlogin.php'><button class='btn'>Login Now</button>";
         

         }

         }else{
         
        ?>
            <header>Sign Up</header>
            <form action="" method="post">
                <div class="field input">
                    <label for="collegename">College Name</label>
                    <input type="text" name="collegename" id="collegename" required>
                </div>
                <div class="field input">
                    <label for="departmentname">Department Name</label>
                    <input type="text" name="departmentname" id="departmentname" required>
                </div>
                <div class="field input">
                    <label for="eventname">Event Name</label>
                    <input type="text" name="eventname" id="eventname" required>
                </div>
                <div class="field input">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" required>
                </div>
                <div class="field input">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required>
                </div>
                <div class="field">
                    <input type="submit" class="btn" name="submit" value="Login" required>
                </div>
                <div class="links">
                    Already have an account ? <a href="userlogin.php">Login</a>
                </div>
            </form>
        </div>
        <?php } ?>
    </div>
</body>
</html>