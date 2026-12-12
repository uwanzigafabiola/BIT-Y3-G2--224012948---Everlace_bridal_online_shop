<?php
declare(strict_types=1);

class Fitting
{
    private const SELECT = 'SELECT f.*, r.customer_id, d.name AS dress_name, u.username AS customer_name
                            FROM fittings f
                            JOIN rentals r ON r.rental_id = f.rental_id
                            JOIN dresses d ON d.dress_id  = r.dress_id
                            JOIN users u   ON u.user_id   = r.customer_id';

    public static function all(): array
    {
        return Database::all(self::SELECT . ' ORDER BY f.fitting_date DESC');
    }

    public static function forCustomer(int $customerId): array
    {
        return Database::all(self::SELECT . ' WHERE r.customer_id = ? ORDER BY f.fitting_date DESC', [$customerId]);
    }

    public static function find(int $id): ?array
    {
        return Database::one(self::SELECT . ' WHERE f.fitting_id = ?', [$id]);
    }

    public static function create(array $d): int
    {
        Database::query(
            'INSERT INTO fittings (rental_id, fitting_date, notes, completed) VALUES (?, ?, ?, ?)',
            [$d['rental_id'], $d['fitting_date'], $d['notes'], $d['completed']]
        );
        return Database::lastId();
    }

    public static function update(int $id, array $d): void
    {
        Database::query(
            'UPDATE fittings SET rental_id = ?, fitting_date = ?, notes = ?, completed = ? WHERE fitting_id = ?',
            [$d['rental_id'], $d['fitting_date'], $d['notes'], $d['completed'], $id]
        );
    }

    public static function delete(int $id): void
    {
        Database::query('DELETE FROM fittings WHERE fitting_id = ?', [$id]);
    }

    /** Convert <input type="datetime-local"> value to MySQL DATETIME. */
    public static function toSql(string $value): string
    {
        $value = str_replace('T', ' ', $value);
        $d = DateTime::createFromFormat('Y-m-d H:i', $value) ?: DateTime::createFromFormat('Y-m-d H:i:s', $value);
        return $d->format('Y-m-d H:i:s');
    }
}
