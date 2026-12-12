<?php
declare(strict_types=1);

abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require BASE_PATH . '/app/views/layout/header.php';
        require BASE_PATH . "/app/views/$view.php";
        require BASE_PATH . '/app/views/layout/footer.php';
    }

    protected function json(array $payload, int $code = 200): never
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /** Integer id from the query string, 404 when missing. */
    protected function id(): int
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            Router::fail(false, 404, 'Record not found.');
        }
        return $id;
    }

    protected function postId(string $field = 'id'): int
    {
        $id = filter_var($_POST[$field] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            Router::fail(false, 404, 'Record not found.');
        }
        return $id;
    }

    protected function post(string ...$fields): array
    {
        $out = [];
        foreach ($fields as $f) {
            $out[$f] = is_string($_POST[$f] ?? null) ? trim($_POST[$f]) : '';
        }
        return $out;
    }
}
