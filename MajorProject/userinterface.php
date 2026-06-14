<?php 
   session_start();

   include("php/config.php");
   if(!isset($_SESSION['valid'])){
    header("Location: userlogin.php");
   }

   //  Event Creation Form Backend code
   
   if(isset($_POST['send'])){
    $EventName = $_POST['eventName'];
    $EventOrganizer = $_POST['eventOrganizer'];
    $EventType = $_POST['eventType'];
    $EventCode = $_POST['eventCode'];
    $EventDate = $_POST['eventDate'];
    $EventLocation = $_POST['eventLocation'];
    $EventStartTime = $_POST['eventStartTime'];
    $EventEndTime = $_POST['eventEndTime'];
    $MaxParticipants = $_POST['maxParticipants'];

    if(empty($EventName) || empty($EventOrganizer) || empty($EventType) || empty($EventCode) || empty($EventDate) || empty($EventLocation) || empty($EventStartTime) || empty($EventEndTime) || empty($MaxParticipants))
    {
        echo "<script>alert('Event Creation failed. Please fill the option...!')</script>";
    }
    else
    {
        mysqli_query($db, "INSERT INTO `events`(Eventname, Eventorganizer, Eventtype, Eventcode, Eventdate, Eventlocation, Eventstartingtime, Eventendingtime, Maximumparticipants) VALUES('$EventName', '$EventOrganizer', '$EventType', '$EventCode', '$EventDate', '$EventLocation', '$EventStartTime', '$EventEndTime', '$MaxParticipants')") or die('query failed');
        echo "<script>alert('Event Creation Successfully Completed...!')</script>";
    }
}

//  Rules Form Backend code

if(isset($_POST['rulessend'])){
    $Eventname = $_POST['eventname'];
    $Topicname = $_POST['topicname'];
    $Time = $_POST['time'];
    $Participants = $_POST['participants'];
    $Prelims = $_POST['prelims'];

    if(empty($Eventname) || empty($Topicname) || empty($Time) || empty($Participants) || empty($Prelims))
    {
        echo "<script>alert('Rules Creation failed. Please fill the option...!')</script>";
    }
    else
    {
        mysqli_query($db, "INSERT INTO `rules`(Eventname, Topicname, Timeduration, No_of_participants, Prelims) VALUES('$Eventname', '$Topicname', '$Time', '$Participants', '$Prelims')") or die('query failed');
        echo "<script>alert('Rules Creation Successfully Completed...!')</script>";
    }
}

   //  Attendance Form Backend code

    if(isset($_POST['attendancesend'])){
    $Selectevent = $_POST['selectevent'];
    $Participantname = $_POST['participantname'];
    $EventDate = $_POST['Date'];
    $Attendancestatus = $_POST['attendancestatus'];
    $EventOrganizer = $_POST['eventOrganizer'];
    $EventCode = $_POST['eventCode'];

    if(empty($Selectevent) || empty($Participantname) || empty($EventDate) || empty($Attendancestatus) || empty($EventOrganizer) || empty($EventCode))
    {
        echo "<script>alert('Attendance Creation failed. Please fill the option...!')</script>";
    }
    else
    {
        mysqli_query($db, "INSERT INTO `attendance`(Eventname, Participantname, Eventdate, Attendancestatus, Eventorganizer, Eventcode) VALUES('$Selectevent', '$Participantname', '$EventDate', '$Attendancestatus', '$EventOrganizer', '$EventCode')") or die('query failed');
        echo "<script>alert('Attendance Creation Successfully Completed...!')</script>";
    }
}


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Side Navbar Example</title>
    <!-- <link rel="stylesheet" href="./assets/style/userui.css"> -->

    <!-- Boxicons CSS -->
        
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>

    <style>
        @import url('https://fonts.googleapis.com/css?family=Poppins');
        @import url('https://fonts.googleapis.com/css?family=Bungee');
@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@100;300&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    text-decoration: none;
}

body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
}

.container {
    display: flex;
    min-height: 100vh;
}

/* Sidebar Styles */
.sidebar {
    position: fixed;
    width: 280px;
    height: 100vh;
    background-color: #2c3e50;
    color: white;
    padding: 20px 0;
}

.logo {
    padding: 20px 20px;
    font-size: 22px;
    font-weight: bold;
    text-align: center;
    letter-spacing: 3px;
    font-family: 'Bungee',sans-serif;
}

.nav-links {
    list-style: none;
    padding: -10px 0;
    margin-top: 10px;
    margin-left: 15px;
    width: 85%;
    border-radius: 10px;
    display: flex;
    flex-flow: column;
    /* align-items: center; */
}

.nav-links li {
    display: flex;
    align-items: center;
    padding: 10px 0;
    padding-left: 40px;
    line-height: 1.9;
    cursor: pointer;
    transition: background-color 0.3s;
}
.nav-links li a
{
    color: #fff;
    margin-top: 10px;
    font-size: 16px;
    font-weight: bold;
    font-family: 'Poppins',sans-serif;
}
.nav-links li a i
{
    padding-right: 7px;
}

.nav-links li:hover {
    background-color: #34495e;
    border-radius: 10px;
}

.nav-links li.active {
    background-color: #34495e;
    border-radius: 10px;
}

/* Content Styles */
.content {
    flex: 1;
    padding: 30px;
    margin-left: 280px;
    min-width: 1350px;
    position: relative; /* Ensure positioning context for the pseudo-element */
}

.content::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url(./assets/images/userbanner.jpg);
    background-size: cover;
    background-size: 1450px;
    background-repeat: no-repeat;
    filter: blur(3px); /* Apply blur effect */
    z-index: 1; /* Set behind the content */
}

.content > * {
    position: relative; /* Ensure content is above the blurred background */
    z-index: 2; /* Set above the pseudo-element */
}

.section {
    display: none;
    animation: fadeIn 0.5s ease-in-out;
}

.section.active {
    display: block;
}
/* #home
{
    width: 85%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-flow: column;
    padding: 50px 30px;
    margin-top: 90px;
} */
#home h1
{
    font-size: 50px;
    margin-bottom: 20px;
    font-family: 'Poppins',sans-serif;
    padding-top: 160px;
    margin-left: 230px;
    color: #fff;
    font-weight: bold;
}
#home p
{
    width: 85%;
    font-family: 'Robot0',sans-serif;
    line-height: 1.5;
    margin-bottom: 40px;
    margin-left: 100px;
    font-size: 18px;
    color: #fff;
}
#home button
{
    margin-left: 450px;
    border-radius: 10px;
}
.cta-button:hover
{
    background-color: #1976D2;
    font-weight: bold;
}
.logoutsection {
    padding: 20px 0;
    border-top: 1px solid #34495e;
    margin-left: 30px;
}

