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
    <title>View Students</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Student List</h2>

<table>
    <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Dept</th><th>Year</th><th>Action</th>
    </tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM students");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['department']}</td>
        <td>{$row['year']}</td>
        <td>
            <a href='edit_student.php?id={$row['id']}'>Edit</a> |
            <a href='delete_student.php?id={$row['id']}'>Delete</a>
        </td>
    </tr>";
}
?>

</table>
</div>
</body>
</html>
