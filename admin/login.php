<?php
session_start();
require_once __DIR__ . '/../db.php';
function safe($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  if ($email === '' || $password === '') {
    $message = 'Email and password are required.';
  } elseif ($email === $ADMIN_EMAIL && $password === $ADMIN_PASS) {
    $_SESSION['admin'] = true;
    $_SESSION['admin_email'] = $email;
    $_SESSION['admin_login_time'] = date('Y-m-d H:i:s');
    header('Location: index.php');
    exit;
  } else {
    $message = 'Invalid admin credentials.';
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | Graviton Sports</title>
  <link rel="stylesheet" href="../style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <main style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 4rem 2rem;">
    <div style="max-width: 450px; width: 100%;">
      <div class="centered-section-header">
        <span class="section-label">SECURE ACCESS</span>
        <h2>ADMIN <span class="text-red">LOGIN</span></h2>
        <p style="color: #888; font-size: 0.9rem;">Dashboard Management Portal</p>
      </div>
      
      <?php if ($message): ?>
        <div style="background: rgba(230, 28, 36, 0.1); border: 1px solid var(--primary-red); color: var(--primary-red); padding: 1.2rem; margin-bottom: 2rem; border-radius: 4px; display: flex; align-items: center; gap: 1rem;">
          <i class="fas fa-exclamation-circle fa-lg"></i>
          <span><?php echo safe($message); ?></span>
        </div>
      <?php endif; ?>

      <form action="login.php" method="POST" style="background: #0d0d0d; border: 1px solid rgba(255,255,255,0.08); padding: 2.5rem; border-radius: 4px;">
        <div class="form-row">
          <label for="email" style="color: #fff; font-weight: 600; margin-bottom: 0.5rem; display: block; font-size: 0.85rem; letter-spacing: 1px;">
            <i class="fas fa-user-shield" style="color: var(--primary-red); margin-right: 0.5rem;"></i>ADMIN EMAIL
          </label>
          <input type="email" id="email" name="email" required placeholder="admin@gmail.com" style="width: 100%; background: #111; border: 1px solid #222; color: #fff; padding: 0.9rem; outline: none; border-radius: 4px;">
        </div>
        <div class="form-row">
          <label for="password" style="color: #fff; font-weight: 600; margin-bottom: 0.5rem; display: block; font-size: 0.85rem; letter-spacing: 1px;">
            <i class="fas fa-lock" style="color: var(--primary-red); margin-right: 0.5rem;"></i>PASSWORD
          </label>
          <input type="password" id="password" name="password" required placeholder="••••••••" style="width: 100%; background: #111; border: 1px solid #222; color: #fff; padding: 0.9rem; outline: none; border-radius: 4px;">
        </div>
        <button type="submit" class="btn btn-primary btn-glow" style="width: 100%; padding: 1rem; margin-top: 1.5rem; font-size: 0.9rem; letter-spacing: 2px;">
          <i class="fas fa-sign-in-alt"></i> LOGIN TO DASHBOARD
        </button>
      </form>
      
      <div style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); padding: 1.5rem; margin-top: 2rem; border-radius: 4px; text-align: center;">
        <p style="font-size: 0.8rem; color: #666; margin-bottom: 0.5rem;">
          <i class="fas fa-info-circle" style="color: var(--primary-red);"></i> Default Credentials
        </p>
        <p style="font-size: 0.85rem; color: #888;">
          Email: <strong style="color: #fff;"><?php echo safe($ADMIN_EMAIL); ?></strong><br>
          Password: <strong style="color: #fff;"><?php echo safe($ADMIN_PASS); ?></strong>
        </p>
      </div>
    </div>
  </main>
</body>
</html>
