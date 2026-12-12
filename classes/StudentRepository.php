<?php
class StudentRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function all(string $query = ''): array
    {
        if ($query === '') {
            return $this->pdo->query('SELECT * FROM students ORDER BY id DESC')->fetchAll();
        }
        $stmt = $this->pdo->prepare('SELECT * FROM students WHERE name LIKE :name OR email LIKE :email ORDER BY id DESC');
        $term = '%' . $query . '%';
        $stmt->execute(['name' => $term, 'email' => $term]);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM students WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $student = $stmt->fetch();
        return $student === false ? null : $student;
    }

    public function create(array $student): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO students (name, email, phone, department) VALUES (:name, :email, :phone, :department)');
        $stmt->execute($this->values($student));
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $student): void
    {
        $stmt = $this->pdo->prepare('UPDATE students SET name = :name, email = :email, phone = :phone, department = :department WHERE id = :id');
        $stmt->execute($this->values($student) + ['id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM students WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    private function values(array $student): array
    {
        return [
            'name' => $student['name'], 'email' => $student['email'],
            'phone' => $student['phone'] === '' ? null : $student['phone'],
            'department' => $student['department'],
        ];
    }
}
