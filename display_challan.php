<?php
session_start();

// Retrieve data from session
$studentData = isset($_SESSION['studentData']) ? $_SESSION['studentData'] : null;
$departmentData = isset($_SESSION['departmentData']) ? $_SESSION['departmentData'] : null;
$totalFee = isset($_SESSION['totalFee']) ? $_SESSION['totalFee'] : null;
$message = isset($_SESSION['message']) ? $_SESSION['message'] : '';

// Clear session data
unset($_SESSION['studentData']);
unset($_SESSION['departmentData']);
unset($_SESSION['totalFee']);
unset($_SESSION['message']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Challan Details</title>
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
        .challan {
            background-color: #444444;
            border: 1px solid #00ccff;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            margin-top: 20px;
        }
        .challan h3 {
            margin: 10px 0;
            color: #00ccff;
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
        <h2>Challan Details</h2>
        <?php if ($message): ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php elseif ($studentData && $departmentData): ?>
            <div class="challan">
                <h3>Challan Details</h3>
                <p><strong>Student ID:</strong> <?php echo htmlspecialchars($studentData['StudentID']); ?></p>
                <p><strong>Student Name:</strong> <?php echo htmlspecialchars($studentData['StudentName']); ?></p>
                <p><strong>Father's Name:</strong> <?php echo htmlspecialchars($studentData['FatherName']); ?></p>
                <p><strong>Semester:</strong> <?php echo htmlspecialchars($studentData['Semester']); ?></p>
                <p><strong>Group Name:</strong> <?php echo htmlspecialchars($studentData['GroupName']); ?></p>
                <h3>Department Fee Details</h3>
                <p><strong>Department:</strong> <?php echo htmlspecialchars($departmentData['DepartmentName']); ?></p>
                <p><strong>Tuition Fee:</strong> PKR <?php echo number_format($departmentData['TuitionFee'], 2); ?></p>
                <p><strong>Library Security:</strong> PKR <?php echo number_format($departmentData['LibrarySecurity'], 2); ?></p>
                <p><strong>Masjid Fund:</strong> PKR <?php echo number_format($departmentData['MasjidFund'], 2); ?></p>
                <p><strong>Sports Fund:</strong> PKR <?php echo number_format($departmentData['SportsFund'], 2); ?></p>
                <p><strong>Total Fee:</strong> PKR <?php echo number_format($totalFee, 2); ?></p>
            </div>
        <?php else: ?>
            <p>No challan data to display. Please go back and try again.</p>
        <?php endif; ?>
    </div>
</body>
</html>
