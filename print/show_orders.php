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

// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    // Redirect to login page if not logged in
    header("Location: ../print_login.php");
    exit();
}

// Retrieve username from the session
$username = $_SESSION['username'];

// Prepare a SQL query to fetch orders for the specific username
$sql = "SELECT * FROM print_order WHERE printingpress = '$username'";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* Custom CSS */
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: #fff;
        }

        tr.hovered:hover {
            background-color: #f2f2f2;
            cursor: pointer;
        }

        a.file-link {
            color: #007bff;
        }

        /* Styling for dropdown */
        .custom-select {
            width: 100%;
            padding: .375rem 2.25rem .375rem .75rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: #495057;
            vertical-align: middle;
            background: #fff url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='4' height='5' viewBox='0 0 4 5'%3e%3cpath fill='%23000000' d='M2 0L0 2h4zm0 5L0 3h4z'/%3e%3c/svg%3e") no-repeat right 1.75rem center;
            background-size: 8px 10px;
            border: 1px solid #ced4da;
            border-radius: .25rem;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }

        /* Styling for submit button */
        .custom-btn {
            padding: .75rem 1.5rem;
            font-size: 1rem;
            font-weight: 500;
            line-height: 1.5;
            color: #fff;
            background-color: #007bff;
            border: 1px solid #007bff;
            border-radius: .25rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .custom-btn:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
    </style>
</head>

<body>

    <h2>Orders for <?php echo $username; ?></h2>

    <form method="post" action="">
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Business Vendor</th>
                <th>No. of Pamphlets</th>
                <th>Instructions</th>
                <th>Address</th>
                <th>Date</th>
                <th>Filename</th>
                <th>Action of Order</th>
                <th>Orders Taken</th>
                <th>Orders Taken</th> <!-- New column header -->
            </tr>
            <?php
            if ($result->num_rows > 0) {
                // Output data of each row
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["id"] . "</td>";
                    echo "<td>" . $row["busi_name"] . "</td>";
                    echo "<td>" . $row["pamphlets"] . "</td>";
                    echo "<td>" . $row["instructions"] . "</td>";
                    echo "<td>" . $row["address"] . "</td>";
                    echo "<td>" . $row["Timestamp"] . "</td>";
                    echo "<td><a href='view_file.php?id=" . $row["id"] . "' target='_blank'>" . $row["filename"] . "</a></td>";
                    echo "<td>" . $row["accepted"] . "</td>";
                    // Dropdown for Accepted column
                    echo "<td>
                            <select name='accepted[" . $row['id'] . "]' class='custom-select'>
                                <option value=''>Select</option>
                                <option value='Accepted'>Accepted</option>
                                <option value='Rejected'>Rejected</option>
                            </select>
                        </td>";
                    echo "<td><button type='submit' name='submit[" . $row['id'] . "]' class='custom-btn'>Submit</button></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='8'>No orders found</td></tr>";
            }
            ?>
        </table>
    </form>

    

    <?php
    if (isset($_POST['submit'])) {
        foreach ($_POST['submit'] as $id => $value) {
            $id = $conn->real_escape_string($id);
            if (isset($_POST['accepted'][$id])) {
                $accepted_value = $conn->real_escape_string($_POST['accepted'][$id]);
                $sql_update = "UPDATE print_order SET Accepted='$accepted_value' WHERE id='$id'";
                $result_update = $conn->query($sql_update);
                if (!$result_update) {
                    echo "Error updating record: " . $conn->error;
                }
            }
        }
        // Refresh page after update
        echo "<meta http-equiv='refresh' content='0'>";
    }

    // Close connection
    $conn->close();
    ?>

</body>

</html>
