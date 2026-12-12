<?php
declare(strict_types=1);

class User
{
    public static function all(): array
    {
        return Database::all('SELECT user_id, username, email, role, created_at FROM users ORDER BY user_id');
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT user_id, username, email, role, created_at FROM users WHERE user_id = ?', [$id]);
    }

    public static function findByLogin(string $login): ?array
    {
        return Database::one('SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1', [$login, $login]);
    }

    /** True when username/email is already used by another user. */
    public static function taken(string $field, string $value, int $exceptId = 0): bool
    {
        $col = $field === 'email' ? 'email' : 'username';
        return Database::one("SELECT user_id FROM users WHERE $col = ? AND user_id <> ?", [$value, $exceptId]) !== null;
    }

    public static function create(string $username, string $email, string $password, string $role = 'customer'): int
    {
        Database::query(
            'INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)',
            [$username, $email, password_hash($password, PASSWORD_DEFAULT), $role]
        );
        return Database::lastId();
    }

    public static function update(int $id, string $username, string $email, string $role, string $password = ''): void
    {
        if ($password !== '') {
            Database::query(
                'UPDATE users SET username = ?, email = ?, role = ?, password_hash = ? WHERE user_id = ?',
                [$username, $email, $role, password_hash($password, PASSWORD_DEFAULT), $id]
            );
        } else {
            Database::query(
                'UPDATE users SET username = ?, email = ?, role = ? WHERE user_id = ?',
                [$username, $email, $role, $id]
            );
        }
    }

    public static function delete(int $id): void
    {
        Database::query('DELETE FROM users WHERE user_id = ?', [$id]);
    }

    public static function customers(): array
    {
        return Database::all("SELECT user_id, username FROM users WHERE role = 'customer' ORDER BY username");
    }

    public static function adminCount(): int
    {
        return (int) Database::one("SELECT COUNT(*) AS c FROM users WHERE role = 'admin'")['c'];
    }
}
