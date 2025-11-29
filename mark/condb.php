<?php
// dbconfig.php
$dbhost     = "localhost";
$dbusername = "u299560388_2568gp12";
$dbpassword = "Gp12@2478";
$dbname     = "u299560388_2568gp12";

$db = new mysqli($dbhost, $dbusername, $dbpassword, $dbname);
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}
$db->set_charset("utf8mb4");
?>