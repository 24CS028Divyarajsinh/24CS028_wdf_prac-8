<!DOCTYPE html>
<html>
<head>
  <title>StudentHub - Insert</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Insert Student</h2>
  <form method="POST" action="process.php">
    <label>Student ID:</label>
    <input type="number" name="student_id" required><br><br>

    <label>Name:</label>
    <input type="text" name="name" required><br><br>

    <label>Email:</label>
    <input type="email" name="email" required><br><br>

    <label>Course:</label>
    <input type="text" name="course" required><br><br>

    <label>Year:</label>
    <input type="number" name="year" required><br><br>

    <button type="submit" name="insert">Insert</button>

    <div class="form-actions">
      <a href="update.html">Update Student</a> | 
      <a href="students.php">View Students</a>
    </div>
  </form>
  
</body>
</html>