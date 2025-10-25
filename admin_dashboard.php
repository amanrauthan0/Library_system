<?php
session_start();
include('db.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// Handle lending
if (isset($_POST['lend'])) {
    $book_id = $_POST['book_id'];
    $student_id = $_POST['student_id'];
    $due_date = date('Y-m-d', strtotime('+30 days'));
    
    $conn->query("INSERT INTO borrowed_books (book_id, student_id, borrow_date, due_date, status) VALUES ($book_id, $student_id, CURDATE(), '$due_date', 'borrowed')");
    $conn->query("UPDATE books SET available = 0 WHERE book_id = $book_id");
    header("Location: admin_dashboard.php");
    exit;
}

// Handle return
if (isset($_POST['return'])) {
    $borrow_id = $_POST['borrow_id'];
    $book_id = $_POST['book_id'];
    
    $conn->query("UPDATE borrowed_books SET status = 'returned', return_date = CURDATE() WHERE borrow_id = $borrow_id");
    $conn->query("UPDATE books SET available = 1 WHERE book_id = $book_id");
    header("Location: admin_dashboard.php");
    exit;
}

// Handle add book
if (isset($_POST['add_book'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $author = $conn->real_escape_string($_POST['author']);
    $isbn = $conn->real_escape_string($_POST['isbn']);
    
    $conn->query("INSERT INTO books (title, author, isbn, available) VALUES ('$title', '$author', '$isbn', 1)");
    header("Location: admin_dashboard.php");
    exit;
}

$books = $conn->query("SELECT * FROM books ORDER BY title");
$borrowed = $conn->query("SELECT b.*, s.first_name, s.last_name, s.email, bb.* FROM borrowed_books bb JOIN books b ON bb.book_id = b.book_id JOIN students s ON bb.student_id = s.id WHERE bb.status = 'borrowed'");
$students = $conn->query("SELECT id, first_name, last_name, email FROM students ORDER BY first_name");
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="assets/css/admin_dashboard.css">
  <script src="assets/js/admin.js"></script>
</head>
<body>
  <header>
    <h1>📚 Library Admin</h1>
    <a href="logout.php" class="btn">Logout</a>
  </header>

  <div class="container">
    <div class="tabs">
      <button class="tab active" onclick="showTab(0)">All Books</button>
      <button class="tab" onclick="showTab(1)">Borrowed Books</button>
      <button class="tab" onclick="showTab(2)">Add Book</button>
    </div>

    <!-- All Books -->
    <div class="content active">
      <h2>All Books</h2>
      <table>
        <tr><th>ID</th><th>Title</th><th>Author</th><th>ISBN</th><th>Status</th><th>Action</th></tr>
        <?php while($b = $books->fetch_assoc()): ?>
        <tr>
          <td>#<?= $b['book_id'] ?></td>
          <td><?= $b['title'] ?></td>
          <td><?= $b['author'] ?></td>
          <td><?= $b['isbn'] ?></td>
          <td><?= $b['available'] ? '<span class="badge badge-green">Available</span>' : '<span class="badge badge-red">Borrowed</span>' ?></td>
          <td>
            <?php if($b['available']): ?>
            <form method="POST" style="display:inline">
              <input type="hidden" name="book_id" value="<?= $b['book_id'] ?>">
              <select name="student_id" required style="width:200px;display:inline;padding:8px">
                <option value="">Select Student</option>
                <?php $students->data_seek(0); while($s = $students->fetch_assoc()): ?>
                <option value="<?= $s['id'] ?>"><?= $s['first_name'] ?> <?= $s['last_name'] ?></option>
                <?php endwhile; ?>
              </select>
              <button name="lend" class="btn" style="padding:8px 15px">Lend</button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </table>
    </div>

    <!-- Borrowed Books -->
    <div class="content">
      <h2>Currently Borrowed Books</h2>
      <table>
        <tr><th>Book</th><th>Student</th><th>Email</th><th>Borrowed</th><th>Due Date</th><th>Action</th></tr>
        <?php while($br = $borrowed->fetch_assoc()): ?>
        <tr>
          <td><?= $br['title'] ?></td>
          <td><?= $br['first_name'] ?> <?= $br['last_name'] ?></td>
          <td><?= $br['email'] ?></td>
          <td><?= date('M d, Y', strtotime($br['borrow_date'])) ?></td>
          <td><?= date('M d, Y', strtotime($br['due_date'])) ?></td>
          <td>
            <form method="POST" style="display:inline">
              <input type="hidden" name="borrow_id" value="<?= $br['borrow_id'] ?>">
              <input type="hidden" name="book_id" value="<?= $br['book_id'] ?>">
              <button name="return" class="btn btn-danger">Return</button>
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
      </table>
    </div>

    <!-- Add Book -->
    <div class="content">
      <h2>Add New Book</h2>
      <form method="POST">
        <label>Title</label>
        <input type="text" name="title" required>
        
        <label>Author</label>
        <input type="text" name="author" required>
        
        <label>ISBN</label>
        <input type="text" name="isbn" required>
        
        <button name="add_book" class="btn" style="margin-top:20px">Add Book</button>
      </form>
    </div>
  </div>
</body>
</html>