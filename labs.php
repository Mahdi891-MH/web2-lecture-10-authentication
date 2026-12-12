<?php
require_once __DIR__ . '/functions.php';
startPage('Lecture 10 - Practical Labs', 'Sessions, cookies, login and logout in PHP.');
?>
<section class="card"><ol class="lab-list">
<?php foreach (['labs/session-set.php'=>'Basic Session', 'labs/cookies.php'=>'Cookies', 'setup.php'=>'Users Table', 'register.php'=>'Registration', 'login.php'=>'Login', 'dashboard.php'=>'Protected Dashboard', 'dashboard.php#timeout'=>'Logout & Timeout', 'admin.php'=>'Authorization & CSRF'] as $url => $title): static $i = 0; $i++; ?>
<li><a href="<?= e($url) ?>"><span class="number"><?= str_pad((string) $i, 2, '0', STR_PAD_LEFT) ?></span><?= e($title) ?></a></li><?php endforeach; ?>
</ol><p class="note">Labs 1–2 run without MySQL. Import the database for registration and login. Lab 7 uses the dashboard logout form and the two-minute inactivity limit.</p><p><a href="index.php">Student Management System</a></p></section><?php endPage(); ?>
