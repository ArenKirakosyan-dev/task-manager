<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

/**
 * AuthController
 *
 * Handles user registration, login and logout.
 */
class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * Display the registration form.
     */
    public function showRegister(): void
    {
        if (!empty($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }

        $this->viewRaw('auth/register', [
            'errors' => $_SESSION['errors'] ?? [],
            'old'    => $_SESSION['old'] ?? [],
            'csrf'   => $this->csrfToken(),
        ]);

        unset($_SESSION['errors'], $_SESSION['old']);
    }

    /**
     * Handle registration form submission.
     */
    public function register(): void
    {
        $this->requireMethod('POST');
        $this->verifyCsrf();

        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['password_confirm'] ?? '';

        $errors = [];

        // --- Input validation ---
        if ($name === '' || mb_strlen($name) < 2) {
            $errors['name'] = 'Name must be at least 2 characters long.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please provide a valid email address.';
        } elseif ($this->userModel->emailExists($email)) {
            $errors['email'] = 'This email is already registered.';
        }

        if (mb_strlen($password) < 6) {
            $errors['password'] = 'Password must be at least 6 characters long.';
        } elseif ($password !== $confirm) {
            $errors['password_confirm'] = 'Passwords do not match.';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = ['name' => $name, 'email' => $email];
            $this->redirect('/register');
        }

        // --- Create user with hashed password ---
        $userId = $this->userModel->create($name, $email, $password);

        // Log the user in immediately after registration
        $_SESSION['user_id']   = $userId;
        $_SESSION['user_name'] = $name;

        $this->redirect('/dashboard');
    }

    /**
     * Display the login form.
     */
    public function showLogin(): void
    {
        if (!empty($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }

        $this->viewRaw('auth/login', [
            'errors' => $_SESSION['errors'] ?? [],
            'old'    => $_SESSION['old'] ?? [],
            'csrf'   => $this->csrfToken(),
        ]);

        unset($_SESSION['errors'], $_SESSION['old']);
    }

    /**
     * Handle login form submission.
     */
    public function login(): void
    {
        $this->requireMethod('POST');
        $this->verifyCsrf();

        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $errors = [];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please provide a valid email address.';
        }

        if ($password === '') {
            $errors['password'] = 'Password is required.';
        }

        if (empty($errors)) {
            $user = $this->userModel->findByEmail($email);

            if (!$user || !password_verify($password, $user['password'])) {
                $errors['general'] = 'Invalid email or password.';
            }
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = ['email' => $email];
            $this->redirect('/login');
        }

        // Regenerate session ID to prevent session fixation
        session_regenerate_id(true);

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        $this->redirect('/dashboard');
    }

    /**
     * Log the user out by destroying the session.
     */
    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
        $this->redirect('/login');
    }
}
