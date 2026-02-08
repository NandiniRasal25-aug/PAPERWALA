<?php

// Establish a connection to the database
$servername = "localhost"; // Change if your database is hosted elsewhere
$username = "root"; // Your MySQL username
$password = ""; // Your MySQL password
$dbname = "paper"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if all required fields are set
if (isset($_POST['business_name'], $_POST['no_of_pamphlets'], $_POST['state'], $_POST['district'], $_POST['area'], $_POST['distributor_name'])) {
    // Prepare and bind SQL statement
    $stmt = $conn->prepare("INSERT INTO dist_order (busi_name, no_pamphlate, State, District, Area, Distributor, Time) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    
    // Bind parameters
    $stmt->bind_param("sissss", $business_name, $no_of_pamphlets, $state, $district, $area, $distributor_name);

    // Set parameters
    $business_name = $_POST['business_name'];
    $no_of_pamphlets = $_POST['no_of_pamphlets'];
    $state = $_POST['state'];
    $district = $_POST['district'];
    $area = $_POST['area'];
    $distributor_name = $_POST['distributor_name'];

    // Execute the statement
    if ($stmt->execute()) {
        // Redirect to order_dist.php with success message
        header("Location: order_dist.php?order_success=true");
        exit(); // Ensure script execution stops after redirection
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement
    $stmt->close();
} else {
    echo "All fields are required";
}

// Close connection
$conn->close();
?>
