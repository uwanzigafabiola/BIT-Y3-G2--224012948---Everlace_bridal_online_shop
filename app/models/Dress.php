<?php
declare(strict_types=1);

class Dress
{
    /** Search/filter used by both the pages and the JSON API. */
    public static function search(string $q = '', string $size = '', string $color = '', bool $onlyAvailable = false): array
    {
        $sql = 'SELECT * FROM dresses WHERE 1=1';
        $p = [];
        if ($q !== '') {
            $sql .= ' AND name LIKE ?';
            $p[] = '%' . addcslashes($q, '%_\\') . '%';
        }
        if ($size !== '') {
            $sql .= ' AND size = ?';
            $p[] = $size;
        }
        if ($color !== '') {
            $sql .= ' AND color = ?';
            $p[] = $color;
        }
        if ($onlyAvailable) {
            $sql .= ' AND available = 1';
        }
        return Database::all($sql . ' ORDER BY name', $p);
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT * FROM dresses WHERE dress_id = ?', [$id]);
    }

    public static function create(array $d): int
    {
        Database::query(
            'INSERT INTO dresses (name, size, color, rental_price, available, description, image) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$d['name'], $d['size'], $d['color'], $d['rental_price'], $d['available'], $d['description'], $d['image']]
        );
        return Database::lastId();
    }

    public static function update(int $id, array $d): void
    {
        Database::query(
            'UPDATE dresses SET name = ?, size = ?, color = ?, rental_price = ?, available = ?, description = ?, image = ? WHERE dress_id = ?',
            [$d['name'], $d['size'], $d['color'], $d['rental_price'], $d['available'], $d['description'], $d['image'], $id]
        );
    }

    public static function delete(int $id): void
    {
        Database::query('DELETE FROM dresses WHERE dress_id = ?', [$id]);
    }

    public static function setAvailable(int $id, int $flag): void
    {
        Database::query('UPDATE dresses SET available = ? WHERE dress_id = ?', [$flag, $id]);
    }

    public static function distinct(string $column): array
    {
        $col = $column === 'color' ? 'color' : 'size';
        return array_column(Database::all("SELECT DISTINCT $col FROM dresses ORDER BY $col"), $col);
    }

    public static function rentable(): array
    {
        return Database::all('SELECT dress_id, name, size, rental_price FROM dresses WHERE available = 1 ORDER BY name');
    }

    /** Public URL of an uploaded photo, or null. */
    public static function imageUrl(?string $file): ?string
    {
        return $file ? 'uploads/dresses/' . rawurlencode($file) : null;
    }

    public static function deleteImageFile(?string $file): void
    {
        if ($file && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $file)) {
            $path = BASE_PATH . '/public/uploads/dresses/' . $file;
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}
