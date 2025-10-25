<?php
session_start();
if (isset($_SESSION['student'])) {
    header("Location: student_dashboard.php");
    exit;
}

$error = $_SESSION['login_error'] ?? '';
$saved_email = $_SESSION['login_email'] ?? '';
unset($_SESSION['login_error'], $_SESSION['login_email']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include('db.php');

    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$email || !$password) {
        $_SESSION['login_error'] = "Please provide both email and password.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['login_error'] = "Invalid email format.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM students WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                unset($user['password']);
                $_SESSION['student'] = $user;
                header("Location: student_dashboard.php");
                exit;
            } else {
                $_SESSION['login_error'] = "Incorrect password.";
            }
        } else {
            $_SESSION['login_error'] = "No account found with that email.";
        }
    }

    $_SESSION['login_email'] = $email;
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Login</title>
    <link rel="stylesheet" href="assets/css/student_login.css">
</head>
<body>
<div class="form-container">
    <h2>Student Login</h2>
    <?php if ($error): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($saved_email) ?>" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <p class="register-link">Don't have an account? <a href="register.php">Register here</a></p>
</div>
</body>
</html>
