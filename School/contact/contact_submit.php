<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "college_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$full_name = $_POST['full_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$department = $_POST['department'];
$message = $_POST['message'];

$sql = "INSERT INTO contact_messages 
(full_name, email, phone, department, message)
VALUES 
('$full_name', '$email', '$phone', '$department', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "<script>
            alert('Message Sent Successfully!');
            window.location.href='contact.html';
          </script>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();

?>