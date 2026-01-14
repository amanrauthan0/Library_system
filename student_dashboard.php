<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student'])) {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student']['id'];

//student info
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
if (!$student) { session_destroy(); header("Location: login.php"); exit; }
unset($student['password']);
$_SESSION['student'] = $student;

//borrowed books
$borrowed_stmt = $conn->prepare("
    SELECT b.title, b.author, bb.borrow_date, bb.due_date, bb.status
    FROM borrowed_books bb
    JOIN books b ON bb.book_id = b.book_id
    WHERE bb.student_id = ? AND bb.status = 'borrowed'
    ORDER BY bb.borrow_date DESC
");
$borrowed_stmt->bind_param("i", $student_id);
$borrowed_stmt->execute();
$borrowed_result = $borrowed_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Welcome <?= htmlspecialchars($student['first_name']) ?></title>
<link rel="stylesheet" href="assets/css/student_dashboard.css">

</head>
<body>
<div class="card">
    <div class="profile-side">
        <div class="avatar"><?= strtoupper(substr($student['first_name'],0,1) . substr($student['last_name'],0,1)) ?></div>
        <h2>Welcome, <?= htmlspecialchars($student['first_name']) ?>!</h2>
        <p><?= htmlspecialchars($student['course']) ?></p>
        <div style="font-size:13px;opacity:0.95;"><?= htmlspecialchars($student['email']) ?></div>
    </div>

    <div class="info">
        <h3>Student Details</h3>
        <div class="grid">
            <?php 
            $fields = ['Full Name' => $student['first_name'].' '.$student['last_name'],
                       "Father's Name" => $student['father_name'],
                       'Gender' => $student['gender'],
                       'Religion' => $student['religion'],
                       'City' => $student['city'],
                       'State' => $student['state'],
                       'Country' => $student['country'],
                       'ZIP Code' => $student['zip_code'],
                       'Email' => $student['email'],
                       'Course' => $student['course']];
            foreach($fields as $label => $value): ?>
            <div class="field">
                <div class="field-label"><?= $label ?></div>
                <div class="field-value"><?= htmlspecialchars($value) ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="bookinfo">
             <h3>My Borrowed Books</h3>
        <?php if ($borrowed_result->num_rows > 0): ?>
            <table class="books-table">
                <thead>
                    <tr><th>Title</th><th>Author</th><th>Borrowed</th><th>Due</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php while ($book = $borrowed_result->fetch_assoc()): 
                        $days_left = floor((strtotime($book['due_date']) - time()) / 86400); ?>
                    <tr>
                        <td><?= htmlspecialchars($book['title']) ?></td>
                        <td><?= htmlspecialchars($book['author']) ?></td>
                        <td><?= date('M d, Y', strtotime($book['borrow_date'])) ?></td>
                        <td><?= date('M d, Y', strtotime($book['due_date'])) ?></td>
                        <td>
                            <?php 
                            if ($days_left < 0) echo "<span class='status-badge due-soon'>Overdue ".abs($days_left)." days</span>";
                            elseif ($days_left <= 3) echo "<span class='status-badge due-soon'>Due in $days_left days</span>";
                            else echo "<span class='status-badge status-active'>Active</span>";
                            ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>You haven't borrowed any books yet. Visit the library to borrow books!</p>
        <?php endif; ?>
        </div>
       

        <a class="btn-secondary" href="logout.php">Log Out</a>
    </div>
</div>
</body>
</html>


