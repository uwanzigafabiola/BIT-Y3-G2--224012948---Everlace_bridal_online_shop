<?php
declare(strict_types=1);

/**
 * Route table: 'METHOD route' => [Controller, action, access]
 * access: public | guest | auth | admin
 */
class Router
{
    private const ROUTES = [
        'GET home'            => ['HomeController',   'index',      'public'],

        'GET admin'           => ['AdminController',  'dashboard',  'admin'],
        'GET admin/dresses'   => ['DressController',  'manage',     'admin'],

        'GET auth/login'      => ['AuthController',   'loginForm',  'guest'],
        'POST auth/login'     => ['AuthController',   'login',      'guest'],
        'GET auth/register'   => ['AuthController',   'registerForm', 'guest'],
        'POST auth/register'  => ['AuthController',   'register',   'guest'],
        'POST auth/logout'    => ['AuthController',   'logout',     'auth'],

        'GET dresses'         => ['DressController',  'index',      'public'],
        'GET dresses/create'  => ['DressController',  'createForm', 'admin'],
        'POST dresses/create' => ['DressController',  'store',      'admin'],
        'GET dresses/edit'    => ['DressController',  'editForm',   'admin'],
        'POST dresses/edit'   => ['DressController',  'update',     'admin'],
        'POST dresses/delete' => ['DressController',  'delete',     'admin'],

        'GET rentals'         => ['RentalController', 'index',      'auth'],
        'GET rentals/create'  => ['RentalController', 'createForm', 'auth'],
        'POST rentals/create' => ['RentalController', 'store',      'auth'],
        'GET rentals/edit'    => ['RentalController', 'editForm',   'admin'],
        'POST rentals/edit'   => ['RentalController', 'update',     'admin'],
        'POST rentals/delete' => ['RentalController', 'delete',     'admin'],
        'POST rentals/cancel' => ['RentalController', 'cancel',     'auth'],
        'POST rentals/status' => ['RentalController', 'status',     'admin'],

        'GET fittings'         => ['FittingController', 'index',      'auth'],
        'GET fittings/create'  => ['FittingController', 'createForm', 'auth'],
        'POST fittings/create' => ['FittingController', 'store',      'auth'],
        'GET fittings/edit'    => ['FittingController', 'editForm',   'admin'],
        'POST fittings/edit'   => ['FittingController', 'update',     'admin'],
        'POST fittings/delete' => ['FittingController', 'delete',     'admin'],

        'GET users'          => ['UserController', 'index',      'admin'],
        'GET users/create'   => ['UserController', 'createForm', 'admin'],
        'POST users/create'  => ['UserController', 'store',      'admin'],
        'GET users/edit'     => ['UserController', 'editForm',   'admin'],
        'POST users/edit'    => ['UserController', 'update',     'admin'],
        'POST users/delete'  => ['UserController', 'delete',     'admin'],

        // JSON API (consumed with fetch())
        'GET api/dresses'          => ['ApiController', 'dresses', 'public'],
        'POST api/dresses/toggle'  => ['ApiController', 'toggle',  'admin'],
        'GET api/quote'            => ['ApiController', 'quote',   'auth'],
    ];

    public static function dispatch(): void
    {
        $route  = trim((string) ($_GET['r'] ?? 'home'), '/');
        $method = $_SERVER['REQUEST_METHOD'] === 'POST' ? 'POST' : 'GET';
        $isApi  = str_starts_with($route, 'api/');
        $key    = "$method $route";

        if (!isset(self::ROUTES[$key])) {
            self::fail($isApi, 404, 'Page not found.');
        }
        [$class, $action, $access] = self::ROUTES[$key];

        // Access control
        if ($access === 'guest' && Auth::check()) {
            redirect('home');
        }
        if (in_array($access, ['auth', 'admin'], true) && !Auth::check()) {
            if ($isApi) {
                self::fail(true, 401, 'Please log in.');
            }
            flash('error', 'Please log in first.');
            redirect('auth/login');
        }
        if ($access === 'admin' && !Auth::isAdmin()) {
            self::fail($isApi, 403, 'Administrators only.');
        }

        // CSRF check on every state-changing request
        if ($method === 'POST' && !Csrf::verify()) {
            self::fail($isApi, 419, 'Security token mismatch. Reload the page and try again.');
        }

        (new $class())->$action();
    }

    public static function fail(bool $json, int $code, string $message): never
    {
        http_response_code($code);
        if ($json) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => false, 'error' => $message]);
            exit;
        }
        $title = "Error $code";
        $view  = BASE_PATH . '/app/views/errors/error.php';
        require BASE_PATH . '/app/views/layout/header.php';
        require $view;
        require BASE_PATH . '/app/views/layout/footer.php';
        exit;
    }
}
