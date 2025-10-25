<?php
session_start();
include('db.php');

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $father_name = trim($_POST['father_name']);
    $gender = $_POST['gender'];
    $religion = trim($_POST['religion']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $zip_code = trim($_POST['zip_code']);
    $country = trim($_POST['country']);
    $course = trim($_POST['course']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        // Check if email already exists
        $check_stmt = $conn->prepare("SELECT id FROM students WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $error = "This email is already registered. Please use a different email or login.";
        } else {
            // Email is unique, proceed with registration
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $conn->prepare("INSERT INTO students (first_name, last_name, father_name, gender, religion, address, city, state, zip_code, country, course, email, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->bind_param("sssssssssssss", $first_name, $last_name, $father_name, $gender, $religion, $address, $city, $state, $zip_code, $country, $course, $email, $password_hash);
            
            if ($stmt->execute()) {
                $success = "Registration successful!";
                // Optional: Auto-redirect to login page after 2 seconds
                header("refresh:2;url=student_dashboard.php");
            } else {
                $error = "Registration failed. Please try again.";
            }
            
            $stmt->close();
        }
        
        $check_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="assets/css/register.css">
</head>
<body>
    <div class="container">
        <h1>College Student Registration</h1>
        <form action="register.php" method="POST">
            <div>
                <label for="first_name">First Name *</label>
                <input type="text" id="first_name" name="first_name" required>
            </div>

            <div>
                <label for="last_name">Last Name *</label>
                <input type="text" id="last_name" name="last_name" required>
            </div>

            <div>
                <label for="father_name">Father's Name *</label>
                <input type="text" id="father_name" name="father_name" required>
            </div>

            <div>
                <label for="gender">Gender *</label>
                <div class="gender-options">
                    <label><input type="radio" name="gender" value="Male" required> Male</label>
                    <label><input type="radio" name="gender" value="Female" required> Female</label>
                </div>
            </div>

            <div>
                <label for="religion">Religion *</label>
                <input type="text" id="religion" name="religion" required>
            </div>

            <div>
                <label for="course">Course *</label>
                <input type="text" id="course" name="course" required>
            </div>

            <div>
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div>
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="full-row">
                <label for="address">Address *</label>
                <textarea id="address" name="address" required></textarea>
            </div>

            <div>
                <label for="city">City *</label>
                <input type="text" id="city" name="city" required>
            </div>

            <div>
                <label for="state">State *</label>
                <input type="text" id="state" name="state" required>
            </div>

            <div>
                <label for="zip_code">Zip Code *</label>
                <input type="text" id="zip_code" name="zip_code" required>
            </div>

            <div>
                <label for="country">Country *</label>
                <input type="text" id="country" name="country" required>
            </div>

            <div class="submit-btn">
                <button type="submit">Register</button>
            </div>
        </form>
    </div>
</body>
</html>
