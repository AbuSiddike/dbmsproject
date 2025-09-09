<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_management";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$student_id = $name = $email = $phone = $course = $semester = "";
$success_msg = $error_msg = "";

// Process form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST['student_id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);
    $semester = trim($_POST['semester']);
    
    // Validate required fields
    if (empty($student_id) || empty($name) || empty($email) || empty($phone) || empty($course) || empty($semester)) {
        $error_msg = "Please fill in all required fields.";
    } else {
        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO students (student_id, name, email, phone, course, semester) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $student_id, $name, $email, $phone, $course, $semester);
        
        // Execute the statement
        if ($stmt->execute()) {
            $success_msg = "Student record added successfully!";
            // Clear form fields
            $student_id = $name = $email = $phone = $course = $semester = "";
        } else {
            $error_msg = "Error: " . $stmt->error;
        }
        
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Student Management System</h1>
            <p>Add New Student</p>
        </header>
        
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="add_student.php" class="active">Add Student</a></li>
                <li><a href="view_students.php">View Students</a></li>
                <li><a href="init_database.php">Initialize DB</a></li>
            </ul>
        </nav>
        
        <main>
            <div class="form-container">
                <h2>Add New Student</h2>
                
                <?php if (!empty($success_msg)): ?>
                    <div class="message success">
                        <?php echo $success_msg; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($error_msg)): ?>
                    <div class="message error">
                        <?php echo $error_msg; ?>
                    </div>
                <?php endif; ?>
                
                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <div class="form-group">
                        <label for="student_id">Student ID:*</label>
                        <input type="text" id="student_id" name="student_id" value="<?php echo $student_id; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="name">Full Name:*</label>
                        <input type="text" id="name" name="name" value="<?php echo $name; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email:*</label>
                        <input type="email" id="email" name="email" value="<?php echo $email; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone:*</label>
                        <input type="tel" id="phone" name="phone" value="<?php echo $phone; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="course">Course:*</label>
                        <select id="course" name="course" required>
                            <option value="">Select Course</option>
                            <option value="Computer Science" <?php if ($course == "Computer Science") echo "selected"; ?>>Computer Science</option>
                            <option value="Electrical Engineering" <?php if ($course == "Electrical Engineering") echo "selected"; ?>>Electrical Engineering</option>
                            <option value="Mechanical Engineering" <?php if ($course == "Mechanical Engineering") echo "selected"; ?>>Mechanical Engineering</option>
                            <option value="Civil Engineering" <?php if ($course == "Civil Engineering") echo "selected"; ?>>Civil Engineering</option>
                            <option value="Business Administration" <?php if ($course == "Business Administration") echo "selected"; ?>>Business Administration</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="semester">Semester:*</label>
                        <select id="semester" name="semester" required>
                            <option value="">Select Semester</option>
                            <option value="1" <?php if ($semester == "1") echo "selected"; ?>>1st Semester</option>
                            <option value="2" <?php if ($semester == "2") echo "selected"; ?>>2nd Semester</option>
                            <option value="3" <?php if ($semester == "3") echo "selected"; ?>>3rd Semester</option>
                            <option value="4" <?php if ($semester == "4") echo "selected"; ?>>4th Semester</option>
                            <option value="5" <?php if ($semester == "5") echo "selected"; ?>>5th Semester</option>
                            <option value="6" <?php if ($semester == "6") echo "selected"; ?>>6th Semester</option>
                            <option value="7" <?php if ($semester == "7") echo "selected"; ?>>7th Semester</option>
                            <option value="8" <?php if ($semester == "8") echo "selected"; ?>>8th Semester</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn">Add Student</button>
                </form>
            </div>
        </main>
        
        <footer>
            <p>&copy; 2025 Student Management System | DBMS Project</p>
        </footer>
    </div>
</body>
</html>
