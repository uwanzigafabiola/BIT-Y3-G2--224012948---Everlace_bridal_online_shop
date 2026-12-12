<?php
declare(strict_types=1);

class Rental
{
    public const STATUSES = ['pending', 'confirmed', 'active', 'returned', 'cancelled'];
    private const SELECT = 'SELECT r.*, d.name AS dress_name, u.username AS customer_name
                            FROM rentals r
                            JOIN dresses d ON d.dress_id = r.dress_id
                            JOIN users u   ON u.user_id  = r.customer_id';

    public static function all(): array
    {
        return Database::all(self::SELECT . ' ORDER BY r.rental_id DESC');
    }

    public static function forCustomer(int $customerId): array
    {
        return Database::all(self::SELECT . ' WHERE r.customer_id = ? ORDER BY r.rental_id DESC', [$customerId]);
    }

    public static function find(int $id): ?array
    {
        return Database::one(self::SELECT . ' WHERE r.rental_id = ?', [$id]);
    }

    public static function days(string $start, string $end): int
    {
        return (int) (new DateTime($start))->diff(new DateTime($end))->days + 1;
    }

    public static function total(float $pricePerDay, string $start, string $end): float
    {
        return round($pricePerDay * self::days($start, $end), 2);
    }

    /** Is the dress already booked (pending/confirmed/active) in that period? */
    public static function overlaps(int $dressId, string $start, string $end, int $exceptId = 0): bool
    {
        $row = Database::one(
            "SELECT rental_id FROM rentals
             WHERE dress_id = ? AND rental_id <> ?
               AND status IN ('pending','confirmed','active')
               AND start_date <= ? AND end_date >= ? LIMIT 1",
            [$dressId, $exceptId, $end, $start]
        );
        return $row !== null;
    }

    public static function create(array $d): int
    {
        Database::query(
            'INSERT INTO rentals (dress_id, customer_id, start_date, end_date, total, status) VALUES (?, ?, ?, ?, ?, ?)',
            [$d['dress_id'], $d['customer_id'], $d['start_date'], $d['end_date'], $d['total'], $d['status']]
        );
        return Database::lastId();
    }

    public static function update(int $id, array $d): void
    {
        Database::query(
            'UPDATE rentals SET dress_id = ?, customer_id = ?, start_date = ?, end_date = ?, total = ?, status = ? WHERE rental_id = ?',
            [$d['dress_id'], $d['customer_id'], $d['start_date'], $d['end_date'], $d['total'], $d['status'], $id]
        );
    }

    public static function setStatus(int $id, string $status): void
    {
        Database::query('UPDATE rentals SET status = ? WHERE rental_id = ?', [$status, $id]);
    }

    public static function delete(int $id): void
    {
        Database::query('DELETE FROM rentals WHERE rental_id = ?', [$id]);
    }

    /** Rentals that can still receive a fitting (for dropdowns). */
    public static function options(?int $customerId = null): array
    {
        $sql = "SELECT r.rental_id, d.name AS dress_name, u.username AS customer_name
                FROM rentals r JOIN dresses d ON d.dress_id = r.dress_id JOIN users u ON u.user_id = r.customer_id
                WHERE r.status <> 'cancelled'";
        $p = [];
        if ($customerId !== null) {
            $sql .= ' AND r.customer_id = ?';
            $p[] = $customerId;
        }
        return Database::all($sql . ' ORDER BY r.rental_id DESC', $p);
    }
}
