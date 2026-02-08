<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "paper";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $business = $_POST["business"];
    $instruction = $_POST["instruction"];
    $date = $_POST["date"];
    
    // Handle file upload
    $target_dir = "uploads/";
    $filename = $_FILES["pdfFile"]["name"];
    $target_file = $target_dir . basename($filename);
    $pdfFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Check if file is a PDF
    if($pdfFileType != "pdf") {
        echo "Sorry, only PDF files are allowed.";
    } else {
        $pdfContent = file_get_contents($_FILES["pdfFile"]["tmp_name"]);
        
        // Insert data into database
        $sql = "INSERT INTO dist_complete (business, instruction, date, filename, file) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $business, $instruction, $date, $filename, $pdfContent);
        
        if ($stmt->execute()) {
            header("Location: confirm.php?success=1");
                exit();
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
        
        $stmt->close();
    }
}

$conn->close();
?>
