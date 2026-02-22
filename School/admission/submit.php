<?php

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "college_db";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Form data collect
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$dob = $_POST['dob'];
$class_apply = $_POST['class_apply'];
$gender = $_POST['gender'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];
$address = $_POST['address'];
$previous_school = $_POST['previous_school'];

// Insert query
$sql = "INSERT INTO admissions 
(first_name, last_name, dob, class_apply, gender, email, mobile, address, previous_school)
VALUES 
('$first_name', '$last_name', '$dob', '$class_apply', '$gender', '$email', '$mobile', '$address', '$previous_school')";

if ($conn->query($sql) === TRUE) {
    echo "<script>
            alert('Admission Form Submitted Successfully!');
            window.location.href='admission.html';
          </script>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();

?>