<?php
$host = "localhost";
$user = "root";      
$pass = "";         
$db   = "students";  

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection and handle error
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Processing...</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
if (isset($_POST['insert'])) {
    $student_id = $_POST['student_id'];
    $name       = $_POST['name'];
    $email      = $_POST['email'];
    $course     = $_POST['course'];
    $year       = $_POST['year'];

    $sql = "INSERT INTO students (student_id, name, email, course, year) VALUES (?, ?, ?, ?, ?)";
    
    // Prepare statement for security
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssi", $student_id, $name, $email, $course, $year);

    if ($stmt->execute()) {
        echo "<div class='message success'>Student inserted successfully!</div>";
    } else {
        echo "<div class='message error'>Error: " . $stmt->error . "</div>";
    }
    $stmt->close();
}

if (isset($_POST['update'])) {
    $student_id = $_POST['student_id'];
    $name       = $_POST['name'];
    $email      = $_POST['email'];
    $course     = $_POST['course'];
    $year       = $_POST['year'];

    $updates = [];
    $params = [];
    $types = '';

    if (!empty($name)) {
        $updates[] = "name=?";
        $params[] = $name;
        $types .= 's';
    }
    if (!empty($email)) {
        $updates[] = "email=?";
        $params[] = $email;
        $types .= 's';
    }
    if (!empty($course)) {
        $updates[] = "course=?";
        $params[] = $course;
        $types .= 's';
    }
    if (!empty($year)) {
        $updates[] = "year=?";
        $params[] = $year;
        $types .= 'i';
    }

    if (!empty($updates)) {
        $sql = "UPDATE students SET " . implode(", ", $updates) . " WHERE student_id=?";
        $stmt = $conn->prepare($sql);
        $params[] = $student_id;
        $types .= 'i';
        $stmt->bind_param($types, ...$params);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo "<div class='message success'>Student updated successfully!</div>";
            } else {
                echo "<div class='message error'>No student found with that ID or no new data provided.</div>";
            }
        } else {
            echo "<div class='message error'>Error: " . $stmt->error . "</div>";
        }
        $stmt->close();
    } else {
        echo "<div class='message error'>No data provided to update.</div>";
    }
}

$conn->close();
?>

<br>
<div class="form-actions">
    <a href='index.html'>Insert Student</a> | 
    <a href='update.html'>Update Student</a> | 
    <a href='students.php'>View Students</a>
</div>


</body>
</html>