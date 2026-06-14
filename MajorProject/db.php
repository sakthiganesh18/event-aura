<?php
$db = mysqli_Connect('localhost', 'root', '','project');
$con = mysqli_Connect('localhost', 'root', '','login');
if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>