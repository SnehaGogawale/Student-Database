<?php
include 'db.php';
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Edit Student</h2>

<form method="post">
    <input type="text" name="name" value="<?php echo $data['name']; ?>">
    <input type="email" name="email" value="<?php echo $data['email']; ?>">
    <input type="text" name="department" value="<?php echo $data['department']; ?>">
    <input type="number" name="year" value="<?php echo $data['year']; ?>">
    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $dept = $_POST['department'];
    $year = $_POST['year'];

    mysqli_query($conn,
        "UPDATE students SET
         name='$name', email='$email', department='$dept', year='$year'
         WHERE id=$id"
    );

    header("Location: view_students.php");
}
?>
</div>
</body>
</html>
