<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Form</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            padding-top: 20px;
        }

        .container {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
            max-width: 600px;
            margin: 0 auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .success-message {
            color: #4caf50;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Order Form</h2>
        <?php
        // Check if success parameter exists in URL
        if (isset ($_GET['success']) && $_GET['success'] == 1) {
            echo "<p class='success-message'>Order placed successfully!</p>";
        }
        ?>
        <form action="insert_printing.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="file">Upload Image/PDF:</label>
                <input type="file" class="form-control-file" id="file" name="file" accept=".pdf, .jpg, .jpeg, .png">
            </div>
            <div class="form-group">
                <label for="businessName">Business Name:</label>
                <input type="text" class="form-control" id="businessName" name="businessName" required>
            </div>

            <div class="form-group">
                <label for="pamphlet">Number of Pamphlets:</label>
                <input type="number" class="form-control" id="pamphlet" name="pamphlet" min="1" required>
            </div>
            <div class="form-group">
                <label for="instructions">Instructions:</label>
                <textarea class="form-control" id="instructions" name="instructions" rows="4" cols="50"></textarea>
            </div>
            <div class="form-group">
                <label for="address">Delivery Address:</label>
                <textarea class="form-control" id="address" name="address" rows="4" cols="50" required></textarea>
            </div>
            <div class="form-group">
                <label for="printingPress">Printing Press Name:</label>
                <input type="text" class="form-control" id="printingPress" name="printingPress" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Submit</button>
        </form>
    </div>
</body>

</html>