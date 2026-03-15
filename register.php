<?php
require_once __DIR__ . '/db.php';
session_start();
function safe($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
$msg = '';
$msgType = '';

// Handle POST (Registration Form)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $confirm = $_POST['confirm_password'] ?? '';
  
  // Backend Validation
  if ($name === '' || $email === '' || $password === '' || $confirm === '') {
    $msg = 'All fields are required.';
    $msgType = 'error';
  } elseif (!preg_match('/^[A-Za-z ]+$/', $name)) {
    $msg = 'Name must contain only letters and spaces.';
    $msgType = 'error';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $msg = 'Invalid email format.';
    $msgType = 'error';
  } elseif (strlen($password) < 6) {
    $msg = 'Password must be at least 6 characters.';
    $msgType = 'error';
  } elseif ($password !== $confirm) {
    $msg = 'Passwords do not match.';
    $msgType = 'error';
  } else {
    // Check if email exists
    $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($check, 's', $email);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);
    if (mysqli_stmt_num_rows($check) > 0) {
      $msg = 'Email already registered.';
      $msgType = 'error';
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password_hash) VALUES (?,?,?)");
      mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $hash);
      if (mysqli_stmt_execute($stmt)) {
        $msg = 'Registration successful! Redirecting to login...';
        $msgType = 'success';
        header("refresh:2;url=login.php");
      } else {
        $msg = 'Registration failed. Try again.';
        $msgType = 'error';
      }
      mysqli_stmt_close($stmt);
    }
    mysqli_stmt_close($check);
  }
}