.logout-btn {
    width: 85%;
    padding: 12px 10px;
    background-color: #e74c3c;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.3s;
    font-weight: 500;
    font-size: 15px;
    margin-top: 23px;
}

.logout-btn i {
    margin-right: 8px;
    color: #FFF;
    font-size: 18px;
}

.logout-btn:hover {
    background-color: #c0392b;
}




/* Form Styles */

.button-container {
    display: flex;
    flex-direction: column;
    gap: 40px;
    align-items: center;
    justify-content: center;
    /* max-width: 800px;
    width: 100%; */
    position: absolute;
    margin-top: 250px;
    left: 50%; 
    transform: translate(-50%, -50%);
}

.action-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px 40px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 18px;
    transition: all 0.3s ease;
    width: 300px;
}

.btn-icon {
    font-size: 24px;
    margin-right: 15px;
}

.generate-btn:hover {
    background-color: #45a049;
    transform: translateY(-2px);
}

.upload-btn {
    background-color: #2196F3;
    color: white;
}

.upload-btn:hover {
    background-color: #1976D2;
    transform: translateY(-2px);
}

.certificate-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 20px;
} 
.back-btn
{
    margin-left: 10px;
    padding: 5px 20px;
}

.form-container {
    left: 30%;
    position: relative;
    background-color: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
    width: 400px;
}
.form-section
{
    left: 0;
    position: relative;
    background-color: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
    width: 400px;
    height: 720px;
    margin-top: -70px;
}

.close-icon {
    position: relative;
    float: right;
    top: -30px;
    right: -30px;
    padding: 3px 12px;
    cursor: pointer;
    font-size: 30px;
    color: #000;
    border-radius: 0 10px 0 3px;
    transition: color 0.3s ease;
}

.close-icon:hover {
    color: #fff;
    background: red;
}
h2
{
    margin-top: -10px;
    text-align: center;
    font-size: 27px;
    margin-bottom: 20px;
}
.form-group {
    margin-bottom: 25px;
    margin-top: 20px;
}

label {
    display: block;
    margin-bottom: 5px;
    color: #333;
    font-size: 10px;
    /* font-weight: bold; */
}

input {
    width: 100%;
    padding: 8px;
    border: 2px solid #ddd;
    border-radius: 8px;
    box-sizing: border-box;
}
select
{
    width: 100%;
    padding: 8px;
    border: 2px solid #ddd;
    border-radius: 8px;
    box-sizing: border-box;   
}
input:hover
{
    border-color: #130f40;
}

button{
    background-color: #4CAF50;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
}

button:hover {
    background-color: #1976D2;
}
.btn{
    background-color: #4CAF50;
    color: white;
    height: 40px;
    width: 140px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-size: 16px;
}

.btn:hover {
    background-color: #1976D2;
}

.hidden {
    display: none;
}
/* Add animation for form elements */
.form-group {
    animation: fadeInUp 0.5s ease forwards;
    opacity: 0;
    transform: translateY(10px);
}

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.form-group:nth-child(1) { animation-delay: 0.1s; }
.form-group:nth-child(2) { animation-delay: 0.2s; }
.form-group:nth-child(3) { animation-delay: 0.3s; }
.form-group:nth-child(4) { animation-delay: 0.4s; }
.form-group:nth-child(5) { animation-delay: 0.5s; }
.form-group:nth-child(6) { animation-delay: 0.6s; }
.form-group:nth-child(7) { animation-delay: 0.7s; }

/* Form header styling */
#create-event-page header {
    text-align: center;
    margin-bottom: 30px;
}

#create-event-page header h1 {
    font-size: 28px;
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 10px;
    position: relative;
    display: inline-block;
}

#create-event-page header h1::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: linear-gradient(135deg, #3498db, #2980b9);
    border-radius: 3px;
}

/* Page Transitions */
.page-content {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 0.4s ease forwards;
}

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Card Styles */
.card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    padding: 20px;
    margin-bottom: 20px;
}






/* Animation */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateX(20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}
.certificate-section
        {
            width: 800px;
        height: 600px;
        /* background: #1976D2; */
        margin-top: -60px;

        }
        .certificate {
    /* padding: 40px; */
    /* border-radius: 10px; */
    /* text-align: center; */
    position: relative;
    width: 100%;height: 100%;
    background: url(certifi.png);
    background-size: cover;
    background-position: center;
}

.certificate-header h1 {
    text-align: center;
    padding-top: 100px;
    margin-left: 100px;
    color: #193C5E;
    font-size: 36px;
    font-weight: bold;
    margin-bottom: 30px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-family: 'Beatrix Antiqua', sans-serif;
}
.certificate-body {
    margin: 30px 0;
}

.certificate-body h5 {
    font-size: 22px;
    margin: 20px 0;
    margin-left: 90px;
    color: #333;
    text-align: center;
}

.certificate-body p
{
    /* padding: 50px 100px; */
    margin-top: 30px;
    padding: 0 100px;
    font-size: 20px;
    line-height: 2.3;
    word-spacing: 5px;
    font-family: 'Poppins',sans-serif;
}
/* .certificate-body p b */
/* { */
    /* border-bottom: 3px solid #000; */
    /* font-family: 'Great Vibes',sans-serif; */
/* } */

/* .certificate-footer {
    /* margin-top: 100px; */


.organizersignature-section {
    display: inline-block;
    /* margin-left: -100px; */
    margin-left: 200px;
}

.organizersignature-section img {
    width: 150px;
    height: 50px;
    margin-bottom: 5px;
}

.organizersignature-section p {
    font-size: 18px;
    color: #333;
    margin-top: 10px;
    font-weight: bold;
    letter-spacing: 1px;
}
.principalsignature-section {
    display: inline-block;
    margin-left: 200px;
}

.principalsignature-section img {
    width: 150px;
    height: 50px;
    margin-bottom: 5px;
}

.principalsignature-section p {
    font-size: 18px;
    color: #333;
    margin-top: 10px;
    font-weight: bold;
    letter-spacing: 1px;
}

.download-btn {
    background-color: #4CAF50;
    margin-top: 10px;
}

.download-btn:hover {
    background-color: #1976D2;
}
button
{
    border-radius: 10px;
}
button:hover
{
    background-color: #1976D2;
}

