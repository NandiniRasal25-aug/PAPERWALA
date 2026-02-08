<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Order Data</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }
        .container {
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
        th, td {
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
    </style>
</head>
<body>
    <div class="container">
        <h2>Print Order Data</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Pamphlets</th>
                        <th>Instructions</th>
                        <th>Address</th>
                        <th>Printing Press</th>
                        <th>Time</th>
                        <th>Accepted</th>
                        <th>File</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Connect to your database
                    $conn = new mysqli("localhost", "root", "", "paper");

                    // Check connection
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    // Fetch data from database table
                    $sql = "SELECT * FROM print_order";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        // Output data of each row
                        while($row = $result->fetch_assoc()) {
                            echo "<tr class='hovered'>";
                            echo "<td>" . $row["id"] . "</td>";
                            echo "<td>" . $row["pamphlets"] . "</td>";
                            echo "<td>" . $row["instructions"] . "</td>";
                            echo "<td>" . $row["address"] . "</td>";
                            echo "<td>" . $row["printingpress"] . "</td>";
                            echo "<td>" . $row["Timestamp"] . "</td>";
                            echo "<td>" . $row["accepted"] . "</td>";
                            echo "<td>";
                            
                            // Display filename
                            echo "<p><a href='download.php?id=" . $row["id"] . "' class='file-link'>" . $row["filename"] . "</a></p>";
                        
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8'>No orders found</td></tr>";
                    }
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
