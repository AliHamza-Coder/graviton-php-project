<?php
require_once __DIR__ . '/db.php';
session_start();
function safe($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

// Check if already logged in
if (isset($_SESSION['user_id'])) {
  header('Location: dashboard.php');
  exit;
}

$msg = '';
$msgType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $remember = isset($_POST['remember']);
  
  // Backend Validation
  if ($email === '' || $password === '') {
    $msg = 'Email and password are required.';
    $msgType = 'error';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $msg = 'Invalid email format.';
    $msgType = 'error';
  } else {
    $stmt = mysqli_prepare($conn, "SELECT id, name, email, password_hash FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
      if (password_verify($password, $row['password_hash'])) {
        // Create Session
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_name'] = $row['name'];
        $_SESSION['user_email'] = $row['email'];
        $_SESSION['login_time'] = date('Y-m-d H:i:s');
        
        // Create Cookie if "Remember Me" is checked
        if ($remember) {
          setcookie('user_name', $row['name'], time() + (86400 * 30), '/'); // 30 days
          setcookie('last_login', date('Y-m-d H:i:s'), time() + (86400 * 30), '/');
        }
        
        header('Location: dashboard.php');
        exit;
      } else {
        $msg = 'Invalid password.';
        $msgType = 'error';
      }
    } else {
      $msg = 'No account found with this email.';
      $msgType = 'error';
    }
    mysqli_stmt_close($stmt);
  }
}

// Check for cookie
$cookieUser = isset($_COOKIE['user_name']) ? $_COOKIE['user_name'] : '';
$lastLogin = isset($_COOKIE['last_login']) ? $_COOKIE['last_login'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Graviton Sports</title>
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
        <a href="login.php" class="active">LOGIN</a>
        <a href="contact.php">CONTACT</a>
      </nav>
    </div>
  </header>

  <main class="container" style="padding: 8rem 0;">
    <div style="max-width: 500px; margin: 0 auto;">
      <div class="centered-section-header">
        <span class="section-label">WELCOME BACK</span>
        <h2>USER <span class="text-red">LOGIN</span></h2>
        <p style="color: #888; font-size: 0.9rem;">Access your dashboard</p>
      </div>

      <?php if ($cookieUser): ?>
        <div class="data-box" style="background: rgba(46, 204, 113, 0.1); border: 1px solid #2ecc71; padding: 1rem; margin-bottom: 2rem; border-radius: 4px; color: #2ecc71;">
          <i class="fas fa-cookie-bite"></i> 
          <strong>Cookie Found:</strong> Welcome back, <?php echo safe($cookieUser); ?>!
          <br><small style="opacity: 0.8;">Last login: <?php echo safe($lastLogin); ?></small>
        </div>
      <?php endif; ?>

      <?php if ($msg): ?>
        <div class="note-box" style="background: rgba(230, 28, 36, 0.1); border: 1px solid var(--primary-red); color: var(--primary-red); padding: 1rem; margin-bottom: 2rem; border-radius: 4px;">
          <i class="fas fa-exclamation-circle"></i> <?php echo safe($msg); ?>
        </div>
      <?php endif; ?>

      <form action="login.php" method="POST" style="background: #0d0d0d; border: 1px solid rgba(255,255,255,0.08); padding: 2.5rem; border-radius: 4px;">
        <div class="form-row">
          <label for="email" style="color: #fff; font-weight: 600; margin-bottom: 0.5rem; display: block; font-size: 0.85rem; letter-spacing: 1px;">EMAIL ADDRESS</label>
          <input type="email" id="email" name="email" required placeholder="your@email.com" style="width: 100%; background: #111; border: 1px solid #222; color: #fff; padding: 0.9rem; outline: none; border-radius: 4px;">
        </div>

        <div class="form-row">
          <label for="password" style="color: #fff; font-weight: 600; margin-bottom: 0.5rem; display: block; font-size: 0.85rem; letter-spacing: 1px;">PASSWORD</label>
          <input type="password" id="password" name="password" required placeholder="Enter your password" style="width: 100%; background: #111; border: 1px solid #222; color: #fff; padding: 0.9rem; outline: none; border-radius: 4px;">
        </div>

        <div style="display: flex; align-items: center; gap: 0.5rem; margin: 1.5rem 0;">
          <input type="checkbox" id="remember" name="remember" style="width: 18px; height: 18px; cursor: pointer;">
          <label for="remember" style="color: #ccc; font-size: 0.85rem; cursor: pointer;">
            Remember me (creates cookie for 30 days)
          </label>
        </div>

        <button type="submit" class="btn btn-primary btn-glow" style="width: 100%; padding: 1rem; font-size: 0.9rem; letter-spacing: 2px;">
          <i class="fas fa-sign-in-alt"></i> LOGIN TO DASHBOARD
        </button>
      </form>

      <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.05);">
        <p style="color: #888; font-size: 0.9rem;">
          Don't have an account? 
          <a href="register.php" style="color: var(--primary-red); font-weight: 600; text-decoration: underline;">Register here</a>
        </p>
      </div>

      <div style="margin-top: 2rem; padding: 1.5rem; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); border-radius: 4px;">
        <h4 style="font-size: 0.9rem; margin-bottom: 1rem; color: var(--primary-red);">
          <i class="fas fa-info-circle"></i> Session & Cookie Info
        </h4>
        <ul style="font-size: 0.8rem; color: #888; line-height: 1.8; list-style: none;">
          <li><i class="fas fa-check" style="color: var(--primary-red);"></i> Session stores: User ID, Name, Email, Login Time</li>
          <li><i class="fas fa-check" style="color: var(--primary-red);"></i> Cookie stores: Username & Last Login (if "Remember Me" checked)</li>
          <li><i class="fas fa-check" style="color: var(--primary-red);"></i> Session destroyed on logout</li>
        </ul>
      </div>
    </div>
  </main>
</body>
</html>
