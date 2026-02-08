<?php
// Establish a connection to the database
$servername = "localhost"; // Assuming the database is hosted locally
$username = "root"; // Your MySQL username  
$password = ""; // Your MySQL password
$dbname = "paper"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if file ID is provided
if (isset($_GET['id'])) {
    $file_id = $_GET['id'];

    // Prepare a SQL query to fetch the file data
    $sql = "SELECT filename, file FROM print_order WHERE id = $file_id";

    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $filename = $row['filename'];
        $file = $row['file'];

        // Set appropriate headers based on file extension
        $file_extension = pathinfo($filename, PATHINFO_EXTENSION);
        $mime_type = mime_content_type($filename);

        // Set default mime type if it couldn't be determined
        if ($mime_type === false) {
            $mime_type = 'application/octet-stream';
        }

        // Set appropriate headers based on file type
        header('Content-type: ' . $mime_type);
        header('Content-Disposition: inline; filename="' . $filename . '"'); // Modify this line
        header('Content-Transfer-Encoding: binary');
        header('Accept-Ranges: bytes');

        // Output the file content
        echo $file;
    } else {
        echo "File not found";
    }
}

// Close connection
$conn->close();
?>
