<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "challan";

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$studentData = null;
$departmentData = null;
$totalFee = null;
$message = "";

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $searchBy = isset($_POST['searchBy']) ? $_POST['searchBy'] : '';
    $searchValue = isset($_POST['searchValue']) ? $_POST['searchValue'] : '';
    $departmentName = isset($_POST['departmentName']) ? $_POST['departmentName'] : '';

    // Search for the student
    if ($searchBy && $searchValue) {
        $searchByColumn = $searchBy == 'ID' ? 'StudentID' : 'StudentName';
        $stmt = $conn->prepare("SELECT * FROM student_data WHERE $searchByColumn = ?");
        $stmt->bind_param("s", $searchValue);
        $stmt->execute();
        $result = $stmt->get_result();
        $studentData = $result->fetch_assoc();
        $stmt->close();
    }

    // Check if department exists and calculate total fee
    if ($studentData && $departmentName) {
        $stmt = $conn->prepare("SELECT * FROM department WHERE DepartmentName = ?");
        $stmt->bind_param("s", $departmentName);
        $stmt->execute();
        $result = $stmt->get_result();
        $departmentData = $result->fetch_assoc();

        if ($departmentData) {
            $totalFee = $departmentData['TuitionFee'] + $departmentData['LibrarySecurity'] +
                        $departmentData['MasjidFund'] + $departmentData['SportsFund'];
        } else {
            $message = "Department not found. Please resubmit the form.";
        }
        $stmt->close();
    } else {
        $message = "Student not found or department name not provided. Please resubmit the form.";
    }

    // Store data in session
    session_start();
    $_SESSION['studentData'] = $studentData;
    $_SESSION['departmentData'] = $departmentData;
    $_SESSION['totalFee'] = $totalFee;
    $_SESSION['message'] = $message;

    // Redirect to display_challan.php
    header("Location: display_challan.php");
    exit();
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Challan</title>
    <style>
        body {
            background-color: #1a1a1a;
            color: #ffffff;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            text-align: center;
        }
        header {
            background-color: #333333;
            padding: 20px;
        }
        header h1 {
            color: #00ccff;
            margin: 0;
            font-size: 2em;
        }
        nav {
            margin: 20px 0;
        }
        nav a {
            color: #00ccff;
            text-decoration: none;
            margin: 0 15px;
            font-size: 1.2em;
        }
        nav a:hover {
            color: #ff6600;
        }
        .container {
            padding: 20px;
            max-width: 600px;
            margin: 20px auto;
            background-color: #333333;
            border-radius: 8px;
            text-align: left;
        }
        h2 {
            color: #00ccff;
        }
        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        label {
            margin: 10px 0;
            font-size: 16px;
        }
        input[type="text"], select {
            padding: 8px;
            font-size: 14px;
            width: 100%;
            border: 1px solid #00ccff;
            border-radius: 4px;
            background-color: #1a1a1a;
            color: #ffffff;
            margin-bottom: 10px;
        }
        input[type="submit"] {
            background-color: #00ccff;
            color: #ffffff;
            border: none;
            padding: 10px 15px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #ff6600;
        }
        footer {
            background-color: #333333;
            padding: 10px;
            color: #ffffff;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        footer p {
            margin: 0;
        }
    </style>
</head>
<body>
    <header>
        <h1>Challan System</h1><hr>
        <nav>
        <a href="index.html">Home</a>
            <a href="student_data.php">Student Data</a>
            <a href="department_data.php">Department Data</a>
            <a href="issue_challan.php">Issue Challan</a>
        </nav>
    </header>
    <div class="container">
        <h2>Issue Challan</h2>
        <form action="issue_challan.php" method="post">
            <label for="searchBy">Search By:</label>
            <select id="searchBy" name="searchBy" required>
                <option value="ID">ID</option>
                <option value="Name">Name</option>
            </select>
            
            <label for="searchValue">Search Value:</label>
            <input type="text" id="searchValue" name="searchValue" required>
            
            <label for="departmentName">Department Name:</label>
            <input type="text" id="departmentName" name="departmentName" required>
            
            <input type="submit" value="Generate Challan">
        </form>
    </div>
</body>
</html>
