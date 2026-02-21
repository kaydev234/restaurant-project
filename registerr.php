<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>MyStore - Register</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/css/bootstrap.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(to right, #ff9966, #ff5e62);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .register-card {
      background: #fff;
      border-radius: 50px;
      padding: 30px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 450px;
      margin-bottom: 10%;
     
    }
    .data {
      padding: auto;
     
    }
  </style>
</head>
<body>

  <div class="register-card">
    <h3 class="text-center mb-4">Create an Account</h3>

    <?php
    // Server-side registration
    // Uses: db.php
    session_start();
    require_once __DIR__ . '/db.php';

    $errors = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm'] ?? '';

        if ($name === '' || $email === '' || $password === '' || $confirm === '') {
            $errors[] = 'Please fill in all fields.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }

        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }

        if (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters.';
        }

        if (empty($errors)) {
            // Check if email already exists
            $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
            if (!$stmt) {
                $errors[] = 'Server error (prepare failed).';
            } else {
                $stmt->bind_param('s', $email);
                $stmt->execute();
                $res = $stmt->get_result();
                if ($res && $res->fetch_assoc()) {
                    $errors[] = 'Email is already registered.';
                }
                $stmt->close();
            }
        }

        if (empty($errors)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user';
            $stmt = $conn->prepare('INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)');
            if (!$stmt) {
                $errors[] = 'Server error (prepare failed).';
            } else {
              $stmt->bind_param('ssss', $name, $email, $hash, $role);
                if ($stmt->execute()) {
                    // Registration successful. Redirect to login.
                    header('Location: logiin.php');
                    exit;
                } else {
                    $errors[] = 'Failed to create account.';
                }
                $stmt->close();
            }
        }

        // Close connection
        $conn->close();
    }
    ?>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <?php foreach ($errors as $e): ?>
          <div><?php echo htmlspecialchars($e); ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
      <div class="mb-3">
        <div class="data">
          <label for="name" class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" id="name" placeholder="John Doe" required />
        </div>
      </div>
      <div class="d-grid mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email" name="email" class="form-control" id="email" placeholder="you@example.com" required />
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" class="form-control" id="password" placeholder="Enter password" required />
      </div>
      <div class="mb-3">
        <label for="confirm" class="form-label">Confirm Password</label>
        <input type="password" name="confirm" class="form-control" id="confirm" placeholder="Re-enter password" required />
      </div>
      <button type="submit" class="btn btn-success w-100">Register</button>
      <p class="mt-3 text-center">Already have an account? <a href="logiin.php">Login</a></p>
    </form>
  </div>

  <script>
    // Focus the first input after load
    document.addEventListener('DOMContentLoaded', function() {
      var e = document.getElementById('name');
      if (e) e.focus();
    });
  </script>

</body>
</html>
