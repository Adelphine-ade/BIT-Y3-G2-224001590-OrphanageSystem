<?php
declare(strict_types=1);

class AuthController {
    public function __construct(private PDO $db) {}

    // Login for Main Administrator, Administrator and Staff
    public function login(): void {
        $error = '';

        // Show a message when the session expires after inactivity
        if (isset($_GET['expired']) && $_GET['expired'] === '1') {
            $error = 'Your session has expired due to 15 minutes of inactivity. Please sign in again.';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();

            $email = trim((string)($_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');

            $user = (new User($this->db))->findByEmail($email);

            if ($user && password_verify($password, $user['password_hash'])) {

                // Only active accounts can log in
                if ((int)($user['is_active'] ?? 0) !== 1) {
                    $error = 'Your account has been disabled. Contact the administrator.';
                } else {
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = (int)$user['user_id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];

                    redirect('dashboard');
                }

            } else {
                $error = 'Email or password is incorrect.';
            }
        }

        require __DIR__ . '/../Views/auth/login.php';
    }

    // Only the first account can register publicly.
    // The first account automatically becomes Main Administrator.
    public function register(): void {
        $error = '';

        $userCount = (int)$this->db
            ->query('SELECT COUNT(*) FROM users')
            ->fetchColumn();

        // Close public registration after the first account
        if ($userCount > 0) {
            http_response_code(403);

            $error = 'Public registration is closed. Contact the administrator to get an account.';

            require __DIR__ . '/../Views/auth/register.php';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();

            $username = trim((string)($_POST['username'] ?? ''));
            $email = trim((string)($_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');

            if (strlen($username) < 3 || strlen($username) > 60) {
                $error = 'Username must contain 3 to 60 characters.';

            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Enter a valid email address.';

            } elseif (strlen($password) < 8) {
                $error = 'Password must contain at least 8 characters.';

            } elseif ((new User($this->db))->findByEmail($email)) {
                $error = 'This email is already registered.';

            } else {
                try {
                    $this->db->beginTransaction();

                    // Recheck before creating the first administrator
                    $check = (int)$this->db
                        ->query('SELECT COUNT(*) FROM users')
                        ->fetchColumn();

                    if ($check !== 0) {
                        throw new RuntimeException('Registration is closed.');
                    }

                    $userModel = new User($this->db);

                    $id = $userModel->createFirstAdmin(
                        $username,
                        $email,
                        $password
                    );

                    $this->db->commit();

                    $user = $userModel->findByEmail($email);

                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $id;
                    $_SESSION['username'] = $username;
                    $_SESSION['role'] = $user['role'];

                    flash('Main Administrator account created successfully.');

                    redirect('dashboard');

                } catch (Throwable $e) {

                    if ($this->db->inTransaction()) {
                        $this->db->rollBack();
                    }

                    error_log('Registration error: ' . $e->getMessage());

                    $error = 'Registration could not be completed. Please try again.';
                }
            }
        }

        require __DIR__ . '/../Views/auth/register.php';
    }

    // Logout
    public function logout(): void {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $p['path'],
                $p['domain'],
                $p['secure'],
                $p['httponly']
            );
        }

        session_destroy();

        header('Location: index.php?route=login');
        exit;
    }
}
