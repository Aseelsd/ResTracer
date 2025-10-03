<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "restraceradmins";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$username = $_POST["Username Or Email"];
$password = $_POST["Password"];

// Prepare and execute the SQL query
$sql = "INSERT INTO restraceradmins (Email, pass) VALUES ('$username', '$password')";
{
    print("<p> Could not execute query!</p>");
    die(mysqli_error($conn)."</body></html>");
    }
    print("<p> New record created successfully</p>");
    mysqli_close($conn);
?>