@media (max-width: 768px) {
    .container {
        flex-direction: column;
    }
    
    .certificate {
        padding: 20px;
    }
    
    .certificate-header h1 {
        font-size: 28px;
    }
    
    .certificate-body h2 {
        font-size: 24px;
    }
    
    .certificate-body h3 {
        font-size: 20px;
    }
} 

.schedule-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.schedule-container h1 {
    text-align: center;
    font-size: 3rem;
    margin-bottom: 40px;
}

.schedule-grid {
    display: grid;
    gap: 20px;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
}

.schedule-card {
    background: #fff;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.schedule-card:hover {
    transform: translateY(-5px);
}

.schedule-card .time {
    color: #ff7800;
    font-size: 1.6rem;
    font-weight: bold;
    margin-bottom: 10px;
}

.schedule-card h3 {
    font-size: 1.8rem;
    margin-bottom: 10px;
    color: #130f40;
}

.schedule-card p {
    font-size: 1.4rem;
    color: #666;
    margin-bottom: 10px;
}

.schedule-card .venue {
    display: block;
    font-size: 1.3rem;
    color: #888;
    font-style: italic;
}

.schedule-section {
    min-height: 100vh;
    background: #f9f9f9;
    padding: 20px;
}

.schedule-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.title-with-back {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.title-with-back h1 {
    font-size: 9rem;
    color: #130f40;
}
.schedule-table {
    width: 100%;
    overflow-x: auto;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    background: #fff;
}

.schedule-table table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    font-size: 1rem;
}

.schedule-table th,
.schedule-table td {
    padding: 15px;
    text-align: center;
    border-right: 2px solid #130f40;
}
.schedule-table td
{
    border-right: 2px solid #130f40;
    border-bottom: 2px solid #130f40;
}
.schedule-table td a
{
    padding: 10px 25px;
    background: #1976D2;
    color: #fff;
    border-radius: 10px;
    letter-spacing: 0.5px;
}
.schedule-table td a:hover
{
    background:rgb(4, 55, 107);
    font-weight: bold;
}
.schedule-table th {
    background-color: #130f40;
    color: white;
    font-weight: bold;
    text-transform: uppercase;
    font-size: 1rem;
    letter-spacing: 0.5px;
}

.schedule-table tr:hover {
    background-color: #f5f5f5;
}

.schedule-table td:first-child {
    color: #130f40;
    font-weight: bold;
    padding-left: 30px;
}

@media screen and (max-width: 768px) {
    .schedule-table {
        overflow-x: auto;
    }
    
    .schedule-table table {
        min-width: 800px;
    }
    
    .title-with-back {
        flex-direction: column;
        gap: 15px;
    }
    
    .title-with-back h1 {
        font-size: 2.5rem;
    }
}
/* Feedback Page Styles */
.feedback-page {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background: #f9f9f9;
    z-index: 1000;
    overflow-y: auto;
}

.feedback-container {
    max-width: 650px;
    margin: 0 auto;
    padding: 20px;
}

.feedback-box {
    background: white;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    margin: 20px 0 40px 0;
}

.feedback-content {
    padding: 25px;
}

.feedback-content h2 {
    font-size: 1.8rem;
    color: #130f40;
    margin-bottom: 35px;
    margin-top: 10px;
    text-align: center;
}

/* Form Styles */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-size: 1rem;
    color: #444;
    margin-bottom: 12px;
    margin-left: 20px;
    /* font-weight: 700; */
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 95%;
    padding: 12px;
    font-size: 1rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    background: #f8f9fa;
    transition: all 0.3s ease;
    margin-left: 15px;
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
}


/* Submit Button */
.submit-btn {
    width: 100%;
    padding: 12px;
    font-size: 1.2rem;
    background: #130f40;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.3s ease;
    margin-top: 20px;
}

.submit-btn:hover {
    background: #ff7800;
}

    </style>
