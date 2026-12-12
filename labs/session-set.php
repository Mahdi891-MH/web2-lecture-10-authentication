<?php
 define('LAB_PAGE', true);
require_once __DIR__ . '/../functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $name = field($_POST, 'name'); $department = field($_POST, 'department');
    if ($name === '' || $department === '' || strlen($name) > 100 || strlen($department) > 100) failPage(422, 'Enter a name and department of at most 100 bytes.');
    $_SESSION['lab_name'] = $name; $_SESSION['lab_department'] = $department;
    header('Location: session-read.php', true, 303); exit;
}
startPage('Lab 01 - Basic Session', 'Store values in a session and read them on another page.');
?>
<section class="card"><form method="post"><?php csrfField(csrfToken()); ?>
<label for="name">Name</label><input id="name" name="name" maxlength="100" value="Ahmad" required>
<label for="department">Department</label><input id="department" name="department" maxlength="100" value="Software Engineering" required>
<button>Store session values</button></form><p><a href="session-read.php">Read existing session values</a></p></section><?php endPage(); ?>
