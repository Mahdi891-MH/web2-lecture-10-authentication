<?php
define('LAB_PAGE', true);
require_once __DIR__ . '/../functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = field($_POST, 'action');
    if ($action === 'update') {
        $department = field($_POST, 'department');
        if ($department === '' || strlen($department) > 100) failPage(422, 'Enter a valid department.');
        $_SESSION['lab_department'] = $department;
    } elseif ($action === 'remove') unset($_SESSION['lab_department']);
    else failPage(400, 'Unknown action.');
    header('Location: session-read.php', true, 303); exit;
}
startPage('Lab 01 - Read Session', 'Read, update or remove values stored by the previous page.');
?>
<section class="card"><p>Name: <?= e($_SESSION['lab_name'] ?? 'Not set') ?></p><p>Department: <?= e($_SESSION['lab_department'] ?? 'Not set') ?></p>
<form method="post"><?php csrfField(csrfToken()); ?><label for="department">New department</label><input id="department" name="department" maxlength="100" required><button name="action" value="update">Update department</button></form>
<form method="post"><?php csrfField(csrfToken()); ?><button name="action" value="remove">Remove department</button></form><p><a href="session-set.php">Set session values</a></p></section><?php endPage(); ?>
