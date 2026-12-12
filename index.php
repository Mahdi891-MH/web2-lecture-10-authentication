<?php
require_once __DIR__ . '/functions.php';
requireLogin();
$token = csrfToken();
$query = field($_GET, 'q');
if (strlen($query) > 100) failPage(400, 'Search must not exceed 100 bytes.');
$students = []; $error = '';
try { $students = repository()->all($query); }
catch (PDOException $exception) {
    logException($exception);
    http_response_code(500);
    $error = 'Cannot load students. Start MySQL and import the database backup.';
}
startPage('Student Management System', 'Create, read, update, delete and search student records.');
?>
<section class="card">
    <?php if ($error !== ''): showErrors([$error]); else: ?>
    <?php foreach (['created'=>'Student created successfully.', 'updated'=>'Student updated successfully.', 'deleted'=>'Student deleted successfully.'] as $key => $message): ?>
        <?php if (($_GET[$key] ?? '') === '1'): ?><p class="result"><?= e($message) ?></p><?php endif; ?>
    <?php endforeach; ?>
    <?php endif; ?>
    <form method="get" action="index.php" class="search-form">
        <div><label for="q">Search by name or email</label><input id="q" type="search" name="q" value="<?= e($query) ?>" maxlength="100" placeholder="Search students"></div>
        <button type="submit">Search</button><a href="index.php">Clear</a>
    </form>
    <p><a class="button" href="create.php">+ Add student</a></p>
    <?php if ($error === ''): ?>
    <p class="note"><?= count($students) ?> record(s) found.</p>
    <?php if (!$students): ?><p>No matching students found.</p><?php else: ?>
    <div class="table-wrap"><table><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Department</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($students as $student): ?>
        <tr><td><?= e($student['id']) ?></td><td><?= e($student['name']) ?></td><td><?= e($student['email']) ?></td><td><?= e($student['department']) ?></td>
        <td><div class="actions"><a href="show.php?id=<?= e($student['id']) ?>">View</a><a href="edit.php?id=<?= e($student['id']) ?>">Edit</a>
        <form method="post" action="delete.php" onsubmit="return confirm('Delete this student?');">
            <?php csrfField($token); ?><input type="hidden" name="id" value="<?= e($student['id']) ?>"><button class="danger" type="submit">Delete</button>
        </form></div></td></tr>
    <?php endforeach; ?></tbody></table></div>
    <?php endif; endif; ?>
</section>
<?php endPage(); ?>
