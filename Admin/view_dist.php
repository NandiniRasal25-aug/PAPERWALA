<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Distributor Management</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container {
            margin-top: 50px;
        }
        .table-responsive {
            margin-top: 20px;
        }
        .btn-danger {
            padding: 6px 12px;
            font-size: 14px;
            line-height: 1.42857143;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center mb-4">Distributor Management</h1>

        <?php
        // Database connection
        $servername = "localhost"; // Change this if your database is on a different server
        $username = "root";
        $password = "";
        $dbname = "paper";

        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Delete record if ID is provided
        if (isset($_GET['delete_id'])) {
            $delete_id = $_GET['delete_id'];
            $sql = "DELETE FROM distributor WHERE id=$delete_id";

            if ($conn->query($sql) === TRUE) {
                echo '<div class="alert alert-success" role="alert">Record deleted successfully</div>';
            } else {
                echo '<div class="alert alert-danger" role="alert">Error deleting record: ' . $conn->error . '</div>';
            }
        }

        // Fetch data from distributor table
        $sql = "SELECT * FROM distributor";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo '<div class="table-responsive">';
            echo '<table class="table table-striped">';
            echo '<thead class="thead-dark">';
            echo '<tr><th>ID</th><th>Username</th><th>Password</th><th>Location</th><th>Action</th></tr>';
            echo '</thead>';
            echo '<tbody>';
            while($row = $result->fetch_assoc()) {
                echo '<tr>';
                echo '<td>'.$row["id"].'</td>';
                echo '<td>'.$row["username"].'</td>';
                echo '<td>'.$row["password"].'</td>';
                echo '<td>'.$row["location"].'</td>';
                echo '<td><a href="'.$_SERVER['PHP_SELF'].'?delete_id='.$row["id"].'" class="btn btn-danger btn-sm">Delete</a></td>';
                echo '</tr>';
            }
            echo '</tbody>';
            echo '</table>';
            echo '</div>';
        } else {
            echo '<div class="alert alert-info" role="alert">No records found</div>';
        }

        $conn->close();
        ?>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