</head>
<body>
    <div class="container">
        <!-- Side Navbar -->
        <nav class="sidebar">
            <?php
            $id = $_SESSION['id'];
            $query = mysqli_query($con,"SELECT * FROM user WHERE ID=$id");

            while($result = mysqli_fetch_assoc($query)){
                $clgname = $result['Collegename'];
                $eventname = $result['Eventname'];
                $departmentname = $result['Departmentname'];
            }
            ?>
            <div class="logo">
                <h1><?php echo $eventname ?></h1>
            </div>
            <ul class="nav-links">
                <li class="active" data-section="Home">
                    <a href="#" class="homemenu">
                        <i class="bx bx-home-alt icons"></i>
                        <span class="text nav-text">Home</span>
                    </a>
                </li><br>
                <li data-section="events">
                    <a href="#">
                        <i class='bx bxs-calendar-edit icons'></i>
                        <span class="text nav-text">Events</span>
                    </a>
                </li><br>
                <li data-section="setrules">
                    <a href="#">
                        <i class='bx bxs-edit icons'></i>
                        <span class="text nav-text">Set Rules</span>
                    </a>
                </li><br>
                <li data-section="attendance">
                    <a href="#">
                        <i class='bx bxs-user icons'></i>
                        <span class="text nav-text">Attendance</span>
                    </a>
                </li><br>
                <li data-section="certificategeneration">
                    <a href="#">
                        <i class='bx bxs-file icons'></i>
                        <span class="text nav-text">Certificate</span>
                    </a>
                </li><br>
                <li data-section="feedbacks">
                    <a href="#">
                        <i class='bx bx-message-dots icons'></i>                                
                        <span class="text nav-text">Feedbacks</span>
                    </a>
                </li>
            </ul>
            <!-- Logout Section -->
            <div class="logoutsection">
                <a href="php/logout.php" class="logout-btn">
                    <i class='bx bx-log-out'></i> Logout
                </a>
            </div>
        </nav>


        <!-- Content Sections -->
        <main class="content">
            <section id="Home" class="section active">
                <div id="home">
                    <h1 class="main-heading">Welcome to <?php echo $clgname ?></h1>
                    <p class="paragraph">Event Auro is your comprehensive platform for managing and organizing events efficiently. With our intuitive interface and powerful features, you can create, manage, and track events with ease.Whether you're organizing a small workshop or a large conference, Event Auro provides all the tools you need to ensure your event runs smoothly and successfully.</p>
                    <button class="cta-button" onclick="showEventCreateForm()">Create Events</button>
                </div>
                
                <!-- Create Event Page Content -->

                <div class="form-container" id="formContainer" style="display: none;font-weight: 0;width: 500px;">
                    <span class="close-icon" id="closeIcon"><button style="background: none;font-size: 30px;color: #000;padding: 0 0;" onclick="showHome()">×</button></span>
                    <h2>Create Events</h2>
                    <form id="createEventForm" class="event-form" method="post">
                        <div class="form-group">
                            <label for="eventName">Event Name</label>
                            <input type="text" id="eventName" name="eventName" placeholder="Enter Event Name">
                        </div>
                        <div class="form-group">
                            <label for="eventOrganizer">Event Organizer</label>
                            <input type="text" id="eventOrganizer" name="eventOrganizer" placeholder="Enter Event Organizer Name">
                        </div>
                        <div class="form-group">
                            <label for="eventType">Event Type</label>
                            <select id="eventType" name="eventType">
                                <option value="">Select Event Type</option>
                                <option value="conference">Conference</option>
                                <option value="workshop">Workshop</option>
                                <option value="seminar">Seminar</option>
                                <option value="symposium">Symposium</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="eventCode">Event Code</label>
                            <input type="text" id="eventCode" name="eventCode" placeholder="Enter Event Code">
                        </div>
                        <div class="form-group">
                            <label for="eventDate">Event Date</label>
                            <input type="date" id="eventDate" name="eventDate" placeholder="Enter Event Date">
                        </div>
                        <div class="form-group">
                            <label for="eventLocation">Event Location</label>
                            <input type="text" id="eventLocation" name="eventLocation" placeholder="Enter Event Location">
                        </div>  
                        <div class="form-group">
                            <label for="eventTime">Event Starting Time</label>
                            <input type="time" id="eventStartTime" name="eventStartTime" placeholder="Enter Event Starting Time">
                        </div>
                        <div class="form-group">
                            <label for="eventTime">Event Ending Time</label>
                            <input type="time" id="eventEndTime" name="eventEndTime" placeholder="Enter Event Ending Time">
                        </div>           
                        <div class="form-group">
                            <label for="maxParticipants">Maximum Participants</label>
                            <input type="number" id="maxParticipants" name="maxParticipants" placeholder="Enter Maximum Participants">
                        </div>
                        <div class="form-actions">
                            <input type="submit" value="Create Event" class="btn btn-primary" name="send">
                            <input type="reset" class="btn btn-secondary" id="cancelEventBtn" style="margin-left: 15px;" value="Clear">
                        </div>
                    </form>
                </div>
            </section>

            <!-- Event Section Start  -->

            <section id="events" class="section">
                <div class="button-container" id="buttonContainer">
                    <button class="action-btn generate-btn" onclick="showEventSchedule()">
                        <i class='bx bxs-user icons'></i>
                        <span class="btn-icon"></span>
                        Event Participants
                    </button>
                    <button class="action-btn upload-btn" onclick="showParticipants()">
                        <i class='bx bxs-calendar-edit icons'></i>
                        <span class="btn-icon"></span>
                        Event Schedules
                    </button>
                </div>

                <div class="schedule-container" id="participantsschedule" style="display: none;">
                        <div class="title-with-back">
                            <h1 style="font-size: 3rem;margin-left: 400px;margin-top: 40px;color: #fff;font-family: 'Beatrix Antiqua', sans-serif;">Event Schedule</h1>
                            <button class="back-btn" onclick="showEvent()" style="padding: 15px 25px;margin-right: 50px;background:#130F40;">
                            <i class='bx bx-arrow-back'></i>  Back
                            </button>
                        </div>
                        <div class="schedule-table" style="margin-left: -30px;">
                        <?php
                        include("php/config.php");
                        $query = "SELECT ID,Eventname,Eventorganizer,Eventcode,Eventdate,Eventlocation,Eventstartingtime,Eventendingtime,Maximumparticipants FROM `events`";
                        $result = mysqli_query($db, $query);
                        $numrow = mysqli_num_rows($result);
                        if($numrow>0)
                        {
                            echo '<table class="eventresult">';
                            echo '<tr>';
                            echo '<th>S.NO</th>';
                            echo '<th>Event Name</th>';
                            echo '<th>Event Organizer</th>';
                            echo '<th>Event Code</th>';
                            echo '<th>Event Date</th>';
                            echo '<th>Event Location</th>';
                            echo '<th>Starting Time</th>';
                            echo '<th>Ending Time</th>';
                            echo '<th>Maximum Participants</th>';
                            echo '<th>Update</th>';
                            echo '</tr>';
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '<tr>';
                                echo '<td>' . $row['ID'] . '</td>';
                                echo '<td>' . $row['Eventname'] . '</td>';
                                echo '<td>' . $row['Eventorganizer'] . '</td>';
                                echo '<td>' . $row['Eventcode'] . '</td>';
                                echo '<td>' . $row['Eventdate'] . '</td>';
                                echo '<td>' . $row['Eventlocation'] . '</td>';
                                echo '<td>' . $row['Eventstartingtime'] . '</td>';
                                echo '<td>' . $row['Eventendingtime'] . '</td>';
                                echo '<td>' . $row['Maximumparticipants'] . '</td>'; ?>
                                <td><a href="update.php?updateid=<?php echo $row['ID'] ?>">Edit</a></td>
                               <?php
                                 echo '</tr>';
                            }
                            echo '</table>';
                        }else{
                            echo 'Record not found';
                        }
                    ?>
                    </div>
                </div>

                <div class="schedule-container" id="eventschedule" style="display: none;">
                    <div class="title-with-back">
                        <h1 style="font-size: 3rem;margin-left: 400px;margin-top: 40px;color: #fff;font-family: 'Beatrix Antiqua', sans-serif;">Event Participants</h1>
                        <button class="back-btn" onclick="showEvent()" style="padding: 15px 25px;margin-right: 50px;background:#130F40;">
                        <i class='bx bx-arrow-back'></i>  Back</button>
                    </div>
                    <div class="schedule-table" style="margin-left: -30px;">
                        <?php
                            include("php/config.php");
                            $query = "SELECT * FROM `registration`";
                            $result = mysqli_query($db, $query);
                            $numrow = mysqli_num_rows($result);
                            if($numrow>0)
                            {
                                echo '<table class="eventresult">';
                                echo '<tr>';
                                echo '<th>S.NO</th>';
                                echo '<th>Student Name</th>';
                                echo '<th>Department Name</th>';
                                echo '<th>College Name</th>';
                                echo '<th>Email</th>';
                                echo '<th>Phone Number</th>';
                                echo '<th>Event Name</th>';
                                echo '</tr>';
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo '<tr>';
                                    echo '<td>' . $row['ID'] . '</td>';
                                    echo '<td>' . $row['Studentname'] . '</td>';
                                    echo '<td>' . $row['Departmentname'] . '</td>';
                                    echo '<td>' . $row['Collegename'] . '</td>';
                                    echo '<td>' . $row['Email'] . '</td>';
                                    echo '<td>' . $row['Phonenumber'] . '</td>';
                                    echo '<td>' . $row['Event'] . '</td>';
                                    echo '</tr>';
                                }
                                echo '</table>';

                            }else{
                                echo 'Record not found';
                            }
                        ?>
                    </div>
                </div>
            </section>

            
                <!-- Set Rules Page Content -->
                <section id="setrules" class="section">

    <div class="form-container" id="ruleformContainer" style="top: 30px;width: 500px;">
        <span class="close-icon" id="closeIcon2">×</span>
        <h2>Set Rules</h2>
        <form id="contactForm" method="post">
        <div class="form-group">
                        <label for="eventname">Select Event</label>
                    <select id="eventname" name="eventname">
                        <option value="">-- Select an Event --</option>
                        <?php
                             include("php/config.php");

                                $eventquery = "SELECT Eventname FROM `events`";

                                $eventresult = mysqli_query($db, $eventquery);
                                $eventnumrows = mysqli_num_rows($eventresult);
                                if($eventnumrows>0)
                                {
                                    while ($eventrows = mysqli_fetch_assoc($eventresult)) {
                                        // echo '<ul>';
                                        echo '<option value="' . $eventrows['Eventname'] .                          '">' . $eventrows['Eventname'] . '</option>';
                                        // echo '</ul>';
                                    }
                                }else
                                {
                                    echo 'No records found';
                                }
                            ?>
                    </select>
                        </div>
            <div class="form-group">
                <label for="name">Topic Name</label>
                <input type="text" id="topicname" name="topicname" placeholder="Enter Topic Name">
            </div>
            <div class="form-group">
                <label for="name">Time Duration</label>
                <input type="text" id="time" name="time" placeholder="Enter Time Duration">
            </div>
            <div class="form-group">
                <label for="name">No of Participants</label>
                <input type="number" id="participants" name="participants" placeholder="Enter No of Participants">
            </div>
            <div class="form-group">
                <label for="message">Prelims</label>
                <input type="text" id="prelims" name="prelims" placeholder="Enter Prelims details">
            </div>
            <div class="form-actions">
                <input type="submit" value="Set Rules" class="btn btn-primary" name="rulessend">
                <input type="reset" class="btn btn-secondary" id="cancelEventBtn" style="margin-left: 15px;" value="Clear">
            </div>
        </form>
    </div>
            </section>

            <section id="attendance" class="section">
                <div class="form-container" id="attendanceformContainer" style="width: 500px;">
                    <span class="close-icon" id="closeIcon3">×</span>
                    <h2 style="font-size: 20px;">Participants Attendance</h2>
                    <form id="AttendanceForm" class="event-form" method="post">
                        <div class="form-group">
                        <label for="selectEvent">Select Event</label>
                    <select id="selectevent" name="selectevent" required>
                        <option value="">-- Select an Event --</option>
                        <?php
                             include("php/config.php");

                                $eventquery = "SELECT Eventname FROM `events`";

                                $eventresult = mysqli_query($db, $eventquery);
                                $eventnumrows = mysqli_num_rows($eventresult);
                                if($eventnumrows>0)
                                {
                                    while ($eventrows = mysqli_fetch_assoc($eventresult)) {
                                        // echo '<ul>';
                                        echo '<option value="' . $eventrows['Eventname'] .                          '">' . $eventrows['Eventname'] . '</option>';
                                        // echo '</ul>';
                                    }
                                }else
                                {
                                    echo 'No records found';
                                }
                            ?>
                    </select>
                        </div>
                        <div class="form-group">
                            <label for="eventName">Participant Name</label>
                            <input type="text" id="participantname" name="participantname" placeholder="Enter Participant Name">
                        </div>
                        <div class="form-group">
                            <label for="Date">Date</label>
                            <input type="date" id="Date" name="Date" placeholder="Enter Date">
                        </div>
                        <div class="form-group">
                            <label for="attendanceStatus">Attendance Status</label>
                            <select id="attendancestatus" name="attendancestatus">
                                <option value="">Select status</option>
                                <option value="present">Present</option>
                                <option value="absent">Absent</option>
                                <option value="late">Late</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="eventOrganizer">Event Organizer</label>
                            <input type="text" id="eventOrganizer" name="eventOrganizer" placeholder="Enter Event Organizer Name">
                        </div>
                        <div class="form-group">
                            <label for="eventCode">Event Code</label>
                            <input type="text" id="eventCode" name="eventCode" placeholder="Enter Event Code">
                        </div>
                        <div class="form-actions">
                            <input type="submit" value="Submit" class="btn btn-primary" name="attendancesend">
                            <input type="reset" class="btn btn-secondary" id="cancelEventBtn" style="margin-left: 15px;" value="Clear">
                        </div>
                    </form>
                </div>
            </section>

            <!-- Certificate section  -->

            <section id="certificategeneration" class="section" style="padding-top: 50px;">
            <!-- Initial buttons -->
                <div class="button-container" id="buttonContainer">
                    <button class="action-btn generate-btn" onclick="showGenerateForm()">
                        <span class="btn-icon">📄</span>
                        Generate Certificate
                    </button>
                    <button class="action-btn upload-btn" onclick="showUploadCertificate()">
                        <span class="btn-icon">📤</span>
                        Upload Certificate
                    </button>
                </div>

                <!-- Certificate Generation Form (initially hidden) -->
                    <div class="container">
                        <div class="form-section" id="formSection" style="background: #fff;display: none;height: 880px;">
                            <h2 style="font-size: 20px;">Certificate Generator</h2>
                            <form id="certificateForm">
                            <div class="form-group">
                                <label for="event-type">Select Event</label>
                                <select id="selectEvent" name="selectEvent">
                                    <option value="" style="font-size:15px;">-- Select an Event --</option>
                                    <?php
                                        include("php/config.php");
                                            $eventquery = "SELECT Eventname FROM `events`";
                                            $eventresult = mysqli_query($db, $eventquery);
                                            $eventnumrows = mysqli_num_rows($eventresult);
                                            if($eventnumrows>0)
                                            {
                                                while ($eventrows = mysqli_fetch_assoc($eventresult)) {
                                                    echo '<option value="' . $eventrows['Eventname'] .                          '">' . $eventrows['Eventname'] . '</option>';
                                                }
                                            }else
                                            {
                                                echo 'No records found';
                                            }
                                        ?>
                                </select>
                            </div>
                                <div class="form-group">
                                    <label for="participantName">Participant Name</label>
                                    <input type="text" id="participantName" name="participantName" placeholder="Enter Participant Name">
                                </div>
                                <div class="form-group">
                                    <label for="participantclgName">Participant College Name</label>
                                    <input type="text" id="participanclgName" name="participanclgName" placeholder="Enter Participant College Name">
                                </div>
                                <div class="form-group">
                                    <label for="certificateType">Certificate Type</label>
                                    <select id="certificateType" name="certificateType">
                                        <option value="">Choose an Type</option>
                                        <option value="Participated">Participated</option>
                                        <option value="Completed">Completed</option>
                                        <option value="Won 1st Prize">Won 1st Prize</option>
                                        <option value="Won 2nd Prize">Won 2nd Prize</option>
                                        <option value="Won 3rd Prize">Won 3rd Prize</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="issueDate">Issue Date</label>
                                    <input type="date" id="issueDate" name="issueDate">
                                </div>
                                <div class="form-group">
                                    <label for="organizersignature">Organizer Signature</label>
                                    <input type="file" id="organizersignature" accept="image/*">
                                </div>
                                <div class="form-group">
                                    <label for="principalsignature">Principal Signature</label>
                                    <input type="file" id="principalsignature" accept="image/*">
                                </div>
                                <div class="form-buttons">
                                    <button type="submit" class="action-btn generate-btn">Generate Certificate</button>
                                </div>
                            </form>
                        </div>
                
                        <div class="certificate-section" id="certificateSection" style="margin-right: -200px;margin-left: 50px;display: none;">
                            <div id="certificate" class="certificate">
                                <div class="certificate-header">
                                    <h1>Certificate of Achievement</h1>
                                </div>
                                <div class="certificate-body" >
                                    <h5>This certificate is proudly presented to</h5>
                                    <p>&nbsp;&nbsp;Mr. / Mrs./ <b id="certificateName" class="stu-name">[Student name]</b>&nbsp;of&nbsp;<b id="certificateclgName">[student clg name]</b> has <b id="certificateTypeText">[Certificate Type]</b> in a <b id="certificateEvent">[event type]</b> organized by <?php echo $departmentname ?> , <?php echo $clgname ?> on <span id="certificateDate">[Date]</span>.</p>
                                </div>
                                <div class="certificate-footer">
                                    <div class="organizersignature-section">
                                        <img id="organizersignatureImage" src="" alt="Signature">
                                        <p>Head of Event</p>
                                    </div>
                                    <div class="principalsignature-section">
                                        <img id="principalsignatureImage" src="" alt="Signature">
                                        <p>Principal</p>
                                    </div>
                                </div>
                            </div>
                            <div class="certificate-buttons">
                                <button id="download" class="download-btn">Download Certificate</button>
                                <button class="back-btn" onclick="hideCertificate()">Back to Menu</button>
                            </div>
                            <div id="certificate" style="display: none;">Your Certificate Content</div>
                        </div> 

                        <!-- Upload Certificate Display (initially hidden) -->

                        <div class="form-section" id="uploadForm" style="background: #fff;display: none;left: 30%;width: 450px;height: 770px;top: 20px;">
                            <h2 style="font-size: 20px;">Upload Certificate</h2>
                            <form id="certificateForm" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="event-type">Select Event</label>
                                <select id="selectEvent" name="selectEvent">
                                    <option value="">-- Select an Event --</option>
                                    <?php
                                        include("php/config.php");
                                            $eventquery = "SELECT Eventname FROM `events`";
                                            $eventresult = mysqli_query($db, $eventquery);
                                            $eventnumrows = mysqli_num_rows($eventresult);
                                            if($eventnumrows>0)
                                            {
                                                while ($eventrows = mysqli_fetch_assoc($eventresult)) {
                                                    echo '<option value="' . $eventrows['Eventname'] .                          '">' . $eventrows['Eventname'] . '</option>';
                                                }
                                            }else
                                            {
                                                echo 'No records found';
                                            }
                                        ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="eventCode">Event Code</label>
                                <input type="text" id="eventCode" name="eventCode" placeholder="Enter Event Code">
                            </div>
                                <div class="form-group">
                                    <label for="participantName">Participant Name</label>
                                    <input type="text" id="participantName" name="participantName" placeholder="Enter Participant Name">
                                </div>
                                <div class="form-group">
                                    <label for="participantclgName">Participant College Name</label>
                                    <input type="text" id="participanclgName" name="participanclgName" placeholder="Enter Participant College Name">
                                </div>
                                <div class="form-group">
                                    <label for="certificateType">Certificate Type</label>
                                    <select id="certificateType" name="certificateType">
                                        <option value="">Choose an Type</option>
                                        <option value="Participated">Participated</option>
                                        <option value="Completed">Completed</option>
                                        <option value="Won 1st Prize">Won 1st Prize</option>
                                        <option value="Won 2nd Prize">Won 2nd Prize</option>
                                        <option value="Won 3rd Prize">Won 3rd Prize</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="certificateimage">Select Certificate</label>
                                    <input type="file" id="certificateimage" name="certificateimage" accept="image/*">
                                </div>
                                <div class="certificate-buttons">
                                    <button type="submit" name="upload" id="download" class="download-btn" style="padding: 20px 20px;">Upload Certificate</button>
                                    <button class="back-btn" onclick="hideCertificate()">Back to Menu</button>
                                </div>
                            </form>
                            <?php 

                                include("php/config.php");
                                if(isset($_POST['upload'])){
                                    $Eventname = $_POST['selectEvent'];
                                    $Eventcode = $_POST['eventCode'];
                                    $Participantname = $_POST['participantName'];
                                    $Participanclgname = $_POST['participanclgName'];
                                    $Certificatetype = $_POST['certificateType'];
                                    $filename = $_FILES['certificateimage']['name'];
                                    $tempname = $_FILES['certificateimage']['tmp_name'];
                                    $folder = 'certificates/'.$filename;

                                    if(empty($Eventname) || empty($Eventcode) || empty($Participantname) || empty($Participanclgname) || empty($Certificatetype) || empty($filename))
                                    {
                                        echo "<script>alert('Certificate Uploaded failed. Please fill the option...!')</script>";
                                    }
                                    else
                                    {
                                        mysqli_query($db, "INSERT INTO `certificates`(Eventname, Eventcode, Participantname, Participantclgname, Certificatetype, Certificate) VALUES('$Eventname', '$Eventcode', '$Participantname', '$Participanclgname', '$Certificatetype', '$filename')") or die('query failed');

                                        if(move_uploaded_file($tempname, $folder)){
                                            echo "<script>alert('Certificate Uploaded successfully...!')</script>";
                                        } else {
                                            echo "<script>alert('Certificate Uploaded failed...!')</script>";
                                        }
                                        
                                    }
                                    }              
                                ?>
                        </div>
                    </div>
                </section>

    <!-- Feedback section start  -->

        <section id="feedbacks" class="section" style="    padding: 0;min-height: 100vh;">
        <div class="button-container" id="feedbackbuttonContainer">
                    <button class="action-btn generate-btn" onclick="showParticipantFeedbacks()">
                        <span class="btn-icon">                        <i class='bx bx-message-dots icons'></i>                                
                        </span>
                        Participants Feedbacks
                    </button>
                    <button class="action-btn upload-btn" onclick="showReportForm()">
                        <i class='bx bxs-edit icons'></i>
                        <span class="btn-icon"></span>
                        Give Feedbacks & Report
                    </button>
        </div>
            <div class="schedule-container" id="Participants-Feedbacks" style="display: none;">
                <div class="title-with-back">
                    <h1 style="font-size: 3rem;margin-left: 300px;margin-top: 40px;color: #fff;font-family: 'Beatrix Antiqua', sans-serif;">Participants Feedbacks</h1>
                    <button class="back-btn" onclick="showFeedback()" style="padding: 15px 25px;margin-right: 100px;background:#130F40;">
                    <i class='bx bx-arrow-back'></i>  Back
                    </button>
                </div>
                <div class="schedule-table" style="margin-left: -30px;">
                    <?php
                        include("php/config.php");

                        $feedbackquery = "SELECT ID,Participant_Name,College_name,Event_name,Feedbacks FROM `feedbacks`";

                        $feedbackresult = mysqli_query($db, $feedbackquery);
                        $feedbacknumrow = mysqli_num_rows($feedbackresult);
                        if($feedbacknumrow>0)
                        {
                            echo '<table class="eventresult">';
                            echo '<tr>';
                            echo '<th>S.NO</th>';
                            echo '<th>Participant Name</th>';
                            echo '<th>College Name</th>';
                            echo '<th>Event Name</th>';
                            echo '<th>Feedbacks</th>';
                            echo '</tr>';
                            while ($rows = mysqli_fetch_assoc($feedbackresult)) {
                                echo '<tr>';
                                echo '<td>' . $rows['ID'] . '</td>';
                                echo '<td>' . $rows['Participant_Name'] . '</td>';
                                echo '<td>' . $rows['College_name'] . '</td>';
                                echo '<td>' . $rows['Event_name'] . '</td>';
                                echo '<td>' . $rows['Feedbacks'] . '</td>';
                                echo '</tr>';
                            }
                            echo '</table>';

                        }else{
                            echo 'Record not found';
                        }
                    ?>
                </div>
            </div>

            <div class="feedback-container" id="Reports" style="display: none;">
                <div class="title-with-back">
                    <h1 style="font-size: 35px;margin-left:10px;color: #fff;">Feedback & Report</h1>
                    <button class="back-btn" onclick="showfeedbacks()" style="padding: 15px 25px;background:#130F40;">
                    <i class='bx bx-arrow-back'></i> Back
                    </button>
                </div>
                
                <div class="feedback-box">
                    <div class="feedback-content">
                        <h2>Share Your Experience</h2>
                        <form id="feedbackForm" method="post">
                            <div class="form-group">
                                <label for="collegename">College Name</label>
                                <input type="text" id="collegename"  
                                    placeholder="Enter your College Name" name="collegename">
                            </div>
                            <div class="form-group">
                                <label for="location">Location</label>
                                <input type="text" id="location"  
                                    placeholder="Enter your District & State Name" name="location">
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email"  
                                    placeholder="Enter your Gmail Address" name="email">
                            </div>
                            <div class="form-group">
                                <label for="feedbackContent">Your Feedback</label>
                                <textarea id="feedbackContent" rows="5"  
                                        placeholder="Please share your thoughts about the services..." name="feedbacks"></textarea>
                            </div>
                                <input type="submit" value="Submit Feedbacks" class="submit-btn" name="reports" >
                            
                        </form>

                        <?php 
                                //  Feedback Form Backend code

                            if(isset($_POST['reports'])){
                                $Collegename = $_POST['collegename'];
                                $Location = $_POST['location'];
                                $Email = $_POST['email'];
                                $Feedbacks = $_POST['feedbacks'];

                                if(empty($Collegename) || empty($Location) || empty($Email) || empty($Feedbacks))
                                {
                                    echo "<script>alert('Feedbacks Sended failed. Please fill the option...!')</script>";
                                }
                                else
                                {
                                    mysqli_query($db, "INSERT INTO `reports`(Collegename, Location, Email, Reports) VALUES('$Collegename', '$Location', '$Email', '$Feedbacks')") or die('query failed');
                                    echo "<script>alert('Feedbacks Successfully Sended...!')</script>";
                                }
                            }

                        ?>
                    </div>
                </div>
        </div>
            
        </main>
    </div>
    
    
    
    
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    
    
    <script>
        document.getElementById('download').addEventListener('click', () => {
        const certificateDiv = document.getElementById('certificate');
        html2canvas(certificateDiv).then(canvas => {
          const link = document.createElement('a');
          link.download = 'certificate.png';
          link.href = canvas.toDataURL();
          link.click();
        });
      });
        document.addEventListener('DOMContentLoaded', () => {
    // Get all navigation links
    const navLinks = document.querySelectorAll('.nav-links li');
    const eventlinks = document.querySelectorAll('.content button');
    const sections = document.querySelectorAll('.section');

    // Function to switch content
    function switchContent(sectionId) {
        // Remove active class from all sections and nav links
        sections.forEach(section => section.classList.remove('active'));
        navLinks.forEach(link => link.classList.remove('active'));
        // eventlinks.forEach(link => link.classList.remove('active'));

        // Add active class to selected section and nav link
        document.getElementById(sectionId).classList.add('active');
        document.querySelector(`[data-section="${sectionId}"]`).classList.add('active');
    }

    // Add click event listeners to all nav links
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            const sectionId = link.getAttribute('data-section');
            switchContent(sectionId);
        });
    });
    // eventlinks.forEach(link => {
    //     link.addEventListener('click', () => {
    //         const sectionId = link.getAttribute('data-section');
    //         switchContent(sectionId);
    //     });
    // });
}); 


