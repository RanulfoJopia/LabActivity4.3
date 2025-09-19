<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
      box-shadow: 0 10px 25px rgba(0,0,0,0.25);
      background: #fff;
      color: #333;
      text-align: center;
      padding: 30px;
      max-width: 500px;
    }
    .btn-custom {
      background: linear-gradient(to right, #2575fc, #6a11cb);
      color: #fff;
      border: none;
      transition: transform 0.2s ease-in-out;
    }
    .btn-custom:hover {
      transform: scale(1.05);
      color: #fff;
    }
  </style>
</head>
<body>
  <div class="card">
    <h2 class="text-primary mb-3">Profile Page</h2>
    <?php
    if (isset($_GET['user']) && isset($_SESSION['message'])) {
        $nameFromGet = htmlspecialchars($_GET['user']);
        $nameFromSession = htmlspecialchars($_SESSION['name']);
        $messageFromSession = htmlspecialchars($_SESSION['message']);
        echo "<p><strong>GET name:</strong> $nameFromGet</p>";
        echo "<p><strong>Session message:</strong> $messageFromSession</p>";
        echo "<p><strong>Session password:</strong> $messageFromSession</p>";
        echo "<div class='alert alert-warning'>Submitted. <a href='index.php' class='btn btn-custom mt-2'>Go back</a></div>";
    } else {
        echo "<div class='alert alert-warning'>No user data found. <a href='index.php' class='btn btn-custom mt-2'>Go back</a></div>";
    }
    ?>
  </div>
</body>
</html>
