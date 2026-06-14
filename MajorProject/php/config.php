<?php 

// Establish a connection to the database
$con = mysqli_connect('localhost', 'root', '','login');
$db = mysqli_connect('localhost', 'root', '','project');

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optionally, you can add a comment here to suggest using a different user for production
// Consider using a dedicated database user with limited privileges for security reasons.

?>
