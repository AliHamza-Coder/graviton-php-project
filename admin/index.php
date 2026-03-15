<?php
session_start();
require_once __DIR__ . '/../db.php';
function safe($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
if (!isset($_SESSION['admin'])) {
  header('Location: login.php');
  exit;
}
$result = mysqli_query($conn, "SELECT id, name, email, message, created_at FROM contacts ORDER BY created_at DESC");
$totalMessages = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | Graviton Sports</title>
  <link rel="stylesheet" href="../style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .admin-table { width: 100%; border-collapse: collapse; margin-top: 2rem; background: var(--card-bg); border: 1px solid rgba(255,255,255,0.05); }
    .admin-table th { background: #1a1a1a; color: var(--primary-red); text-align: left; padding: 1.2rem; font-family: var(--font-heading); text-transform: uppercase; letter-spacing: 1px; font-size: 0.8rem; border-bottom: 2px solid var(--primary-red); }
    .admin-table td { padding: 1.2rem; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 0.9rem; color: #ccc; }
    .admin-table tr:hover { background: rgba(255,255,255,0.02); }
    .status-pill { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; background: rgba(230, 28, 36, 0.1); color: var(--primary-red); border: 1px solid var(--primary-red); }
    .stat-card { background: linear-gradient(135deg, rgba(230, 28, 36, 0.1) 0%, rgba(230, 28, 36, 0.05) 100%); border: 1px solid var(--primary-red); padding: 2rem; border-radius: 4px; text-align: center; }
    .stat-number { font-size: 3rem; font-weight: 800; color: var(--primary-red); font-family: var(--font-heading); line-height: 1; margin-bottom: 0.5rem; }
    .stat-label { font-size: 0.8rem; color: #888; letter-spacing: 2px; text-transform: uppercase; }
  </style>
</head>
<body>
  <header class="simple-header">
    <div class="container">
      <div class="logo">
        <a href="index.php">
          <img src="../images/GRAVITON SPORTS for website.png" alt="Graviton Sports Logo" style="height: 50px;">
        </a>
      </div>
      <nav class="simple-nav">
        <a href="logout.php" style="color: var(--primary-red);"><i class="fas fa-sign-out-alt"></i> LOGOUT</a>
      </nav>
    </div>
  </header>
  <main class="container" style="padding: 8rem 0 4rem;">
    <section>
      <div class="centered-section-header">
        <span class="section-label">ADMIN PANEL</span>
        <h2>CONTACT <span class="text-red">MESSAGES</span></h2>
        <p style="color: #888; font-size: 0.9rem;">Manage and review inquiries from potential clients</p>
      </div>

      <!-- Stats Card -->
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
        <div class="stat-card">
          <div class="stat-number"><?php echo $totalMessages; ?></div>
          <div class="stat-label"><i class="fas fa-envelope"></i> Total Messages</div>
        </div>
        <div class="stat-card">
          <div class="stat-number"><?php echo isset($_SESSION['admin_login_time']) ? date('H:i', strtotime($_SESSION['admin_login_time'])) : 'N/A'; ?></div>
          <div class="stat-label"><i class="fas fa-clock"></i> Login Time</div>
        </div>
        <div class="stat-card">
          <div class="stat-number"><i class="fas fa-user-shield"></i></div>
          <div class="stat-label">Admin Access</div>
        </div>
      </div>

      <div class="admin-table-wrapper" style="overflow-x: auto; background: #0d0d0d; border: 1px solid rgba(255,255,255,0.08); border-radius: 4px; padding: 1rem;">
        <table class="admin-table">
          <thead>
            <tr>
              <th><i class="fas fa-hashtag"></i> ID</th>
              <th><i class="fas fa-user"></i> NAME</th>
              <th><i class="fas fa-envelope"></i> EMAIL</th>
              <th><i class="fas fa-comment"></i> MESSAGE</th>
              <th><i class="fas fa-calendar"></i> DATE</th>
              <th><i class="fas fa-flag"></i> STATUS</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($totalMessages > 0): ?>
              <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                  <td style="font-weight: 700; color: var(--primary-red);">#<?php echo safe($row['id']); ?></td>
                  <td style="font-weight: 700; color: #fff;"><?php echo safe($row['name']); ?></td>
                  <td><?php echo safe($row['email']); ?></td>
                  <td style="max-width: 400px; line-height: 1.4;"><?php echo safe($row['message']); ?></td>
                  <td style="white-space: nowrap;"><?php echo date('M d, Y H:i', strtotime($row['created_at'])); ?></td>
                  <td><span class="status-pill"><i class="fas fa-circle" style="font-size: 0.5rem;"></i> New</span></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" style="padding: 4rem; text-align: center; opacity: 0.5;">
                  <i class="fas fa-folder-open fa-3x" style="display: block; margin-bottom: 1rem; color: var(--primary-red);"></i>
                  <p style="font-size: 1.1rem; margin: 0;">No messages found in database</p>
                  <p style="font-size: 0.85rem; margin-top: 0.5rem; color: #666;">Messages will appear here when users submit the contact form</p>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</body>
</html>