const formContainer = document.getElementById('formContainer');
const ruleformContainer = document.getElementById('ruleformContainer');
const attendanceformContainer = document.getElementById('attendanceformContainer');
const closeIcon = document.getElementById('closeIcon');
const closeIcon2 = document.getElementById('closeIcon2');
const closeIcon3 = document.getElementById('closeIcon3');
const createEventForm = document.getElementById('createEventForm');
const contactForm = document.getElementById('contactForm');
const AttendanceForm = document.getElementById('AttendanceForm');


closeIcon.addEventListener('click', () => {
    formContainer.classList.add('hidden');
});
closeIcon2.addEventListener('click', () => {
    ruleformContainer.classList.add('hidden');
});
closeIcon3.addEventListener('click', () => {
    attendanceformContainer.classList.add('hidden');
});

//createEventForm.addEventListener('submit', (e) => {
  //  e.preventDefault();
    // Handle form submission here
    //formContainer.classList.add('hidden');
// });

// contactForm.addEventListener('submit', (e) => {
//     e.preventDefault();
//     // Handle form submission here
//     alert('Rules Setted successfully!');
//     ruleformContainer.classList.add('hidden');
// });

// AttendanceForm.addEventListener('submit', (e) => {
//     e.preventDefault();
//     // Handle form submission here
//     alert('Attendance Recorded successfully!');
//     attendanceformContainer.classList.add('hidden');
// });

