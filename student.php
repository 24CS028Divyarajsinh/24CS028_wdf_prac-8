<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "students";

// Connect to the database
$conn = new mysqli($host, $user, $pass, $db);

// Check connection and handle error
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// Fetch records from the students table
$sql = "SELECT * FROM students";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
  <title>Student Records</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
echo "<h2>Student Records</h2>";

if ($result && $result->num_rows > 0) {
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Year</th></tr>";
    
    // Loop through the results and display each row
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['student_id']."</td>
                <td>".$row['name']."</td>
                <td>".$row['email']."</td>
                <td>".$row['course']."</td>
                <td>".$row['year']."</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p class='message error'>No students found.</p>";
}

$conn->close();
?>

<br>
<div class="form-actions">
    <a href='index.html'>Insert Student</a> | 
    <a href='update.html'>Update Student</a>
</div>


</body>
</html>