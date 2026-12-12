USE webdev2_lecture10;
DESCRIBE students;
SHOW INDEX FROM students;
SELECT * FROM students ORDER BY id;

DESCRIBE users;
SHOW INDEX FROM users;
SELECT id, name, email, role, created_at FROM users ORDER BY id;
