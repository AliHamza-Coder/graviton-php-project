<?php
require_once __DIR__ . '/db.php';
session_start();
function safe($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
$msg = '';
$msgType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $message = trim($_POST['message'] ?? '');
  
  // Backend Validation
  if ($name === '' || $email === '' || $message === '') {
    $msg = 'All fields are required.';
    $msgType = 'error';
  } elseif (!preg_match('/^[A-Za-z ]+$/', $name)) {
    $msg = 'Name must contain only letters and spaces.';
    $msgType = 'error';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $msg = 'Invalid email format.';
    $msgType = 'error';
  } elseif (strlen($message) < 10) {
    $msg = 'Message must be at least 10 characters.';
    $msgType = 'error';
  } else {
    $stmt = mysqli_prepare($conn, "INSERT INTO contacts (name, email, message) VALUES (?,?,?)");
    mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $message);
    if (mysqli_stmt_execute($stmt)) {
      $msg = 'Message sent successfully! We will get back to you soon.';
      $msgType = 'success';
    } else {
      $msg = 'Failed to save message. Please try again.';
      $msgType = 'error';
    }
    mysqli_stmt_close($stmt);
  }
}

$userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '';
$userEmail = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us | Graviton Sports</title>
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
        <a href="contact.php" class="active">CONTACT</a>
        <a href="admin/login.php">ADMIN</a>
      </nav>
    </div>
  </header>

  <main class="container" style="padding: 8rem 0;">
    <div style="max-width: 1200px; margin: 0 auto;">
      <div class="centered-section-header">
        <span class="section-label">GET IN TOUCH</span>
        <h2>CONTACT <span class="text-red">US</span></h2>
        <p style="color: #888; font-size: 0.9rem; max-width: 600px; margin: 0 auto;">Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; margin-top: 4rem; align-items: start;">
        <!-- Contact Form -->
        <div>
          <?php if ($msg): ?>
            <div style="background: <?php echo $msgType === 'success' ? 'rgba(46, 204, 113, 0.1)' : 'rgba(230, 28, 36, 0.1)'; ?>; border: 1px solid <?php echo $msgType === 'success' ? '#2ecc71' : 'var(--primary-red)'; ?>; color: <?php echo $msgType === 'success' ? '#2ecc71' : 'var(--primary-red)'; ?>; padding: 1.2rem; margin-bottom: 2rem; border-radius: 4px; display: flex; align-items: center; gap: 1rem;">
              <i class="fas fa-<?php echo $msgType === 'success' ? 'check-circle' : 'exclamation-circle'; ?> fa-lg"></i>
              <span><?php echo safe($msg); ?></span>
            </div>
          <?php endif; ?>

          <form id="contactForm" action="contact.php" method="POST" onsubmit="return validateContactForm()" style="background: #0d0d0d; border: 1px solid rgba(255,255,255,0.08); padding: 2.5rem; border-radius: 4px;">
            <div class="form-row">
              <label for="name" style="color: #fff; font-weight: 600; margin-bottom: 0.5rem; display: block; font-size: 0.85rem; letter-spacing: 1px;">
                <i class="fas fa-user" style="color: var(--primary-red); margin-right: 0.5rem;"></i>FULL NAME
              </label>
              <input type="text" id="name" name="name" required pattern="[A-Za-z ]+" placeholder="Enter your full name" value="<?php echo safe($userName); ?>" style="width: 100%; background: #111; border: 1px solid #222; color: #fff; padding: 0.9rem; outline: none; border-radius: 4px; transition: border-color 0.3s;">
              <small style="color: #666; font-size: 0.75rem; display: block; margin-top: 0.3rem;">Only letters and spaces allowed</small>
            </div>

            <div class="form-row">
              <label for="email" style="color: #fff; font-weight: 600; margin-bottom: 0.5rem; display: block; font-size: 0.85rem; letter-spacing: 1px;">
                <i class="fas fa-envelope" style="color: var(--primary-red); margin-right: 0.5rem;"></i>EMAIL ADDRESS
              </label>
              <input type="email" id="email" name="email" required placeholder="your@email.com" value="<?php echo safe($userEmail); ?>" style="width: 100%; background: #111; border: 1px solid #222; color: #fff; padding: 0.9rem; outline: none; border-radius: 4px; transition: border-color 0.3s;">
            </div>

            <div class="form-row">
              <label for="message" style="color: #fff; font-weight: 600; margin-bottom: 0.5rem; display: block; font-size: 0.85rem; letter-spacing: 1px;">
                <i class="fas fa-comment-dots" style="color: var(--primary-red); margin-right: 0.5rem;"></i>YOUR MESSAGE
              </label>
              <textarea id="message" name="message" required placeholder="Write your message here..." rows="6" style="width: 100%; background: #111; border: 1px solid #222; color: #fff; padding: 0.9rem; outline: none; border-radius: 4px; resize: vertical; font-family: inherit; transition: border-color 0.3s;"></textarea>
              <small style="color: #666; font-size: 0.75rem; display: block; margin-top: 0.3rem;">Minimum 10 characters required</small>
            </div>

            <button type="submit" class="btn btn-primary btn-glow" style="width: 100%; padding: 1rem; margin-top: 1rem; font-size: 0.9rem; letter-spacing: 2px;">
              <i class="fas fa-paper-plane"></i> SEND MESSAGE
            </button>
          </form>
        </div>

        <!-- Contact Info -->
        <div>
          <div style="background: linear-gradient(135deg, rgba(230, 28, 36, 0.1) 0%, rgba(230, 28, 36, 0.05) 100%); border: 1px solid var(--primary-red); padding: 2.5rem; border-radius: 4px; margin-bottom: 2rem;">
            <h3 style="font-size: 1.5rem; margin-bottom: 2rem; color: #fff;">
              <i class="fas fa-info-circle" style="color: var(--primary-red);"></i> Contact Information
            </h3>
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
              <div style="display: flex; align-items: start; gap: 1rem;">
                <div style="width: 40px; height: 40px; background: rgba(230, 28, 36, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                  <i class="fas fa-map-marker-alt" style="color: var(--primary-red);"></i>
                </div>
                <div>
                  <h4 style="font-size: 0.9rem; margin-bottom: 0.3rem; color: #fff;">Address</h4>
                  <p style="font-size: 0.85rem; color: #888; line-height: 1.6;">Sialkot, Punjab, Pakistan<br>Sports Manufacturing Hub</p>
                </div>
              </div>
              <div style="display: flex; align-items: start; gap: 1rem;">
                <div style="width: 40px; height: 40px; background: rgba(230, 28, 36, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                  <i class="fas fa-phone" style="color: var(--primary-red);"></i>
                </div>
                <div>
                  <h4 style="font-size: 0.9rem; margin-bottom: 0.3rem; color: #fff;">Phone</h4>
                  <p style="font-size: 0.85rem; color: #888;">+92 300 1234567</p>
                </div>
              </div>
              <div style="display: flex; align-items: start; gap: 1rem;">
                <div style="width: 40px; height: 40px; background: rgba(230, 28, 36, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                  <i class="fas fa-envelope" style="color: var(--primary-red);"></i>
                </div>
                <div>
                  <h4 style="font-size: 0.9rem; margin-bottom: 0.3rem; color: #fff;">Email</h4>
                  <p style="font-size: 0.85rem; color: #888;">info@gravitonsports.com</p>
                </div>
              </div>
              <div style="display: flex; align-items: start; gap: 1rem;">
                <div style="width: 40px; height: 40px; background: rgba(230, 28, 36, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                  <i class="fas fa-clock" style="color: var(--primary-red);"></i>
                </div>
                <div>
                  <h4 style="font-size: 0.9rem; margin-bottom: 0.3rem; color: #fff;">Business Hours</h4>
                  <p style="font-size: 0.85rem; color: #888;">Mon - Sat: 9:00 AM - 6:00 PM<br>Sunday: Closed</p>
                </div>
              </div>
            </div>
          </div>

          <div style="background: #0d0d0d; border: 1px solid rgba(255,255,255,0.08); padding: 2rem; border-radius: 4px;">
            <h4 style="font-size: 1.1rem; margin-bottom: 1rem; color: #fff;">
              <i class="fas fa-share-alt" style="color: var(--primary-red);"></i> Follow Us
            </h4>
            <div style="display: flex; gap: 1rem;">
              <a href="#" style="width: 45px; height: 45px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; transition: all 0.3s;">
                <i class="fab fa-facebook-f"></i>
              </a>
              <a href="#" style="width: 45px; height: 45px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; transition: all 0.3s;">
                <i class="fab fa-twitter"></i>
              </a>
              <a href="#" style="width: 45px; height: 45px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; transition: all 0.3s;">
                <i class="fab fa-instagram"></i>
              </a>
              <a href="#" style="width: 45px; height: 45px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; transition: all 0.3s;">
                <i class="fab fa-linkedin-in"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script src="script.js"></script>
  <style>
    input:focus, textarea:focus {
      border-color: var(--primary-red) !important;
      box-shadow: 0 0 0 2px rgba(230, 28, 36, 0.1);
    }
    @media (max-width: 768px) {
      main > div > div {
        grid-template-columns: 1fr !important;
        gap: 2rem !important;
      }
    }
  </style>
</body>
</html>
