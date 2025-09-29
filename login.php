<?php
require_once __DIR__ . '/functions.php';
$user = current_user();
if ($user) {
    header('Location: dashboard.php');
    exit;
}
$err = $_GET['err'] ?? '';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Secure Portal</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

  .login-container {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    width: 100%;
    max-width: 420px;
    border: 1px solid rgba(255, 255, 255, 0.2);
  }

  .logo {
    text-align: center;
    margin-bottom: 30px;
  }

  .logo h1 {
    color: #333;
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 8px;
  }

  .logo p {
    color: #666;
    font-size: 14px;
    font-weight: 400;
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

  .form-group input[type="text"],
  .form-group input[type="password"] {
    width: 100%;
    padding: 14px 16px;
    border: 2px solid #e1e5e9;
    border-radius: 12px;
    font-size: 16px;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.9);
  }

  .form-group input[type="text"]:focus,
  .form-group input[type="password"]:focus {
    outline: none;
    border-color: #667eea;
    background: rgba(255, 255, 255, 1);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.15);
  }

  .checkbox-group {
    display: flex;
    align-items: center;
    margin-bottom: 24px;
    gap: 10px;
  }

  .checkbox-group input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: #667eea;
    cursor: pointer;
  }

  .checkbox-group label {
    color: #555;
    font-size: 14px;
    cursor: pointer;
    margin: 0;
  }

  .login-btn {
    width: 100%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 16px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .login-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 35px rgba(102, 126, 234, 0.3);
  }

  .login-btn:active {
    transform: translateY(0);
  }

  .error-message {
    background: #fee;
    color: #c33;
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    border-left: 4px solid #c33;
    font-size: 14px;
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
  }

  .footer-links a:hover {
    text-decoration: underline;
  }

  @media (max-width: 480px) {
    .login-container {
      padding: 30px 20px;
    }
    
    .logo h1 {
      font-size: 28px;
    }
  }
</style>
</head>
<body>
<div class="login-container">
  <div class="logo">
    <h1>🔐 SecureApp</h1>
    <p>Welcome back! Please sign in to continue</p>
  </div>

  <?php if ($err): ?>
    <div class="error-message">
      <?= e($err) ?>
    </div>
  <?php endif; ?>

  <form method="post" action="authenticate.php" autocomplete="off">
    <div class="form-group">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" required placeholder="Enter your username">
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required placeholder="Enter your password">
    </div>

    <div class="checkbox-group">
      <input type="checkbox" id="remember" name="remember" value="1">
      <label for="remember">Remember me for 30 days</label>
    </div>

    <button type="submit" class="login-btn">Sign In</button>
  </form>

  <div class="footer-links">
    <a href="create_user.php">Need an account? Contact administrator</a>
  </div>
</div>
</body>
</html>