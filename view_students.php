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

// Handle delete operation
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    
    // Prepare and execute delete statement
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    
    if ($stmt->execute()) {
        $message = "Student record deleted successfully!";
    } else {
        $message = "Error deleting record: " . $stmt->error;
    }
    
    $stmt->close();
    
    // Redirect to avoid form resubmission
    header("Location: view_students.php?message=" . urlencode($message));
    exit();
}

// Display message if exists
if (isset($_GET['message'])) {
    $message = urldecode($_GET['message']);
}

// Fetch all students
$sql = "SELECT id, student_id, name, email, phone, course, semester, registration_date FROM students ORDER BY registration_date DESC";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        .delete-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 0.8rem;
        }
        .delete-btn:hover {
            background-color: #c82333;
        }
        .confirm-dialog {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .confirm-content {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            max-width: 400px;
        }
        .confirm-buttons {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Student Management System</h1>
            <p>View Student Records</p>
        </header>
        
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="add_student.php">Add Student</a></li>
                <li><a href="view_students.php" class="active">View Students</a></li>
                <li><a href="init_database.php">Initialize DB</a></li>
            </ul>
        </nav>
        
        <main>
            <div class="table-container">
                <h2>Student Records</h2>
                
                <?php if (isset($message)): ?>
                    <div class="message <?php echo strpos($message, 'Error') !== false ? 'error' : 'success'; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                
                <?php
                if ($result->num_rows > 0) {
                    echo "<table>";
                    echo "<tr>
                            <th>ID</th>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Course</th>
                            <th>Semester</th>
                            <th>Registration Date</th>
                            <th>Actions</th>
                          </tr>";
                    
                    // Output data of each row
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["id"] . "</td>";
                        echo "<td>" . $row["student_id"] . "</td>";
                        echo "<td>" . $row["name"] . "</td>";
                        echo "<td>" . $row["email"] . "</td>";
                        echo "<td>" . $row["phone"] . "</td>";
                        echo "<td>" . $row["course"] . "</td>";
                        echo "<td>" . $row["semester"] . "</td>";
                        echo "<td>" . $row["registration_date"] . "</td>";
                        echo "<td class='action-buttons'>";
                        echo "<button class='delete-btn' onclick='confirmDelete(" . $row["id"] . ", \"" . $row["name"] . "\")'>Delete</button>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                    
                    echo "<p>Total students: " . $result->num_rows . "</p>";
                } else {
                    echo "<div class='message error'>No student records found. Please <a href='add_student.php'>add students</a> or <a href='init_database.php'>initialize the database</a>.</div>";
                }
                ?>
            </div>
        </main>
        
        <!-- Confirmation Dialog -->
        <div id="confirmDialog" class="confirm-dialog">
            <div class="confirm-content">
                <h3>Confirm Delete</h3>
                <p>Are you sure you want to delete student: <span id="studentName"></span>?</p>
                <div class="confirm-buttons">
                    <button onclick="proceedDelete()" class="delete-btn">Yes, Delete</button>
                    <button onclick="cancelDelete()" style="background-color: #6c757d;">Cancel</button>
                </div>
            </div>
        </div>
        
        <footer>
            <p>&copy; 2025 Student Management System | DBMS Project</p>
        </footer>
    </div>

    <script>
        let deleteId = null;
        
        function confirmDelete(id, name) {
            deleteId = id;
            document.getElementById('studentName').textContent = name;
            document.getElementById('confirmDialog').style.display = 'flex';
        }
        
        function proceedDelete() {
            if (deleteId) {
                window.location.href = 'view_students.php?delete_id=' + deleteId;
            }
        }
        
        function cancelDelete() {
            deleteId = null;
            document.getElementById('confirmDialog').style.display = 'none';
        }
        
        // Close dialog if clicked outside
        document.getElementById('confirmDialog').addEventListener('click', function(e) {
            if (e.target === this) {
                cancelDelete();
            }
        });
    </script>
</body>
</html>