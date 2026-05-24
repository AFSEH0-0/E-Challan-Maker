<?php
// Database configuration
$servername = "localhost"; // Change if necessary
$username = "root"; // Change if necessary
$password = ""; // Change if necessary
$dbname = "challan";

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $departmentName = $_POST['departmentName'];
    $tuitionFee = $_POST['tuitionFee'];
    $librarySecurity = $_POST['librarySecurity'];
    $masjidFund = $_POST['masjidFund'];
    $sportsFund = $_POST['sportsFund'];

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO department (DepartmentName, TuitionFee, LibrarySecurity, MasjidFund, SportsFund) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $departmentName, $tuitionFee, $librarySecurity, $masjidFund, $sportsFund);

    // Execute the statement
    if ($stmt->execute()) {
        $message = "New record created successfully";
    } else {
        $message = "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Department Data</title>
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
            max-width: 400px;
            margin: 20px auto;
            background-color: #333333;
            border-radius: 8px;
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
        input[type="text"] {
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
        <h2>Add Department Data</h2>
        <?php if (isset($message)) { echo "<p>$message</p>"; } ?>
        <form action="" method="post">
            <label for="departmentName">Department Name:</label>
            <input type="text" id="departmentName" name="departmentName" required>
            
            <label for="tuitionFee">Tuition Fee:</label>
            <input type="text" id="tuitionFee" name="tuitionFee" required>
            
            <label for="librarySecurity">Library Security:</label>
            <input type="text" id="librarySecurity" name="librarySecurity" required>
            
            <label for="masjidFund">Masjid Fund:</label>
            <input type="text" id="masjidFund" name="masjidFund" required>
            
            <label for="sportsFund">Sports Fund:</label>
            <input type="text" id="sportsFund" name="sportsFund" required>
            
            <input type="submit" value="Add Department">
        </form>
    </div>
</body>
</html>
