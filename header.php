<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav>
  <?php if (!isset($_SESSION['user'])): ?>
    <a href="register.php">Register</a>
    <a href="login.php">Login</a>
  <?php else: ?>
    <span>Welcome <?= htmlspecialchars($_SESSION['user']) ?></span>
    <a href="logout.php">Logout</a>
  <?php endif; ?>
</nav>
<hr>