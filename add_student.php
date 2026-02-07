<?php include 'db.php'; ?>
<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Add Student</h2>

<form method="post">
    <input type="text" name="name" placeholder="Student Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="department" placeholder="Department" required>
    <input type="number" name="year" placeholder="Year" required>
    <button type="submit" name="submit">Add Student</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $dept = $_POST['department'];
    $year = $_POST['year'];

    $query = "INSERT INTO students (name, email, department, year)
              VALUES ('$name', '$email', '$dept', '$year')";

    if (mysqli_query($conn, $query)) {
        echo "<p>Student added successfully!</p>";
    } else {
        echo "Error!";
    }
}
?>
</div>
</body>
</html>