// Logout button functionality
document.querySelector('.logout-btn').addEventListener('click', function() {
    // Add your logout logic here
    alert('Logging out...');
});
function showEventCreateForm(){
    document.getElementById('formContainer').style.display = 'block';
    document.getElementById('home').style.display = 'none';
}
function showHome()
{
    document.getElementById('formContainer').style.display = 'none';
    document.getElementById('home').style.display = 'block'; 
}
function showEventSchedule()
{
    document.getElementById('buttonContainer').style.display = 'none';
    document.getElementById('participantsschedule').style.display = 'none';
    document.getElementById('eventschedule').style.display = 'block';
}
function showParticipants()
{
    document.getElementById('buttonContainer').style.display = 'none';
    document.getElementById('participantsschedule').style.display = 'block';
}
function showEvent()
{
    document.getElementById('buttonContainer').style.display = 'flex';
    document.getElementById('eventschedule').style.display = 'none';
    document.getElementById('participantsschedule').style.display = 'none';
}

function showGenerateForm() {
    document.getElementById('buttonContainer').style.display = 'none';
    document.getElementById('formSection').style.display = 'block';
    document.getElementById('certificateSection').style.display = 'block';
}
function hideCertificate() {
    document.getElementById('certificateSection').style.display = 'none';
    document.getElementById('formSection').style.display = 'none';
    document.getElementById('uploadForm').style.display = 'none';
    document.getElementById('buttonContainer').style.display = 'flex';
}
function showUploadCertificate() {
    document.getElementById('buttonContainer').style.display = 'none';
    document.getElementById('uploadForm').style.display = 'block';
}
function showParticipantFeedbacks()
{
    document.getElementById('feedbackbuttonContainer').style.display = 'none';
    document.getElementById('Participants-Feedbacks').style.display = 'block';
}
function showFeedback()
{
    document.getElementById('feedbackbuttonContainer').style.display = 'flex';
    document.getElementById('Participants-Feedbacks').style.display = 'none';
    document.getElementById('Reports').style.display = 'none';
}
function showReportForm()
{
    document.getElementById('feedbackbuttonContainer').style.display = 'none';
    document.getElementById('Reports').style.display = 'block';
}
function showfeedbacks()
{
    document.getElementById('feedbackbuttonContainer').style.display = 'flex';
    document.getElementById('Participants-Feedbacks').style.display = 'none';
    document.getElementById('Reports').style.display = 'none';
}

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('certificateForm');
    // const downloadBtn = document.getElementById('downloadBtn');
    const organizersignatureInput = document.getElementById('organizersignature');
    const principalsignatureInput = document.getElementById('principalsignature');
    const organizersignatureImage = document.getElementById('organizersignatureImage');
    const principalsignatureImage = document.getElementById('principalsignatureImage');

    // Handle signature image preview
    organizersignatureInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                organizersignatureImage.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    principalsignatureInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                principalsignatureImage.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    // Handle form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        generateCertificate();
    });

    // Handle download button click
    // downloadBtn.addEventListener('click', function() {
    //     downloadCertificate();
    // });

    function generateCertificate() {
        // Get form values
        const selectEvent = document.getElementById('selectEvent').value;
        const participantName = document.getElementById('participantName').value;
        const participanclgName = document.getElementById('participanclgName').value;
        const certificateType = document.getElementById('certificateType').value;
        const issueDate = document.getElementById('issueDate').value;

        // Update certificate content
        document.getElementById('certificateEvent').textContent = selectEvent;
        document.getElementById('certificateName').textContent = participantName;
        document.getElementById('certificateclgName').textContent = participanclgName;
        document.getElementById('certificateTypeText').textContent = certificateType;
        document.getElementById('certificateDate').textContent = formatDate(issueDate);

        // Show download button
        downloadBtn.style.display = 'block';
    }

    function formatDate(dateString) {
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        return new Date(dateString).toLocaleDateString('en-US', options);
    }

    // function downloadCertificate() {
    //     const element = document.getElementById('certificate');
    //     const opt = {
    //         margin: 1,
    //         filename: 'certificate.pdf',
    //         image: { type: 'jpeg', quality: 0.98 },
    //         html2canvas: { scale: 2 },
    //         jsPDF: { unit: 'in', format: 'a4', orientation: 'landscape' }
    //     };

    //     // Generate PDF
    //     html2pdf().set(opt).from(element).save();
    // }
});   

if( window.history.replaceState )
{
    window.history.replaceState( null, null, window.location.href );
}
    </script>
</body>
</html>