<?php
define('LAB_PAGE', true);
require_once __DIR__ . '/../functions.php';
$languages = ['en'=>'English', 'ps'=>'Pashto', 'fa'=>'Dari'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = field($_POST, 'action');
    $language = field($_POST, 'language');
    if ($action !== 'delete' && ($action !== 'save' || !isset($languages[$language]))) failPage(422, 'Select a valid language.');
    setcookie('lecture10_language', $action === 'delete' ? '' : $language, [
        'expires' => $action === 'delete' ? time() - 3600 : time() + 86400,
        'path' => projectPath(), 'secure' => isHttps(), 'httponly' => true, 'samesite' => 'Lax',
    ]);
    header('Location: cookies.php', true, 303); exit;
}
$current = field($_COOKIE, 'lecture10_language');
startPage('Lab 02 - Cookies', 'Create, read, change and delete a language preference.');
?>
<section class="card"><p class="result">Current language: <?= e($languages[$current] ?? 'Not set') ?></p>
<form method="post"><?php csrfField(csrfToken()); ?><label for="language">Language</label><select name="language" id="language"><?php foreach ($languages as $key=>$label): ?><option value="<?= e($key) ?>" <?= $current === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select><button name="action" value="save">Save language</button><button name="action" value="delete">Delete cookie</button></form>
<p>Expiry: 24 hours. HttpOnly prevents JavaScript access; SameSite=Lax restricts cross-site sending. Secure is enabled for HTTPS (not ordinary HTTP localhost).</p></section><?php endPage(); ?>
