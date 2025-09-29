<?php
// create_user.php - Create new users with a proper interface
require_once __DIR__ . '/functions.php';

$message = '';
$success = false;

if ($_POST) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $fullname = $_POST['fullname'] ?? '';
    
    if ($username && $password && $fullname) {
        if (register_user($username, $password, $fullname)) {
            $message = "User '{$username}' created successfully!";
            $success = true;
        } else {
            $message = "Failed to create user. Username might already exist.";
        }
    } else {
        $message = "All fields are required.";
    }
} else {
    // Default user creation for demo purposes
    $username = 'student1';
    $password = 'password123';
    $fullname = 'Student One';

    if (register_user($username, $password, $fullname)) {
        $message = "Demo user created: {$username} / {$password}";
        $success = true;
    } else {
        $message = "Demo user already exists or creation failed.";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create User - Secure Portal</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }

  .container {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    width: 100%;
    max-width: 500px;
    border: 1px solid rgba(255, 255, 255, 0.2);
  }

  .header {
    text-align: center;
    margin-bottom: 30px;
  }

  .header h1 {
    color: #333;
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 8px;
  }

  .header p {
    color: #666;
    font-size: 14px;
  }

  .message {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .message.success {
    background: #d1fae5;
    color: #065f46;
    border-left: 4px solid #10b981;
  }

  .message.error {
    background: #fee;
    color: #c33;
    border-left: 4px solid #ef4444;
  }

  .form-group {
    margin-bottom: 20px;
  }

  .form-group label {
    display: block;
    margin-bottom: 8px;
    color: #333;
    font-weight: 500;
    font-size: 14px;
  }

  .form-group input {
    width: 100%;
    padding: 14px 16px;
    border: 2px solid #e1e5e9;
    border-radius: 12px;
    font-size: 16px;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.9);
  }

  .form-group input:focus {
    outline: none;
    border-color: #667eea;
    background: rgba(255, 255, 255, 1);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.15);
  }

  .btn {
    width: 100%;
    padding: 16px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
    margin-bottom: 12px;
  }

  .btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
  }

  .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 35px rgba(102, 126, 234, 0.3);
  }

  .btn-secondary {
    background: #f8fafc;
    color: #475569;
    border: 2px solid #e2e8f0;
  }

  .btn-secondary:hover {
    background: #e2e8f0;
    transform: translateY(-1px);
  }

  .footer-links {
    text-align: center;
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid #e1e5e9;
  }

  .footer-links a {
    color: #667eea;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    margin: 0 12px;
  }

  .footer-links a:hover {
    text-decoration: underline;
  }

  .demo-info {
    background: #f0f9ff;
    border: 1px solid #0ea5e9;
    border-radius: 8px;
    padding: 16px;
    margin-top: 20px;
  }

  .demo-info h4 {
    color: #0c4a6e;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: 600;
  }

  .demo-info p {
    color: #0369a1;
    font-size: 13px;
    line-height: 1.5;
  }

  @media (max-width: 480px) {
    .container {
      padding: 30px 20px;
    }
    
    .header h1 {
      font-size: 24px;
    }
  }
</style>
</head>
<body>
<div class="container">
  <div class="header">
    <h1><i class="fas fa-user-plus"></i> Create User</h1>
    <p>Add new users to the secure portal</p>
  </div>

  <?php if ($message): ?>
    <div class="message <?= $success ? 'success' : 'error' ?>">
      <i class="fas <?= $success ? 'fa-check-circle' : 'fa-exclamation-triangle' ?>"></i>
      <?= e($message) ?>
    </div>
  <?php endif; ?>

  <form method="post">
    <div class="form-group">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" required placeholder="Enter username">
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required placeholder="Enter password">
    </div>

    <div class="form-group">
      <label for="fullname">Full Name</label>
      <input type="text" id="fullname" name="fullname" required placeholder="Enter full name">
    </div>

    <button type="submit" class="btn btn-primary">
      <i class="fas fa-user-plus"></i> Create User
    </button>
  </form>

  <a href="login.php" class="btn btn-secondary">
    <i class="fas fa-sign-in-alt"></i> Back to Login
  </a>

  <div class="demo-info">
    <h4><i class="fas fa-info-circle"></i> Demo Information</h4>
    <p>A demo user has been automatically created for testing purposes:<br>
    <strong>Username:</strong> student1<br>
    <strong>Password:</strong> password123</p>
  </div>

  <div class="footer-links">
    <a href="login.php">Login</a>
    <a href="dashboard.php">Dashboard</a>
  </div>
</div>
</body>
</html>