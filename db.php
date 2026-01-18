<?php
$server = 'localhost';
$user = 'root';
$pass = "";
$db = 'git';

$conn = mysqli_connect($server, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $rollno = mysqli_real_escape_string($conn, $_POST['rollno']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    
    $sql = "INSERT INTO students(rollno, name, address, phone) VALUES('$rollno', '$name', '$address', '$phone')";
    $result = mysqli_query($conn, $sql);
    
    if ($result) {
        $message = "Record Inserted Successfully!";
        $message_type = "success";
    } else {
        $message = "Error: " . mysqli_error($conn);
        $message_type = "error";
    }
}

$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        
        h1 {
            color: #333;
            text-align: center;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        th {
            background-color: #4CAF50;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }
        
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        
        tr:hover {
            background-color: #f5f5f5;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .no-records {
            text-align: center;
            padding: 20px;
            color: #666;
            font-size: 18px;
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 5px;
            margin: 20px 0;
        }
        
        .message {
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: center;
        }
        
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .record-count {
            text-align: right;
            color: #666;
            margin: 10px 0;
            font-style: italic;
        }
        
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px 0;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            background-color: #008CBA;
        }
        
        .btn:hover {
            background-color: #007399;
        }
    </style>
</head>
<body>
    <h1>Student Records</h1>
    
    <a href="git.html" class="btn">Add New Student</a>
    
    <?php
    if (isset($message)) {
        echo "<div class='message $message_type'>$message</div>";
    }
    
    if (mysqli_num_rows($result) > 0) {
        $count = mysqli_num_rows($result);
        echo "<div class='record-count'>Total Records: $count</div>";
        
        echo "<table>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>ID</th>";
        echo "<th>Roll No</th>";
        echo "<th>Name</th>";
        echo "<th>Address</th>";
        echo "<th>Phone</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";
        
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['rollno']) . "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['address']) . "</td>";
            echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<div class='no-records'>No student records found in the database.</div>";
    }
    
    mysqli_close($conn);
    ?>
    
</body>
</html>