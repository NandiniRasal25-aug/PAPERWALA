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

        .carousel-item img {
            width: 100%;
            height: auto;
        }

        .carousel-control-prev,
        .carousel-control-next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
        }
    </style>
</head>

<body>
    <header class="container-fluid bg-light">
        <img src="../logo.png" class="header-image">
        <marquee>
            <h1>Distributor's Dashboard </h1>
        </marquee>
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
                            <h2>Show Orders</h2>
                            <p>Orders Shown</p>
                            <button id="order" class="btn btn-primary">Show Orders</button>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="block">
                            <h2>Order Complete COnfirmation</h2>
                            <p></p>
                            <button id="confirm" class="btn btn-primary">Explore</button>
                        </div>
                    </div>
                    <!-- Add more blocks as needed -->
                </div>

                <!-- Image Slider -->
                <!-- Image Slider -->
                <div id="image-slider" class="carousel slide mt-5" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="../img/welcome1.jpg" class="d-block w-100" alt="Image 1">
                        </div>
                        <div class="carousel-item">
                            <img src="../img/welcome2.jpeg" class="d-block w-100" alt="Image 2">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#image-slider"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#image-slider"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>

            </main>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVFQWjT+8BvBv5YhYlIjEjLgKG35u0BPN/LjUzWfukxn4pgyN2tu"
        crossorigin="anonymous"></script>

    <script>
        $(document).ready(function () {
            $('#order').click(function () {
                window.location.href = 'show_orders.php';
            });
            $('#confirm').click(function () {
                window.location.href = 'confirm.php';
            });
            $('#orderprint').click(function () {
                alert('Order For Printing button clicked');
            });
            $('#printhistory').click(function () {
                alert('History Of Printing button clicked');
            });
        });
    </script>
</body>

</html>