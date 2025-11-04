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

// REGISTER PROCESS
if (isset($_POST['register'])) {
  $role = $_POST['role'];
  $first_name = trim($_POST['first_name']);
  $middle_name = trim($_POST['middle_name']);
  $last_name = trim($_POST['last_name']);
  $email = trim($_POST['email']);
  $contact = trim($_POST['contact']);
  $address = trim($_POST['address']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  try {
    $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
      $_SESSION['message'] = "Email already exists! Please use a different one.";
    } else {
      $stmt = $conn->prepare("
        INSERT INTO users (firstName, middleName, lastName, email, password, contactNumber, address, role)
        VALUES (:first_name, :middle_name, :last_name, :email, :password, :contact, :address, :role)
      ");

      $stmt->execute([
        ':first_name' => $first_name,
        ':middle_name' => $middle_name,
        ':last_name' => $last_name,
        ':email' => $email,
        ':password' => $password,
        ':contact' => $contact,
        ':address' => $address,
        ':role' => $role
      ]);

      $_SESSION['message'] = ucfirst($role) . " registered successfully!";
    }

  } catch (PDOException $e) {
    $_SESSION['message'] = "Error: " . $e->getMessage();
  }

  header("Location: register.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | CarZone</title>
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
    <div class="col-md-7 col-lg-6">
      <div class="card">
        <div class="logo">
          <i class="bi bi-car-front-fill"></i> CarZone
        </div>
        <h4 class="text-center text-secondary mb-4">Create Your Account</h4>

        <?php if (isset($_SESSION['message'])): ?>
          <div class="alert alert-info"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
        <?php endif; ?>

        <form action="register.php" method="POST">
          <div class="mb-3">
            <label class="form-label">Select Role</label>
            <select name="role" class="form-select" required>
              <option value="">-- Choose Role --</option>
              <option value="buyer">Buyer</option>
              <option value="seller">Seller</option>
              <option value="admin">Admin</option>
            </select>
          </div>

          <div class="row g-3">
            <div class="col-md-4">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
              </div>
            </div>
            <div class="col-md-4">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person-circle"></i></span>
                <input type="text" name="middle_name" class="form-control" placeholder="Middle Name">
              </div>
            </div>
            <div class="col-md-4">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
              </div>
            </div>
          </div>

          <div class="mb-3 mt-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
              <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                <input type="text" name="contact" class="form-control" placeholder="Contact Number" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span>
                <input type="text" name="address" class="form-control" placeholder="Complete Address" required>
              </div>
            </div>
          </div>

          <div class="mb-3 mt-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
              <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
          </div>

          <div class="d-grid mt-3">
            <button type="submit" name="register" class="btn btn-primary btn-lg">Register</button>
          </div>
        </form>

        <div class="text-center mt-3">
          <small>Already have an account? <a href="login.php">Login here</a></small>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
