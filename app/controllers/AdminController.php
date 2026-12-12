<?php
declare(strict_types=1);

/** Owner / admin dashboard. */
class AdminController extends Controller
{
    public function dashboard(): void
    {
        $count = fn(string $sql): int => (int) Database::one($sql)['c'];

        $stats = [
            'dresses'    => $count('SELECT COUNT(*) c FROM dresses'),
            'available'  => $count('SELECT COUNT(*) c FROM dresses WHERE available = 1'),
            'customers'  => $count("SELECT COUNT(*) c FROM users WHERE role = 'customer'"),
            'pending'    => $count("SELECT COUNT(*) c FROM rentals WHERE status = 'pending'"),
            'active'     => $count("SELECT COUNT(*) c FROM rentals WHERE status IN ('confirmed','active')"),
            'fittings'   => $count('SELECT COUNT(*) c FROM fittings WHERE completed = 0 AND fitting_date >= NOW()'),
            'revenue'    => (float) Database::one("SELECT COALESCE(SUM(total),0) c FROM rentals WHERE status IN ('confirmed','active','returned')")['c'],
        ];

        $pending = Database::all(
            "SELECT r.*, d.name AS dress_name, u.username AS customer_name
             FROM rentals r JOIN dresses d ON d.dress_id = r.dress_id JOIN users u ON u.user_id = r.customer_id
             WHERE r.status = 'pending' ORDER BY r.rental_id DESC LIMIT 6"
        );
        $fittings = Database::all(
            'SELECT f.*, d.name AS dress_name, u.username AS customer_name
             FROM fittings f JOIN rentals r ON r.rental_id = f.rental_id
             JOIN dresses d ON d.dress_id = r.dress_id JOIN users u ON u.user_id = r.customer_id
             WHERE f.completed = 0 AND f.fitting_date >= NOW() ORDER BY f.fitting_date LIMIT 6'
        );

        $this->view('admin/dashboard', ['title' => 'Admin dashboard', 'stats' => $stats,
            'pending' => $pending, 'fittings' => $fittings]);
    }
}
