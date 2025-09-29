<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SecureApp - Secure Portal</title>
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
    color: white;
    overflow-x: hidden;
  }

  .hero {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 20px;
    position: relative;
  }

  .hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><radialGradient id="a" cx="50%" cy="50%"><stop offset="0%" stop-color="white" stop-opacity="0.1"/><stop offset="100%" stop-color="white" stop-opacity="0"/></radialGradient></defs><circle cx="200" cy="200" r="100" fill="url(%23a)"/><circle cx="800" cy="300" r="150" fill="url(%23a)"/><circle cx="300" cy="700" r="120" fill="url(%23a)"/><circle cx="700" cy="800" r="80" fill="url(%23a)"/></svg>');
    opacity: 0.3;
    animation: float 20s ease-in-out infinite;
  }

  @keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
  }

  .hero-content {
    max-width: 800px;
    z-index: 1;
    position: relative;
  }

  .logo {
    font-size: 4rem;
    margin-bottom: 1rem;
    animation: bounceIn 1s ease;
  }

  @keyframes bounceIn {
    0% { opacity: 0; transform: scale(0.3); }
    50% { transform: scale(1.1); }
    100% { opacity: 1; transform: scale(1); }
  }

  .hero h1 {
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    animation: slideInUp 1s ease 0.2s both;
  }

  .hero p {
    font-size: 1.25rem;
    margin-bottom: 2rem;
    opacity: 0.9;
    animation: slideInUp 1s ease 0.4s both;
  }

  @keyframes slideInUp {
    from {
      opacity: 0;
      transform: translateY(30px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .cta-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
    animation: slideInUp 1s ease 0.6s both;
  }

  .btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 16px 32px;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .btn-primary {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: 2px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
  }

  .btn-primary:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-3px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
  }

  .btn-secondary {
    background: white;
    color: #667eea;
    border: 2px solid white;
  }

  .btn-secondary:hover {
    background: transparent;
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
  }

  .features {
    padding: 80px 20px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
  }

  .features-container {
    max-width: 1200px;
    margin: 0 auto;
  }

  .features h2 {
    text-align: center;
    font-size: 2.5rem;
    margin-bottom: 3rem;
    font-weight: 700;
  }

  .features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
  }

  .feature-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 16px;
    padding: 30px;
    text-align: center;
    transition: all 0.3s ease;
  }

  .feature-card:hover {
    transform: translateY(-10px);
    background: rgba(255, 255, 255, 0.2);
  }

  .feature-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    display: block;
  }

  .feature-card h3 {
    font-size: 1.5rem;
    margin-bottom: 1rem;
    font-weight: 600;
  }

  .feature-card p {
    opacity: 0.9;
    line-height: 1.6;
  }

  .footer {
    text-align: center;
    padding: 40px 20px;
    background: rgba(0, 0, 0, 0.2);
  }

  .footer p {
    opacity: 0.8;
    margin-bottom: 10px;
  }

  .footer-links {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
  }

  .footer-links a {
    color: white;
    text-decoration: none;
    opacity: 0.8;
    transition: opacity 0.3s ease;
  }

  .footer-links a:hover {
    opacity: 1;
  }

  @media (max-width: 768px) {
    .hero h1 {
      font-size: 2.5rem;
    }

    .logo {
      font-size: 3rem;
    }

    .hero p {
      font-size: 1.1rem;
    }

    .cta-buttons {
      flex-direction: column;
      align-items: center;
    }

    .btn {
      width: 100%;
      max-width: 300px;
    }

    .features h2 {
      font-size: 2rem;
    }
  }
</style>
</head>
<body>
  <main class="hero">
    <div class="hero-content">
      <div class="logo">🔐</div>
      <h1>SecureApp</h1>
      <p>A modern, secure authentication portal with advanced security features and beautiful design</p>
      
      <div class="cta-buttons">
        <a href="login.php" class="btn btn-primary">
          <i class="fas fa-sign-in-alt"></i>
          Login
        </a>
        <a href="create_user.php" class="btn btn-secondary">
          <i class="fas fa-user-plus"></i>
          Create Account
        </a>
      </div>
    </div>
  </main>

  <section class="features">
    <div class="features-container">
      <h2>Security Features</h2>
      <div class="features-grid">
        <div class="feature-card">
          <i class="fas fa-shield-alt feature-icon"></i>
          <h3>Advanced Security</h3>
          <p>Military-grade encryption with bcrypt password hashing and secure session management</p>
        </div>
        
        <div class="feature-card">
          <i class="fas fa-key feature-icon"></i>
          <h3>Secure Authentication</h3>
          <p>HMAC-signed remember cookies and CSRF protection for maximum security</p>
        </div>
        
        <div class="feature-card">
          <i class="fas fa-mobile-alt feature-icon"></i>
          <h3>Responsive Design</h3>
          <p>Beautiful, modern interface that works perfectly on all devices and screen sizes</p>
        </div>
        
        <div class="feature-card">
          <i class="fas fa-clock feature-icon"></i>
          <h3>Session Management</h3>
          <p>Smart session handling with automatic logout and "Remember Me" functionality</p>
        </div>
        
        <div class="feature-card">
          <i class="fas fa-code feature-icon"></i>
          <h3>Clean Code</h3>
          <p>Well-structured PHP code following security best practices and modern standards</p>
        </div>
        
        <div class="feature-card">
          <i class="fas fa-users feature-icon"></i>
          <h3>User Management</h3>
          <p>Easy user creation and management with secure data storage</p>
        </div>
      </div>
    </div>
  </section>

  <footer class="footer">
    <p>&copy; 2025 SecureApp. Built with security and beauty in mind.</p>
    <div class="footer-links">
      <a href="login.php">Login</a>
      <a href="create_user.php">Create User</a>
      <a href="dashboard.php">Dashboard</a>
    </div>
  </footer>
</body>
</html>
