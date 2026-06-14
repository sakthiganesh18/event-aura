<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Auro</title>
    <!-- css style sheet -->
    <link rel="stylesheet" href="./assets/style/style.css">

    <!-- Font Awesome link  -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">


</head>
<body>

    <!-- header section start -->

    <header class="header">
        <div class="logo" style="height: 80px;width: 250px;margin-top: -10px;margin-bottom: -20px;background: url(logo.png);background-size: cover;background-position: center;">
        <!-- <img src="./assets/images/logo.png" alt=""> -->
        </div>
        <nav class="navbar">
            <a href="#home">Home</a>
            <a href="#features">Features</a>
            <a href="#services">Services</a>
            <a href="#contactus">Contact Us</a>
            <div class="auth-dropdown">
                <button class="btn" id="form-open" style="border-radius: 12px;padding: 10px 30px;font-size: 15px;">Log In</button>
                <div class="auth-dropdown-content" style="background-color: lightgray;">
                    <a href="userlogin.php" style="border: none;border-radius: 10px;margin-top: 3px;font-weight: bolder;">User</a>
                    <a href="studentlogin.php" style="border: none;border-radius: 10px;margin-top: 3px;margin-bottom: 3px;font-weight: bolder;">Candidates</a>
                </div>
            </div>
    
        </nav>
        <div id="menu-btn" class="fas fa-bars"></div>
    </header>

    <!-- header section end -->

    <!-- banner section start -->

    <div class="banner" id="home">
        <div class="content">
            <h1>Welcome to Event Auro</h1>
            <p>We are a dynamic event management and production service, specialising in creative experiences, activations and events across many sectors including Certificate Generations, Attendance and event creation.</p>
            <a href="#features" class="btn" style="border-radius: 12px;padding: 10px 30px;font-size: 15px;margin-top: 20px;">Get Started..!</a>
        </div>
    </div> 

    <!-- banner section end  -->

    <!-- Features section start  -->

    <section class="features" id="features">
        <h3 class="heading">Our <span>Features</span></h3>
        <div class="box-container">
            <div class="box">
                <img src="./assets/images/attendance.jpg" alt="">
                <div class="content">
                    <h3>Attendance Management</h3>
                    <p>We have provided to our user with the facility to create and manage attendance of students.</p>
                    <!-- <a href="#" class="btn">Read More</a> -->
                </div>
            </div>
            <div class="box">
                <img src="./assets/images/event-creation.jpg" alt="">
                <div class="content">
                    <h3>Event Creation</h3>
                    <p>We have provided to our user with the facility to create and edit event.</p>
                    <!-- <a href="#" class="btn">Read More</a> -->
                </div>
            </div>
            <div class="box">
                <img src="./assets/images/user-management.jpg" alt="">
                <div class="content">
                    <h3>Users Management</h3>
                    <p>we are managing both user and participants accounts, activities and permissions.</p>
                    <!-- <a href="#" class="btn">Read More</a> -->
                </div>
            </div>
        </div>
    </section><br>

    <!-- Features section end  -->

    <!-- services section start  -->

    <h3 class="heading" id="services">Our <span>Services</span></h3>

    <section class="services">
        <div class="image">
            <img src="./assets/images/certificate-generation.jpg" alt="" style="margin-left: 90px;">
        </div>
        <div class="content">
            <h3>Certificate Generation</h3>
            <p>We have provided to our user with tha facility to generate <br>certificates for winning and participating students.</p>
        </div>
    </section>
    <section class="services">
        <!-- <h3 class="heading">Our <span>Services</span></h3><br> -->
        <div class="content">
            <h3>Event Management</h3>
            <p>We have provided our user with facility to create event.  We have <br>also arranged for rescheduling of  specific games during the event.</p>
        </div>
        <div class="image">
            <img src="./assets/images/event-management.jpg" alt="" style="margin-left: 50px;">
        </div>
    </section>

    <!-- services section end  -->

    <!--Footer section start-->

    <section class="footer" id="contactus">
        <div class="box-container">
            <div class="box">
                <div style="height: 80px;width: 250px;margin-top: -10px;margin-bottom: -20px;background: url(logo.png);background-size: cover;background-position: center;"></div>
                <p style="margin-top: 10px;">We are a dynamic event management and production service, specialising in creative experiences, activations and events across many sectors including Certificate Generations, Attendance and event creation.</p>
                <div class="share">
                    <a href="https://www.facebook.com/profile.php?id=100052623196342" class="fab fa-facebook-f"></a>
                    <!-- <a href="#" class="fab fa-twitter"></a> -->
                    <a href="#" class="fab fa-instagram"></a>
                    <!-- <a href="#" class="fab fa-whatsapp"></a> -->
                </div>
            </div>
            <div class="box">
                <h3>Contact Info</h3>
                <a href="#" class="links"> <i class="fas fa-phone"></i> 9629979142</a>
                <a href="#" class="links"> <i class="fas fa-phone"></i> 7904954864</a>
                <a href="#" class="links"> <i class="fas fa-envelope"></i>  eventauro@gmail.com</a>
                <a href="#" class="links"> <i class="fas fa-map-marker-alt"></i>  TamilNadu, India-627011</a>
            </div>
            <div class="box">
                <h3>Quick Links</h3>
                <a href="#home" class="links"> <i class="fas fa-arrow-right"></i> Home</a>
                <a href="#features" class="links"> <i class="fas fa-arrow-right"></i> Features</a>
                <a href="#services" class="links"> <i class="fas fa-arrow-right"></i> Services</a>
                <a href="#contactus" class="links"> <i class="fas fa-arrow-right"></i> Contact Us</a>
            </div>
            
        </div>
    </section>

    <!-- Footer section End-->





     <!-- custom js file -->

     <script src="script.js"></script>
</body>
</html>