// Handle GET (Display submitted data from URL)
$getData = '';
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['name'])) {
  $getData = 'GET Data Received: Name = ' . safe($_GET['name']) . ', Email = ' . safe($_GET['email'] ?? 'N/A');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | Graviton Sports</title>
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
        <a href="register.php" class="active">REGISTER</a>
        <a href="login.php">LOGIN</a>
        <a href="contact.php">CONTACT</a>
      </nav>
    </div>
  </header>

  <main class="container" style="padding: 8rem 0;">
    <div style="max-width: 600px; margin: 0 auto;">
      <div class="centered-section-header">
        <span class="section-label">CREATE ACCOUNT</span>
        <h2>USER <span class="text-red">REGISTRATION</span></h2>
        <p style="color: #888; font-size: 0.9rem;">Join Graviton Sports community</p>
      </div>

      <?php if ($getData): ?>
        <div class="data-box" style="background: rgba(230, 28, 36, 0.1); border: 1px solid var(--primary-red); padding: 1rem; margin-bottom: 2rem; border-radius: 4px;">
          <i class="fas fa-info-circle" style="color: var(--primary-red);"></i> 
          <strong>GET Method Demo:</strong> <?php echo $getData; ?>
          <br><small style="opacity: 0.7;">Data is visible in URL (not secure for passwords)</small>
        </div>
      <?php endif; ?>

      <?php if ($msg): ?>
        <div class="note-box" style="background: <?php echo $msgType === 'success' ? 'rgba(46, 204, 113, 0.1)' : 'rgba(230, 28, 36, 0.1)'; ?>; border: 1px solid <?php echo $msgType === 'success' ? '#2ecc71' : 'var(--primary-red)'; ?>; color: <?php echo $msgType === 'success' ? '#2ecc71' : 'var(--primary-red)'; ?>; padding: 1rem; margin-bottom: 2rem; border-radius: 4px;">
          <i class="fas fa-<?php echo $msgType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i> <?php echo safe($msg); ?>
        </div>
      <?php endif; ?>

      <!-- POST Form (Secure Registration) -->
      <form id="registerForm" action="register.php" method="POST" onsubmit="return validateRegisterForm()" style="background: #0d0d0d; border: 1px solid rgba(255,255,255,0.08); padding: 2.5rem; border-radius: 4px;">
        <div style="background: rgba(230, 28, 36, 0.05); padding: 1rem; margin-bottom: 2rem; border-left: 3px solid var(--primary-red); font-size: 0.85rem;">
          <strong>POST Method:</strong> Secure form submission (data not visible in URL)
        </div>

        <div class="form-row">
          <label for="name" style="color: #fff; font-weight: 600; margin-bottom: 0.5rem; display: block; font-size: 0.85rem; letter-spacing: 1px;">FULL NAME</label>
          <input type="text" id="name" name="name" required pattern="[A-Za-z ]+" placeholder="Enter your full name" style="width: 100%; background: #111; border: 1px solid #222; color: #fff; padding: 0.9rem; outline: none; border-radius: 4px;">
          <small style="color: #666; font-size: 0.75rem; display: block; margin-top: 0.3rem;">Only letters and spaces allowed</small>
        </div>

        <div class="form-row">
          <label for="email" style="color: #fff; font-weight: 600; margin-bottom: 0.5rem; display: block; font-size: 0.85rem; letter-spacing: 1px;">EMAIL ADDRESS</label>
          <input type="email" id="email" name="email" required placeholder="your@email.com" style="width: 100%; background: #111; border: 1px solid #222; color: #fff; padding: 0.9rem; outline: none; border-radius: 4px;">
        </div>

        <div class="form-row">
          <label for="password" style="color: #fff; font-weight: 600; margin-bottom: 0.5rem; display: block; font-size: 0.85rem; letter-spacing: 1px;">PASSWORD</label>
          <input type="password" id="password" name="password" required minlength="6" placeholder="Minimum 6 characters" style="width: 100%; background: #111; border: 1px solid #222; color: #fff; padding: 0.9rem; outline: none; border-radius: 4px;">
        </div>

        <div class="form-row">
          <label for="confirm_password" style="color: #fff; font-weight: 600; margin-bottom: 0.5rem; display: block; font-size: 0.85rem; letter-spacing: 1px;">CONFIRM PASSWORD</label>
          <input type="password" id="confirm_password" name="confirm_password" required minlength="6" placeholder="Re-enter password" style="width: 100%; background: #111; border: 1px solid #222; color: #fff; padding: 0.9rem; outline: none; border-radius: 4px;">
        </div>

        <button type="submit" class="btn btn-primary btn-glow" style="width: 100%; padding: 1rem; margin-top: 1.5rem; font-size: 0.9rem; letter-spacing: 2px;">
          <i class="fas fa-user-plus"></i> CREATE ACCOUNT
        </button>
      </form>

      <!-- GET Form Demo (For Educational Purpose) -->
      <div style="margin-top: 3rem; padding: 2rem; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); border-radius: 4px;">
        <h3 style="font-size: 1.2rem; margin-bottom: 1rem; color: var(--primary-red);">
          <i class="fas fa-graduation-cap"></i> GET Method Demo
        </h3>
        <p style="font-size: 0.85rem; color: #888; margin-bottom: 1.5rem;">
          This form uses GET method to show data in URL (for learning purposes only)
        </p>
        <form action="register.php" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap;">
          <input type="text" name="name" placeholder="Name" required style="flex: 1; min-width: 200px; background: #111; border: 1px solid #222; color: #fff; padding: 0.7rem; border-radius: 4px;">
          <input type="email" name="email" placeholder="Email" required style="flex: 1; min-width: 200px; background: #111; border: 1px solid #222; color: #fff; padding: 0.7rem; border-radius: 4px;">
          <button type="submit" class="btn btn-outline" style="padding: 0.7rem 1.5rem;">
            <i class="fas fa-paper-plane"></i> SEND VIA GET
          </button>
        </form>
      </div>

      <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.05);">
        <p style="color: #888; font-size: 0.9rem;">
          Already have an account? 
          <a href="login.php" style="color: var(--primary-red); font-weight: 600; text-decoration: underline;">Login here</a>
        </p>
      </div>
    </div>
  </main>

  <script src="script.js"></script>
</body>
</html>
