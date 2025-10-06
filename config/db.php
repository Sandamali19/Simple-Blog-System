<?php
// Database එකට connect වෙන මූලික සැකසුම්
 $db_host = 'localhost';
 $db_user = 'root'; // XAMPP default user
 $db_pass = '';     // XAMPP default password is empty
 $db_name = 'my_blog';

// MySQLi object-oriented style එකෙන් connection එක හදනවා
 $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Connection එක බැරි වුනොත් error එකක් පෙන්නනවා
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>