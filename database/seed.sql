USE webdev2_lecture10;
INSERT INTO students (name, email, phone, department) VALUES
('Ahmad', 'ahmad@example.com', '0700000001', 'Software Engineering'),
('Sara', 'sara@example.com', NULL, 'Computer Science'),
('Ali', 'ali@example.com', '0700000003', 'Information Technology');

-- Fictional local test accounts. Never use these passwords in production.
INSERT INTO users (name, email, password, role) VALUES
('Demo Admin', 'admin@example.com', '$2y$12$Pcjx.s2IKLEu61uBK/zgRu4sjDnQUFHCt.tZXzmF37etd39F6Cdqq', 'admin'),
('Demo User', 'user@example.com', '$2y$12$3IvV49TgClaZaN20h8Bl6.ej6FC9lumUG1MmXuzeHN4DNtBThd/oK', 'user');
