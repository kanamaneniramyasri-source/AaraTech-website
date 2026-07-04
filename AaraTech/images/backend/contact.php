<?php
// images/backend/contact.php

// 1. Include the database connection file
include 'db.php'; 

// 2. Check if the form was actually submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 3. Grab and sanitize form inputs to prevent basic SQL Injection
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // 4. Construct the SQL query to insert into your table
    // (Make sure your table in the 'aaratech' database is named 'contact_submissions')
    $sql = "INSERT INTO contact_submissions (name, email, message) VALUES ('$name', '$email', '$message')";

    // 5. Run the query using the $conn variable from db.php
    if (mysqli_query($conn, $sql)) {
        // Success: Show an alert popup and redirect the user back to the front page
        echo "<script>
                alert('Thank you! Your message has been sent successfully.');
                window.location.href = '../../index.html'; 
              </script>";
    } else {
        // Error: Display the exact SQL error if something goes wrong
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
} else {
    // If someone tries to access this script URL directly, redirect them back to the form
    header("Location: ../../index.html");
    exit();
}
?>