<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Completion Form</title>
  <!-- Bootstrap CSS -->
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-header">Complete Form</div>
        <div class="card-body">
          <form action="submit.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
            <?php
          // Check if success flag is set
          if (isset($_GET['success']) && $_GET['success'] == 1) {
              echo "<div class='alert alert-success' role='alert'>Data submitted successfully!</div>";
          }
          ?>
              <label for="business">Business to Inform</label>
              <input type="text" class="form-control" id="business" name="business" required>
            </div>
            <div class="form-group">
              <label for="instruction">Instruction</label>
              <textarea class="form-control" id="instruction" name="instruction" rows="3" required></textarea>
            </div>
            <div class="form-group">
              <label for="date">Date</label>
              <input type="date" class="form-control" id="date" name="date" required>
            </div>
            <div class="form-group">
              <label for="pdfFile">PDF File</label>
              <input type="file" class="form-control-file" id="pdfFile" name="pdfFile" required accept=".pdf">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS (optional, for certain features like modal, etc.) -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
