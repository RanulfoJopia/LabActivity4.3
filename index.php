<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User Registration</title>
 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    .form-control:focus {
      border-color: #2575fc;
      box-shadow: 0 0 0 0.2rem rgba(37,117,252,0.25);
    }
    .btn-custom {
      background: linear-gradient(to right, #6a11cb, #2575fc);
      color: #fff;
      border: none;
      transition: transform 0.2s ease-in-out;
    }
    .btn-custom:hover {
      transform: scale(1.05);
      color: #fff;
    }
    .form-icon {
      width: 40px;
      text-align: center;
      color: #6a11cb;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card p-4">
          <h2 class="text-center mb-4 text-primary">✨ User Registration ✨</h2>
          <form action="welcome.php" method="post">
            <div class="mb-3 input-group">
              <span class="form-icon input-group-text"><i class="bi bi-person"></i></span>
              <input type="text" class="form-control" name="name" placeholder="Full Name" required>
            </div>
            <div class="mb-3 input-group">
              <span class="form-icon input-group-text"><i class="bi bi-envelope"></i></span>
              <input type="email" class="form-control" name="email" placeholder="Email Address" required>
            </div>
            <button type="submit" class="btn btn-custom w-100 py-2">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
