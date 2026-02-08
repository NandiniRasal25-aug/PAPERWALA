<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "paper");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if ID parameter exists in URL
if (isset($_GET['id'])) {
    // Retrieve file data from the database
    $id = $_GET['id'];
    $sql = "SELECT filename, file FROM print_order WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $filename = $row['filename'];
        $file_data = $row['file'];

        // Set appropriate content type header
        header("Content-type: application/octet-stream");
        header("Content-Disposition: inline; filename=\"$filename\"");

        // Output the file data
        echo $file_data;
    } else {
        echo "File not found.";
    }
} else {
    echo "Invalid request.";
}

$conn->close();
?>
