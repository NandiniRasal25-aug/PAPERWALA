<?php
// Database connection parameters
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

// Check if file upload is successful
if ($_FILES["file"]["error"] !== UPLOAD_ERR_OK) {
    die("File upload failed with error code: " . $_FILES["file"]["error"]);
}

// Handle file upload
$targetDir = "uploads/";
$fileName = basename($_FILES["file"]["name"]);
$targetFile = $targetDir . $fileName;

// Get the file extension
$fileExtension = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

// Check if the uploaded file is a PDF
if ($fileExtension !== 'pdf') {
    die("Only PDF files are allowed.");
}

// Rename the file with a unique name to avoid overwriting existing files
$uniqueFileName = uniqid() . '.pdf'; // Rename to PDF format
$targetFile = $targetDir . $uniqueFileName;

// Move uploaded file to target directory
if (!move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
    die("Failed to move uploaded file to destination.");
}

// Read file content
$fileContent = file_get_contents($targetFile);

// Get form data
$pamphlet = $_POST['pamphlet'];
$instructions = $_POST['instructions'];
$address = $_POST['address'];
$printingPress = $_POST['printingPress'];
$businessName = $_POST['businessName']; // Adding business name

// Insert data into database
$sql = "INSERT INTO print_order (pamphlets, instructions, address, printingpress, busi_name, filename, file) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

// Bind parameters
$stmt->bind_param("issssss", $pamphlet, $instructions, $address, $printingPress, $businessName, $uniqueFileName, $fileContent);

if ($stmt->execute()) {
    // Redirect to order_print.php with success message
    header("Location: order_print.php?success=1");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$stmt->close();
$conn->close();
?>
