<?php
declare(strict_types=1);

/** Admin-only management of the users table (full CRUD). */
class UserController extends Controller
{
    private const ROLES = ['admin', 'customer'];

    public function index(): void
    {
        $this->view('users/index', ['title' => 'Users', 'users' => User::all()]);
    }

    public function createForm(): void
    {
        $this->form('Add user', url('users/create'), ['role' => 'customer']);
    }

    public function store(): void
    {
        [$in, $errors] = $this->validated(0, true);
        if ($errors) {
            $this->form('Add user', url('users/create'), $_POST, $errors);
            return;
        }
        User::create($in['username'], $in['email'], $in['password'], $in['role']);
        flash('success', 'User created.');
        redirect('users');
    }

    public function editForm(): void
    {
        $user = User::find($this->id()) ?? Router::fail(false, 404, 'User not found.');
        $this->form('Edit user', url('users/edit'), $user);
    }

    public function update(): void
    {
        $id = $this->postId();
        $current = User::find($id) ?? Router::fail(false, 404, 'User not found.');
        [$in, $errors] = $this->validated($id, false);

        if (!$errors && $current['role'] === 'admin' && $in['role'] !== 'admin' && User::adminCount() <= 1) {
            $errors['role'] = 'You cannot remove the last administrator.';
        }
        if ($errors) {
            $this->form('Edit user', url('users/edit'), $_POST + ['user_id' => $id], $errors);
            return;
        }
        User::update($id, $in['username'], $in['email'], $in['role'], $in['password']);
        if ($id === Auth::id()) {
            $_SESSION['user']['username'] = $in['username'];
            $_SESSION['user']['role'] = $in['role'];
        }
        flash('success', 'User updated.');
        redirect('users');
    }

    public function delete(): void
    {
        $id = $this->postId();
        if ($id === Auth::id()) {
            flash('error', 'You cannot delete your own account.');
            redirect('users');
        }
        try {
            User::delete($id);
            flash('success', 'User deleted.');
        } catch (PDOException $e) {
            flash('error', 'This user has rentals and cannot be deleted.');
        }
        redirect('users');
    }

    private function form(string $title, string $action, array $old, array $errors = []): void
    {
        $this->view('users/form', ['title' => $title, 'action' => $action, 'old' => $old,
            'errors' => $errors, 'roles' => self::ROLES]);
    }

    private function validated(int $exceptId, bool $passwordRequired): array
    {
        $in = $this->post('username', 'email', 'role');
        $in['password'] = (string) ($_POST['password'] ?? '');

        $v = new Validator($in);
        $v->required('username', 'Username')->username('username')
          ->required('email', 'Email')->email('email')->length('email', 'Email', 5, 120)
          ->inList('role', 'role', self::ROLES)->password('password');
        if ($passwordRequired && $in['password'] === '') {
            $v->fail('password', 'Password is required.');
        }
        if ($v->passes() && User::taken('username', $in['username'], $exceptId)) {
            $v->fail('username', 'That username is already taken.');
        }
        if ($v->passes() && User::taken('email', $in['email'], $exceptId)) {
            $v->fail('email', 'That email is already registered.');
        }
        return [$in, $v->errors()];
    }
}
