
<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
}
include 'db.php';
// Year-wise data for chart
$chartResult = mysqli_query(
    $conn,
    "SELECT year, COUNT(*) as count FROM students GROUP BY year"
);

$years = [];
$counts = [];

while ($row = mysqli_fetch_assoc($chartResult)) {
    $years[] = "Year " . $row['year'];
    $counts[] = $row['count'];
}

// Total students
$totalStudents = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM students")
)['total'];

// Total departments
$totalDepartments = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(DISTINCT department) AS total FROM students")
)['total'];

// Year-wise count
$yearData = mysqli_query(
    $conn,
    "SELECT year, COUNT(*) AS count FROM students GROUP BY year"
);
?>


<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body>

<div class="container">
    <h1>📊 Admin Dashboard</h1>
    <p class="subtitle">Student Management Overview</p>

    <div class="stats">
        <div class="stat-card">
            <h2><?php echo $totalStudents; ?></h2>
            <p>Total Students</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $totalDepartments; ?></h2>
            <p>Departments</p>
        </div>
    </div>
<h3 style="margin-top:25px;">📈 Students per Year</h3>

<canvas id="yearChart" height="120"></canvas>

    <h3 style="margin-top:20px;">🎓 Year-wise Students</h3>
    <table>
        <tr>
            <th>Year</th>
            <th>Number of Students</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($yearData)) { ?>
        <tr>
            <td><?php echo $row['year']; ?></td>
            <td><?php echo $row['count']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <div class="card" style="margin-top:20px;">
        <a href="add_student.php" class="btn">➕ Add Student</a>
        <a href="view_students.php" class="btn btn-outline">📋 View Students</a>
        <a href="logout.php" class="btn">🚪 Logout</a>
    </div>
</div>
<script>
const ctx = document.getElementById('yearChart').getContext('2d');

const yearChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($years); ?>,
        datasets: [{
            label: 'Number of Students',
            data: <?php echo json_encode($counts); ?>,
            backgroundColor: '#667eea'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>


</body>
</html>
