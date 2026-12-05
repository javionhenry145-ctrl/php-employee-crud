<?php

declare(strict_types=1);

/**
 * Data-access layer for the employees table.
 */
final class EmployeeRepository
{
    public function __construct(private readonly PDO $database)
    {
    }

    /**
     * @return array<int, array{id: int, name: string, address: string, salary: int}>
     */
    public function all(string $search = ''): array
    {
        $sql = 'SELECT id, name, address, salary FROM employees';
        $parameters = [];

        if ($search !== '') {
            $sql .= ' WHERE name LIKE :search OR address LIKE :search';
            $parameters['search'] = '%' . $search . '%';
        }

        $sql .= ' ORDER BY id DESC';

        $statement = $this->database->prepare($sql);
        $statement->execute($parameters);

        return $statement->fetchAll();
    }

    /**
     * @return array{id: int, name: string, address: string, salary: int}|null
     */
    public function find(int $id): ?array
    {
        $statement = $this->database->prepare(
            'SELECT id, name, address, salary FROM employees WHERE id = :id LIMIT 1'
        );
        $statement->execute(['id' => $id]);

        $employee = $statement->fetch();

        return $employee === false ? null : $employee;
    }

    /**
     * @param array{name: string, address: string, salary: int} $data
     */
    public function create(array $data): int
    {
        $statement = $this->database->prepare(
            'INSERT INTO employees (name, address, salary) VALUES (:name, :address, :salary)'
        );
        $statement->execute([
            'name' => $data['name'],
            'address' => $data['address'],
            'salary' => $data['salary'],
        ]);

        return (int) $this->database->lastInsertId();
    }

    /**
     * @param array{name: string, address: string, salary: int} $data
     */
    public function update(int $id, array $data): bool
    {
        $statement = $this->database->prepare(
            'UPDATE employees SET name = :name, address = :address, salary = :salary WHERE id = :id'
        );
        $statement->execute([
            'name' => $data['name'],
            'address' => $data['address'],
            'salary' => $data['salary'],
            'id' => $id,
        ]);

        return $statement->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $statement = $this->database->prepare('DELETE FROM employees WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    public function count(): int
    {
        return (int) $this->database->query('SELECT COUNT(*) FROM employees')->fetchColumn();
    }

    /**
     * @return array{total: int, average: float, payroll: int}
     */
    public function statistics(): array
    {
        $row = $this->database
            ->query('SELECT COUNT(*) AS total, COALESCE(AVG(salary), 0) AS average, COALESCE(SUM(salary), 0) AS payroll FROM employees')
            ->fetch();

        return [
            'total' => (int) ($row['total'] ?? 0),
            'average' => (float) ($row['average'] ?? 0),
            'payroll' => (int) ($row['payroll'] ?? 0),
        ];
    }
}
