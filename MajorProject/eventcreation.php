
<?php
    include("php/config.php");

    $rulesquery = "SELECT Eventname,Topicname,Timeduration,No_of_participants,Prelims FROM `rules`";

    $rulesresult = mysqli_query($db, $rulesquery);
    $numrows = mysqli_num_rows($rulesresult);
    if($numrows>0)
    {
        while ($rows = mysqli_fetch_assoc($rulesresult)) {
            echo '<ul>';
            echo '<h1>' . $rows['Eventname'] . '</h1>';
            echo '<li>Topic Name: '.$rows['Topicname'].'</li>';
            echo '<li>Time Duration: '.$rows['Timeduration'].'</li>';
            echo '<li>No. of Participants: '.$rows['No_of_participants'].'</li>';
            echo '<li>Prelims: '.$rows['Prelims'].'</li>';
            echo '</ul>';
        }
    }else
    {
        echo 'No records found';
    }
?>