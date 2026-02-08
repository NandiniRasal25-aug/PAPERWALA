<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Page</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <style>
        .block {
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            background-color: #f8f9fa;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out;
        }

        .block:hover {
            transform: scale(1.05);
        }

        .block h2 {
            color: #343a40;
            margin-bottom: 10px;
        }

        .block p {
            color: #6c757d;
            margin-bottom: 20px;
        }

        .block button {
            background-color: #007bff;
            border-color: #007bff;
        }

        .block button:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .header-image {
            width: 100px;
            /* Set the width */
            height: auto;
            /* Maintain aspect ratio */
        }
    </style>
</head>

<body>
    <header class="container-fluid bg-light">
        <img src="../logo.png" class="header-image">
    </header>

    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-none d-md-block bg-light sidebar">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">Profile</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Log out</a>
                    </li>
                </ul>
            </nav>

            <main class="col-md-10 ms-auto">
                <div class="row">
                    <div class="col-md-4">
                        <div class="block">
                            <h2>Order For Distributor</h2>
                            <p>This is the first block content.</p>
                            <button id="distorder" class="btn btn-primary">Order</button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="block">
                            <h2>Order History</h2>
                            <p>This is the second block content.</p>
                            <button id="disthistory" class="btn btn-primary">View History</button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="block">
                            <h2>Block 3</h2>
                            <p>This is the third block content.</p>
                            <button class="btn btn-primary">Button 3</button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="block">
                            <h2>Order For Printing</h2>
                            <p>This is the third block content.</p>
                            <button id="orderprint" class="btn btn-primary">Order</button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="block">
                            <h2>History Of Printing</h2>
                            <p>This is the third block content.</p>
                            <button id="printhistory" class="btn btn-primary">View History</button>
                        </div>
                    </div>
                    <!-- Add more blocks as needed -->
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVFQWjT+8BvBv5YhYlIjEjLgKG35u0BPN/LjUzWfukxn4pgyN2tu"
        crossorigin="anonymous"></script>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>

        $(document).ready(function () {
            $('#distorder').click(function () {
                window.location.href = 'order_dist.php';
            });
        });

        $(document).ready(function () {
            $('#disthistory').click(function () {
                window.location.href = 'order_hist.php';
            });
        });

        $(document).ready(function () {
            $('#orderprint').click(function () {
                window.location.href = 'order_print.php';
            });
        });

        $(document).ready(function () {
            $('#printhistory').click(function () {
                window.location.href = 'print_history.php';
            });
        });



    </script>
</body>

</html>