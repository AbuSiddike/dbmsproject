<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS student_management";
if ($conn->query($sql) === TRUE) {
    $message = "Database created successfully<br>";
} else {
    $message = "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db("student_management");

// Create table
$sql = "CREATE TABLE IF NOT EXISTS students (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    course VARCHAR(50) NOT NULL,
    semester INT(2) NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    $message .= "Table 'students' created successfully<br>";
} else {
    $message .= "Error creating table: " . $conn->error . "<br>";
}

// Insert sample data
$sql = "INSERT IGNORE INTO students (student_id, name, email, phone, course, semester) VALUES
('STU001', 'John Doe', 'john.doe@example.com', '123-456-7890', 'Computer Science', 3),
('STU002', 'Jane Smith', 'jane.smith@example.com', '098-765-4321', 'Electrical Engineering', 2),
('STU003', 'Robert Johnson', 'robert.j@example.com', '555-123-4567', 'Mechanical Engineering', 4)";

if ($conn->query($sql) === TRUE) {
    $affected_rows = $conn->affected_rows;
    if ($affected_rows > 0) {
        $message .= "Sample data inserted successfully ($affected_rows records)<br>";
    } else {
        $message .= "Sample data already exists or couldn't be inserted<br>";
    }
} else {
    $message .= "Error inserting sample data: " . $conn->error . "<br>";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Initialize Database</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Student Management System</h1>
            <p>Database Initialization</p>
        </header>
        
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="add_student.php">Add Student</a></li>
                <li><a href="view_students.php">View Students</a></li>
                <li><a href="init_database.php" class="active">Initialize DB</a></li>
            </ul>
        </nav>
        
        <main>
            <div class="form-container">
                <h2>Database Initialization</h2>
                
                <div class="message success">
                    <?php echo $message; ?>
                </div>
                
                <p>The database has been initialized with the following structure:</p>
                
                <div class="table-container">
                    <table>
                        <tr>
                            <th>Field</th>
                            <th>Type</th>
                            <th>Description</th>
                        </tr>
                        <tr>
                            <td>id</td>
                            <td>INT(6) UNSIGNED</td>
                            <td>Primary key, auto-increment</td>
                        </tr>
                        <tr>
                            <td>student_id</td>
                            <td>VARCHAR(20)</td>
                            <td>Unique student identifier</td>
                        </tr>
                        <tr>
                            <td>name</td>
                            <td>VARCHAR(100)</td>
                            <td>Student's full name</td>
                        </tr>
                        <tr>
                            <td>email</td>
                            <td>VARCHAR(100)</td>
                            <td>Student's email address</td>
                        </tr>
                        <tr>
                            <td>phone</td>
                            <td>VARCHAR(20)</td>
                            <td>Student's phone number</td>
                        </tr>
                        <tr>
                            <td>course</td>
                            <td>VARCHAR(50)</td>
                            <td>Course/Program name</td>
                        </tr>
                        <tr>
                            <td>semester</td>
                            <td>INT(2)</td>
                            <td>Current semester</td>
                        </tr>
                        <tr>
                            <td>registration_date</td>
                            <td>TIMESTAMP</td>
                            <td>Date of registration</td>
                        </tr>
                    </table>
                </div>
                
                <p>You can now <a href="add_student.php">add students</a> or <a href="view_students.php">view existing students</a>.</p>
            </div>
        </main>
        
        <footer>
            <p>&copy; 2025 Student Management System | DBMS Project</p>
        </footer>
    </div>
</body>
</html>
