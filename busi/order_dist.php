<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Distributor Registration Form</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: slideIn 0.5s ease forwards;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #007bff;
            font-family: Arial, sans-serif;
        }
        form {
            display: grid;
            gap: 20px;
        }
        label {
            font-weight: bold;
            color: #555;
            display: block;
            transition: color 0.3s ease-in-out;
        }
        input, select {
            width: 100%;
            padding: 12px;
            border-radius: 5px;
            border: 1px solid #ccc;
            transition: border-color 0.3s ease-in-out;
            font-size: 16px;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        input:focus, select:focus {
            border-color: #007bff;
            outline: none;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease-in-out;
            font-size: 16px;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        button:hover {
            background-color: #0056b3;
        }
        /* Animation */
        @keyframes slideIn {
            from {
                transform: translateX(-50%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        /* Order Success Message */
        .success-message {
            display: <?php echo isset($_GET['order_success']) && $_GET['order_success'] == 'true' ? 'block' : 'none'; ?>;
            text-align: center;
            color: green;
            margin-top: 20px;
            opacity: 1;
            transition: opacity 0.5s ease;
        }
        .show {
            display: block;
            opacity: 1;
        }
        @keyframes slideUp {
            from {
                transform: translateY(50px);
            }
            to {
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Distributor Registration Form</h1>
        <form id="registrationForm" action="insert_distributor.php" method="POST">
            <div class="form-group">
                <label for="business_name">Business Name:</label>
                <input type="text" class="form-control" id="business_name" name="business_name" required>
            </div>
            <div class="form-group">
                <label for="no_of_pamphlets">Number of Pamphlets:</label>
                <input type="number" class="form-control" id="no_of_pamphlets" name="no_of_pamphlets" required>
            </div>
            <div class="form-group">
                <label for="state">State:</label>
                <select id="state" class="form-control" name="state" required onchange="populateOptions()">
                    <option value="">Select State</option>
                    <option value="Maharashtra">Maharashtra</option>
                    <option value="Gujarat">Gujarat</option>
                </select>
            </div>
            <div class="form-group">
                <label for="district">District:</label>
                <select id="district" class="form-control" name="district" required>
                    <option value="">Select District</option>
                </select>
            </div>
            <div class="form-group">
                <label for="distributor_name">Distributor Name:</label>
                <input type="text" id="distributor_name" class="form-control" name="distributor_name" required>
                    
                
            </div>
            <div class="form-group">
                <label for="area">Area:</label>
                <input type="text" class="form-control" id="area" name="area" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
        <div id="successMessage" class="success-message">Order Successful!</div>
    </div>

    <script>
        function populateOptions() {
            var stateSelect = document.getElementById("state");
            var districtSelect = document.getElementById("district");
            var distributorSelect = document.getElementById("distributor_name");
            var selectedState = stateSelect.value;

            // Clear existing options
            districtSelect.innerHTML = '<option value="">Select District</option>';
            distributorSelect.innerHTML = '<option value="">Select Distributor</option>';

            // Add options based on selected state
            switch (selectedState) {
                case "Maharashtra":
                    districtSelect.innerHTML += '<option value="Mumbai">Mumbai</option>';
                    districtSelect.innerHTML += '<option value="Pune">Pune</option>';
                    districtSelect.innerHTML += '<option value="Nagpur">Nagpur</option>';
                    break;
                case "Gujarat":
                    districtSelect.innerHTML += '<option value="Ahmedabad">Ahmedabad</option>';
                    districtSelect.innerHTML += '<option value="Surat">Surat</option>';
                    districtSelect.innerHTML += '<option value="Vadodara">Vadodara</option>';
                    
                    break;
                default:
                    break;
            }
        }
    </script>
</body>
</html>
