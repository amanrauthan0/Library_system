<?php
include('db.php'); // this should connect to your database

$username = 'admin';
$password = 'admin123'; // choose any password you want
$email = 'admin@example.com';

// Hash the password securely
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert into the database
$sql = "INSERT INTO admins (username, password, email, created_at)
        VALUES (?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $hashed_password, $email);

if ($stmt->execute()) {
    echo "✅ Admin added successfully!<br>";
    echo "Username: $username<br>Password: $password<br>";
} else {
    echo "❌ Error: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
