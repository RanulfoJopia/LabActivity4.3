<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $_SESSION['name'] = $name;
    $_SESSION['email'] = $email;
} else {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Welcome</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #2575fc 0%, #6a11cb 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      background: #fff;
      color: #333;
      text-align: center;
      padding: 30px;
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
  </style>
</head>
<body>
  <div class="card">
    <h2 class="text-primary">Welcome, <?php echo $name; ?>! 🎉</h2>
    <p>Your email is <strong><?php echo $email; ?></strong></p>
    <a href="profile.php?user=<?php echo urlencode($name); ?>" class="btn btn-custom mt-3 px-4">Go to Your Profile</a>
  </div>
</body>
</html>
