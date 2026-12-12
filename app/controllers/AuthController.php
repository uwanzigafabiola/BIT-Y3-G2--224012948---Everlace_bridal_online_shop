<?php
declare(strict_types=1);

class AuthController extends Controller
{
    public function loginForm(): void
    {
        $this->view('auth/login', ['title' => 'Log in', 'errors' => [], 'old' => []]);
    }

    public function login(): void
    {
        $in = $this->post('login', 'password');
        $password = (string) ($_POST['password'] ?? '');

        $v = new Validator($in);
        $v->required('login', 'Username or email');
        if ($password === '') {
            $v->fail('password', 'Password is required.');
        }

        if ($v->passes()) {
            $user = User::findByLogin($in['login']);
            // One generic message so attackers can't learn which accounts exist.
            if ($user && password_verify($password, $user['password_hash'])) {
                Auth::login($user);
                flash('success', 'Welcome back, ' . $user['username'] . '.');
                redirect($user['role'] === 'admin' ? 'admin' : 'home');
            }
            $v->fail('login', 'Invalid username/email or password.');
        }
        $this->view('auth/login', ['title' => 'Log in', 'errors' => $v->errors(), 'old' => ['login' => $in['login']]]);
    }

    public function registerForm(): void
    {
        $this->view('auth/register', ['title' => 'Create account', 'errors' => [], 'old' => []]);
    }

    public function register(): void
    {
        $in = $this->post('username', 'email');
        $in['password'] = (string) ($_POST['password'] ?? '');
        $in['confirm']  = (string) ($_POST['confirm'] ?? '');

        $v = new Validator($in);
        $v->required('username', 'Username')->username('username')
          ->required('email', 'Email')->email('email')->length('email', 'Email', 5, 120)
          ->required('password', 'Password')->password('password')
          ->matches('confirm', 'password', 'Passwords do not match.');

        if ($v->passes() && User::taken('username', $in['username'])) {
            $v->fail('username', 'That username is already taken.');
        }
        if ($v->passes() && User::taken('email', $in['email'])) {
            $v->fail('email', 'That email is already registered.');
        }

        if (!$v->passes()) {
            $this->view('auth/register', ['title' => 'Create account', 'errors' => $v->errors(),
                'old' => ['username' => $in['username'], 'email' => $in['email']]]);
            return;
        }

        User::create($in['username'], $in['email'], $in['password'], 'customer');
        flash('success', 'Account created. You can log in now.');
        redirect('auth/login');
    }

    public function logout(): void
    {
        Auth::logout();
        session_start();
        flash('success', 'You have been logged out.');
        redirect('home');
    }
}
