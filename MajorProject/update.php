<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@100;300&display=swap');
@import url('https://fonts.googleapis.com/css?family=Poppins');
body {
    font-family: 'Roboto', sans-serif;
}
        .form-container {
            margin: 30px 0;
    left: 35%;
    position: relative;
    background-color: #eee;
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
    letter-spacing: 1px;
    font-family: 'Poppins', sans-serif;
}
.form-group {
    margin-bottom: 25px;
    margin-top: 20px;
}

label {
    display: block;
    margin-bottom: 5px;
    color: #333;
    font-size: 16px;
    letter-spacing: 1px;
    /* font-weight: bold; */
}

input {
    width: 100%;
    padding: 10px;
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
    </style>
</head>
<body>
    
            <!-- Create Event Create Page Content -->

                <div class="form-container" id="formContainer">
                    <h2>Update Events</h2>
                    <form id="createEventForm" class="event-form" method="POST">
                    <?php
                        include("php/config.php");
                        $id = $_GET['updateid'];
                        $query = mysqli_query($db, "select * from events where ID='$id'");
                        while($row = mysqli_fetch_assoc($query)) {
                    ?>
                        <div class="form-group">
                            <label for="eventName">Event Name</label>
                            <input type="text" id="eventName" name="eventName" value="<?php echo $row['Eventname'] ?>">
                        </div>
                        <div class="form-group">
                            <label for="eventOrganizer">Event Organizer</label>
                            <input type="text" id="eventOrganizer" name="eventOrganizer" value="<?php echo $row['Eventorganizer'] ?>">
                        </div>
                        <div class="form-group">
                            <label for="eventCode">Event Code</label>
                            <input type="text" id="eventCode" name="eventCode" value="<?php echo $row['Eventcode'] ?>">
                        </div>
                        <div class="form-group">
                            <label for="eventDate">Event Date</label>
                            <input type="date" id="eventDate" name="eventDate" value="<?php echo $row['Eventdate'] ?>">
                        </div>
                        <div class="form-group">
                            <label for="eventLocation">Event Location</label>
                            <input type="text" id="eventLocation" name="eventLocation" value="<?php echo $row['Eventlocation'] ?>">
                        </div>  
                        <div class="form-group">
                            <label for="eventTime">Event Starting Time</label>
                            <input type="time" id="eventStartTime" name="eventStartTime" value="<?php echo $row['Eventstartingtime'] ?>">
                        </div>
                        <div class="form-group">
                            <label for="eventTime">Event Ending Time</label>
                            <input type="time" id="eventEndTime" name="eventEndTime" value="<?php echo $row['Eventendingtime'] ?>">
                        </div>           
                        <div class="form-group">
                            <label for="maxParticipants">Maximum Participants</label>
                            <input type="number" id="maxParticipants" name="maxParticipants" value="<?php echo $row['Maximumparticipants'] ?>">
                        </div>
                        <?php } ?>
                        <div class="form-actions">
                            <input type="submit" value="Create Event" class="btn btn-primary" name="send">
                            <input type="reset" class="btn btn-secondary" id="cancelEventBtn" style="margin-left: 15px;" value="Clear">
                        </div>
                    </form>
                </div>
</body>
</html>