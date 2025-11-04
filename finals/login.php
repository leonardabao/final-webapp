<?php
session_start();

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "carzone_db";

try {
  $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  die("Connection failed: " . $e->getMessage());
}

// LOGIN PROCESS
if (isset($_POST['login'])) {
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);

  try {
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
      $user = $stmt->fetch(PDO::FETCH_ASSOC);
      if (password_verify($password, $user['password'])) {
        $_SESSION['userId'] = $user['userId'];
        $_SESSION['firstName'] = $user['firstName'];
        $_SESSION['role'] = $user['role'];

        // REDIRECT BASED ON ROLE
        if ($user['role'] === 'admin') {
          header("Location: http://localhost/finals/api/Admin/index.php");
        } elseif ($user['role'] === 'seller') {
          header("Location: http://localhost/finals/api/Seller/sellerdashboard.php");
        } elseif ($user['role'] === 'buyer') {
          header("Location: http://localhost/finals/api/Buyer/buyerdashboard.php");
        } else {
          header("Location: login.php");
        }
        exit();
      } else {
        $_SESSION['message'] = "Incorrect password.";
      }
    } else {
      $_SESSION['message'] = "No account found with that email.";
    }
  } catch (PDOException $e) {
    $_SESSION['message'] = "Error: " . $e->getMessage();
  }

//   header("Location: login.php");
//   exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | CarZone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
      padding: 2rem;
      background-color: #ffffff;
    }
    .form-control:focus {
      border-color: #2a5298;
      box-shadow: 0 0 0 0.2rem rgba(42,82,152,0.25);
    }
    .btn-primary {
      background-color: #2a5298;
      border: none;
    }
    .btn-primary:hover {
      background-color: #1e3c72;
    }
    .logo {
      font-size: 2rem;
      color: #2a5298;
      font-weight: bold;
      margin-bottom: 1rem;
      text-align: center;
    }
    .alert {
      font-size: 0.9rem;
    }
    a {
      color: #2a5298;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card">
        <div class="logo">
          <i class="bi bi-car-front-fill"></i> CarZone
        </div>
        <h4 class="text-center text-secondary mb-4">Welcome Back! Login to your account</h4>

        <?php if (isset($_SESSION['message'])): ?>
          <div class="alert alert-danger"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
          <div class="mb-3">
            <label class="form-label">Email</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
              <input type="email" name="email" class="form-control" placeholder="Enter your registered email" required>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
              <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>
          </div>

          <div class="d-grid">
            <button type="submit" name="login" class="btn btn-primary btn-lg">Login</button>
          </div>
        </form>

        <div class="text-center mt-3">
          <small>Don't have an account? <a href="register.php">Register here</a></small>
        </div>

        <!-- ✅ Back to Landing Page Link -->
        <div class="text-center mt-2">
          <small><a href="landingpage.php">HOME</a></small>
        </div>

      </div>
    </div>
  </div>
</div>

</body>
</html>
