<?php
declare(strict_types=1);

class User {

    public function __construct(private PDO $db) {}

    // Find user by email
    public function findByEmail(string $email): ?array {
        $s = $this->db->prepare(
            'SELECT * FROM users WHERE email = ? LIMIT 1'
        );
        $s->execute([$email]);

        return $s->fetch() ?: null;
    }

    // Create first Main Administrator
    public function createFirstAdmin(
        string $username,
        string $email,
        string $password
    ): int {
        $s = $this->db->prepare(
            "INSERT INTO users
             (username, email, password_hash, role, is_active)
             VALUES (?, ?, ?, 'main_admin', 1)"
        );

        $s->execute([
            $username,
            $email,
            password_hash($password, PASSWORD_DEFAULT)
        ]);

        return (int)$this->db->lastInsertId();
    }

    // Create Staff account
    public function createStaff(
        string $username,
        string $email,
        string $password
    ): int {
        return $this->createAccount(
            $username,
            $email,
            $password,
            'staff'
        );
    }

    // Create Admin or Staff account
    public function createAccount(
        string $username,
        string $email,
        string $password,
        string $role
    ): int {
        if (!in_array($role, ['admin', 'staff'], true)) {
            throw new InvalidArgumentException('Invalid account role.');
        }

        $s = $this->db->prepare(
            'INSERT INTO users
             (username, email, password_hash, role, is_active)
             VALUES (?, ?, ?, ?, 1)'
        );

        $s->execute([
            $username,
            $email,
            password_hash($password, PASSWORD_DEFAULT),
            $role
        ]);

        return (int)$this->db->lastInsertId();
    }

    // Get all users
    public function all(): array {
        return $this->db->query(
            'SELECT user_id, username, email, role, is_active, created_at
             FROM users
             ORDER BY created_at DESC, user_id DESC'
        )->fetchAll();
    }

    // Find user by ID
    public function findById(int $id): ?array {
        $s = $this->db->prepare(
            'SELECT * FROM users WHERE user_id = ? LIMIT 1'
        );

        $s->execute([$id]);

        return $s->fetch() ?: null;
    }

    // Activate or deactivate Admin and Staff
    // Main Admin accounts cannot be deactivated
    public function setActive(int $id, bool $active): bool {
        $newStatus = $active ? 1 : 0;

        $s = $this->db->prepare(
            "UPDATE users
             SET is_active = ?
             WHERE user_id = ?
             AND role IN ('admin', 'staff')
             AND is_active <> ?"
        );

        $s->execute([$newStatus, $id, $newStatus]);

        return $s->rowCount() > 0;
    }

    // Update an existing staff/admin account. Password is optional.
    public function updateUser(
        int $id,
        string $username,
        string $email,
        ?string $password = null
    ): bool {
        if ($password !== null && $password !== '') {
            $s = $this->db->prepare(
                "UPDATE users SET username = ?, email = ?, password_hash = ?
                 WHERE user_id = ? AND role IN ('admin', 'staff')"
            );
            $s->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $id]);
        } else {
            $s = $this->db->prepare(
                "UPDATE users SET username = ?, email = ?
                 WHERE user_id = ? AND role IN ('admin', 'staff')"
            );
            $s->execute([$username, $email, $id]);
        }
        return $s->rowCount() > 0;
    }

    // Update Main Admin's own username and email
    public function updateOwnProfile(
        int $id,
        string $username,
        string $email
    ): bool {
        $s = $this->db->prepare(
            "UPDATE users
             SET username = ?, email = ?
             WHERE user_id = ?
             AND role = 'main_admin'"
        );

        $s->execute([$username, $email, $id]);

        return $s->rowCount() > 0;
    }

    // Change Main Admin's own password
    public function updateOwnPassword(
        int $id,
        string $password
    ): bool {
        $s = $this->db->prepare(
            "UPDATE users
             SET password_hash = ?
             WHERE user_id = ?
             AND role = 'main_admin'"
        );

        $s->execute([
            password_hash($password, PASSWORD_DEFAULT),
            $id
        ]);

        return $s->rowCount() > 0;
    }

    // Count users
    public function count(): int {
        return (int)$this->db
            ->query('SELECT COUNT(*) FROM users')
            ->fetchColumn();
    }
}
