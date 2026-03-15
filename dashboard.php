<?php
require_once __DIR__ . '/db.php';
session_start();
function safe($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

// Get user data from session
$userName = $_SESSION['user_name'] ?? 'User';
$userEmail = $_SESSION['user_email'] ?? '';
$loginTime = $_SESSION['login_time'] ?? '';

// Check cookies
$cookieUser = isset($_COOKIE['user_name']) ? $_COOKIE['user_name'] : 'Not Set';
$lastLogin = isset($_COOKIE['last_login']) ? $_COOKIE['last_login'] : 'Not Set';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | Graviton Sports</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <header class="simple-header">
    <div class="container">
      <div class="logo">
        <a href="index.html">
          <img src="./images/GRAVITON SPORTS for website.png" alt="Graviton Sports" style="height: 50px;">
        </a>
      </div>
      <nav class="simple-nav">
        <a href="index.html">HOME</a>
        <a href="dashboard.php" class="active">DASHBOARD</a>
        <a href="contact.php">CONTACT</a>
        <a href="logout.php" style="color: var(--primary-red);"><i class="fas fa-sign-out-alt"></i> LOGOUT</a>
      </nav>
    </div>
  </header>

  <main class="container" style="padding: 8rem 0;">
    <div style="max-width: 900px; margin: 0 auto;">
      <div class="centered-section-header">
        <span class="section-label">WELCOME</span>
        <h2>USER <span class="text-red">DASHBOARD</span></h2>
        <p style="color: #888; font-size: 0.9rem;">Hello, <?php echo safe($userName); ?>!</p>
      </div>

      <!-- Session Data Card -->
      <div style="background: linear-gradient(135deg, rgba(230, 28, 36, 0.1) 0%, rgba(230, 28, 36, 0.05) 100%); border: 1px solid var(--primary-red); padding: 2.5rem; margin-bottom: 2rem; border-radius: 4px;">
        <h3 style="font-size: 1.3rem; margin-bottom: 1.5rem; color: var(--primary-red);">
          <i class="fas fa-user-circle"></i> Session Information
        </h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
          <div style="background: rgba(0,0,0,0.3); padding: 1.5rem; border-radius: 4px;">
            <div style="font-size: 0.75rem; color: #888; margin-bottom: 0.5rem; letter-spacing: 1px;">USER ID</div>
            <div style="font-size: 1.5rem; font-weight: 700; color: #fff;">#<?php echo safe($_SESSION['user_id']); ?></div>
          </div>
          <div style="background: rgba(0,0,0,0.3); padding: 1.5rem; border-radius: 4px;">
            <div style="font-size: 0.75rem; color: #888; margin-bottom: 0.5rem; letter-spacing: 1px;">FULL NAME</div>
            <div style="font-size: 1.2rem; font-weight: 700; color: #fff;"><?php echo safe($userName); ?></div>
          </div>
          <div style="background: rgba(0,0,0,0.3); padding: 1.5rem; border-radius: 4px;">
            <div style="font-size: 0.75rem; color: #888; margin-bottom: 0.5rem; letter-spacing: 1px;">EMAIL</div>
            <div style="font-size: 0.9rem; font-weight: 600; color: #fff;"><?php echo safe($userEmail); ?></div>
          </div>
          <div style="background: rgba(0,0,0,0.3); padding: 1.5rem; border-radius: 4px;">
            <div style="font-size: 0.75rem; color: #888; margin-bottom: 0.5rem; letter-spacing: 1px;">LOGIN TIME</div>
            <div style="font-size: 0.85rem; font-weight: 600; color: #fff;"><?php echo safe($loginTime); ?></div>
          </div>
        </div>
      </div>

      <!-- Cookie Data Card -->
      <div style="background: #0d0d0d; border: 1px solid rgba(255,255,255,0.08); padding: 2.5rem; margin-bottom: 2rem; border-radius: 4px;">
        <h3 style="font-size: 1.3rem; margin-bottom: 1.5rem; color: #fff;">
          <i class="fas fa-cookie-bite" style="color: var(--primary-red);"></i> Cookie Information
        </h3>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
          <div style="background: rgba(255,255,255,0.02); padding: 1.5rem; border-radius: 4px; border-left: 3px solid var(--primary-red);">
            <div style="font-size: 0.75rem; color: #888; margin-bottom: 0.5rem; letter-spacing: 1px;">COOKIE: USER_NAME</div>
            <div style="font-size: 1.1rem; font-weight: 600; color: #fff;"><?php echo safe($cookieUser); ?></div>
          </div>
          <div style="background: rgba(255,255,255,0.02); padding: 1.5rem; border-radius: 4px; border-left: 3px solid var(--primary-red);">
            <div style="font-size: 0.75rem; color: #888; margin-bottom: 0.5rem; letter-spacing: 1px;">COOKIE: LAST_LOGIN</div>
            <div style="font-size: 0.9rem; font-weight: 600; color: #fff;"><?php echo safe($lastLogin); ?></div>
          </div>
        </div>
        <div style="margin-top: 1.5rem; padding: 1rem; background: rgba(230, 28, 36, 0.05); border-radius: 4px; font-size: 0.8rem; color: #ccc;">
          <i class="fas fa-info-circle" style="color: var(--primary-red);"></i> 
          Cookies are set when you check "Remember Me" during login. They expire after 30 days.
        </div>
      </div>

      <!-- Quick Actions -->
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <a href="contact.php" style="background: #0d0d0d; border: 1px solid rgba(255,255,255,0.08); padding: 2rem; border-radius: 4px; text-align: center; transition: all 0.3s; display: block;">
          <i class="fas fa-envelope fa-2x" style="color: var(--primary-red); margin-bottom: 1rem;"></i>
          <h4 style="font-size: 1rem; margin-bottom: 0.5rem;">Contact Us</h4>
          <p style="font-size: 0.8rem; color: #888;">Send us a message</p>
        </a>
        <a href="logout.php" style="background: #0d0d0d; border: 1px solid rgba(255,255,255,0.08); padding: 2rem; border-radius: 4px; text-align: center; transition: all 0.3s; display: block;">
          <i class="fas fa-sign-out-alt fa-2x" style="color: var(--primary-red); margin-bottom: 1rem;"></i>
          <h4 style="font-size: 1rem; margin-bottom: 0.5rem;">Logout</h4>
          <p style="font-size: 0.8rem; color: #888;">End your session</p>
        </a>
      </div>

      <!-- Technical Info for Viva -->
      <div style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); padding: 2rem; border-radius: 4px;">
        <h4 style="font-size: 1rem; margin-bottom: 1rem; color: var(--primary-red);">
          <i class="fas fa-graduation-cap"></i> Technical Implementation (For Viva)
        </h4>
        <ul style="font-size: 0.85rem; color: #888; line-height: 2; list-style: none;">
          <li><i class="fas fa-check" style="color: var(--primary-red);"></i> <strong>Sessions:</strong> Used to store user data after login (user_id, name, email, login_time)</li>
          <li><i class="fas fa-check" style="color: var(--primary-red);"></i> <strong>Cookies:</strong> Optional "Remember Me" feature stores username & last login for 30 days</li>
          <li><i class="fas fa-check" style="color: var(--primary-red);"></i> <strong>Session Security:</strong> Dashboard cannot be accessed without login (redirects to login.php)</li>
          <li><i class="fas fa-check" style="color: var(--primary-red);"></i> <strong>Logout:</strong> Destroys session and deletes cookies using session_destroy() and setcookie()</li>
          <li><i class="fas fa-check" style="color: var(--primary-red);"></i> <strong>Validation:</strong> Both frontend (JavaScript) and backend (PHP) validation implemented</li>
        </ul>
      </div>
    </div>
  </main>
</body>
</html>
