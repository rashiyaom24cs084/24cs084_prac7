<?php
require_once __DIR__ . '/functions.php';
$user = current_user();
if (!$user) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Secure Portal</title>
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
    background: #f8fafc;
    min-height: 100vh;
    color: #334155;
  }

  .header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px 0;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
  }

  .header-content {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .logo {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 24px;
    font-weight: 700;
  }

  .user-menu {
    display: flex;
    align-items: center;
    gap: 20px;
  }

  .user-info {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .user-avatar {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
  }

  .logout-btn {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 8px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
  }

  .logout-btn:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-1px);
  }

  .main-content {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 20px;
  }

  .welcome-section {
    background: white;
    border-radius: 16px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    border: 1px solid #e2e8f0;
  }

  .welcome-title {
    font-size: 32px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 8px;
  }

  .welcome-subtitle {
    color: #64748b;
    font-size: 16px;
    margin-bottom: 20px;
  }

  .user-details {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
  }

  .user-detail-item {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #475569;
  }

  .user-detail-item i {
    color: #667eea;
    width: 20px;
  }

  .info-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
  }

  .info-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
  }

  .info-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
  }

  .info-card-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
  }

  .info-card-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: white;
  }

  .security-icon {
    background: linear-gradient(135deg, #10b981, #059669);
  }

  .session-icon {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
  }

  .info-card h3 {
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
  }

  .info-card p {
    color: #64748b;
    line-height: 1.6;
  }

  .info-card ul {
    list-style: none;
    margin-top: 12px;
  }

  .info-card li {
    padding: 8px 0;
    color: #475569;
    border-bottom: 1px solid #f1f5f9;
  }

  .info-card li:last-child {
    border-bottom: none;
  }

  .info-card li i {
    color: #10b981;
    margin-right: 8px;
    width: 16px;
  }

  .status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #dcfce7;
    color: #166534;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    margin-top: 12px;
  }

  .status-indicator {
    width: 8px;
    height: 8px;
    background: #22c55e;
    border-radius: 50%;
  }

  @media (max-width: 768px) {
    .header-content {
      flex-direction: column;
      gap: 16px;
      text-align: center;
    }

    .user-menu {
      flex-direction: column;
      gap: 12px;
    }

    .welcome-title {
      font-size: 24px;
    }

    .user-details {
      flex-direction: column;
      gap: 16px;
    }
  }
</style>
</head>
<body>
  <header class="header">
    <div class="header-content">
      <div class="logo">
        <i class="fas fa-shield-alt"></i>
        SecureApp
      </div>
      <div class="user-menu">
        <div class="user-info">
          <div class="user-avatar">
            <i class="fas fa-user"></i>
          </div>
          <div>
            <div style="font-weight: 600;"><?= e($user['fullName']) ?></div>
            <div style="font-size: 14px; opacity: 0.8;">@<?= e($user['username']) ?></div>
          </div>
        </div>
        <a href="logout.php" class="logout-btn">
          <i class="fas fa-sign-out-alt"></i>
          Logout
        </a>
      </div>
    </div>
  </header>

  <main class="main-content">
    <section class="welcome-section">
      <h1 class="welcome-title">Welcome back, <?= e($user['fullName']) ?>!</h1>
      <p class="welcome-subtitle">You're successfully logged into your secure dashboard</p>
      
      <div class="user-details">
        <div class="user-detail-item">
          <i class="fas fa-user"></i>
          <span><strong>Username:</strong> <?= e($user['username']) ?></span>
        </div>
        <div class="user-detail-item">
          <i class="fas fa-clock"></i>
          <span><strong>Login Time:</strong> <?= date('M j, Y \a\t g:i A') ?></span>
        </div>
      </div>

      <div class="status-badge">
        <div class="status-indicator"></div>
        Session Active
      </div>
    </section>

    <div class="info-cards">
      <div class="info-card">
        <div class="info-card-header">
          <div class="info-card-icon security-icon">
            <i class="fas fa-shield-alt"></i>
          </div>
          <h3>Security Features</h3>
        </div>
        <p>Your account is protected with advanced security measures:</p>
        <ul>
          <li><i class="fas fa-check"></i> Secure session management</li>
          <li><i class="fas fa-check"></i> Password hashing with bcrypt</li>
          <li><i class="fas fa-check"></i> HMAC-signed remember cookies</li>
          <li><i class="fas fa-check"></i> CSRF protection enabled</li>
        </ul>
      </div>

      <div class="info-card">
        <div class="info-card-header">
          <div class="info-card-icon session-icon">
            <i class="fas fa-clock"></i>
          </div>
          <h3>Session Management</h3>
        </div>
        <p>Understanding your session and remember me functionality:</p>
        <ul>
          <li><i class="fas fa-info-circle"></i> Sessions expire when browser closes</li>
          <li><i class="fas fa-info-circle"></i> "Remember Me" lasts 30 days</li>
          <li><i class="fas fa-info-circle"></i> Secure cookies with HttpOnly flag</li>
          <li><i class="fas fa-info-circle"></i> Automatic logout on inactivity</li>
        </ul>
      </div>
    </div>
  </main>
</body>
</html>