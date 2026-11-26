<?php
declare(strict_types=1);

class UserController {

    public function __construct(private PDO $db) {}

    // Display users according to administrator permissions
    public function index(): void {

        require_admin();

        $model = new User($this->db);
        $users = $model->all();

        // Ordinary administrators only see staff
        if (!is_main_admin()) {
            $users = array_filter(
                $users,
                fn($user) => $user['role'] === 'staff'
            );
        }

        require __DIR__ . '/../Views/users/index.php';
    }

    // Create Staff or Admin accounts
    public function create(): void {

        require_admin();

        $mainAdmin = is_main_admin();
        $errors = [];

        $d = [
            'username' => '',
            'email' => '',
            'role' => 'staff'
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            verify_csrf();

            $d['username'] = trim((string)($_POST['username'] ?? ''));
            $d['email'] = trim((string)($_POST['email'] ?? ''));
            $d['role'] = trim((string)($_POST['role'] ?? 'staff'));

            $password = (string)($_POST['password'] ?? '');
            $confirm = (string)($_POST['confirm_password'] ?? '');

            if (strlen($d['username']) < 3 || strlen($d['username']) > 60) {
                $errors[] = 'Username must contain 3 to 60 characters.';
            }

            if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Enter a valid email address.';
            }

            if (strlen($password) < 8) {
                $errors[] = 'Password must contain at least 8 characters.';
            }

            if ($password !== $confirm) {
                $errors[] = 'Passwords do not match.';
            }

            if (!$mainAdmin && $d['role'] !== 'staff') {
                $errors[] = 'You are not allowed to create administrator accounts.';
            }

            if (!in_array($d['role'], ['admin', 'staff'], true)) {
                $errors[] = 'Invalid account role.';
            }

            $model = new User($this->db);

            if ($model->findByEmail($d['email'])) {
                $errors[] = 'This email is already registered.';
            }

            if (!$errors) {

                try {

                    $model->createAccount(
                        $d['username'],
                        $d['email'],
                        $password,
                        $d['role']
                    );

                    flash(
                        $d['role'] === 'admin'
                            ? 'Administrator account created successfully.'
                            : 'Staff account created successfully.'
                    );

                    redirect('users');

                } catch (PDOException $e) {

                    if ($e->getCode() === '23000') {
                        $errors[] = 'This email is already registered.';
                    } else {
                        throw $e;
                    }
                }
            }
        }

        require __DIR__ . '/../Views/users/form.php';
    }

    // Edit user information
    public function edit(): void {

        require_admin();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            flash('Invalid user account.', 'error');
            redirect('users');
        }

        $model = new User($this->db);
        $user = $model->findById($id);

        if (!$user) {
            flash('User account not found.', 'error');
            redirect('users');
        }

        // Main Admin accounts are protected
        if ($user['role'] === 'main_admin') {
            flash('Main Administrator accounts are protected.', 'error');
            redirect('users');
        }

        // Ordinary administrators can only edit staff
        if ($user['role'] === 'admin' && !is_main_admin()) {
            flash('Only the Main Administrator can edit administrator accounts.', 'error');
            redirect('users');
        }

        $errors = [];

        $d = [
            'username' => $user['username'],
            'email' => $user['email']
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            verify_csrf();

            $d['username'] = trim((string)($_POST['username'] ?? ''));
            $d['email'] = trim((string)($_POST['email'] ?? ''));

            $password = (string)($_POST['password'] ?? '');
            $confirm = (string)($_POST['confirm_password'] ?? '');

            if (strlen($d['username']) < 3 || strlen($d['username']) > 60) {
                $errors[] = 'Username must contain 3 to 60 characters.';
            }

            if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Enter a valid email address.';
            }

            // Password is optional when editing
            if ($password !== '' && strlen($password) < 8) {
                $errors[] = 'New password must contain at least 8 characters.';
            }

            if ($password !== $confirm) {
                $errors[] = 'Passwords do not match.';
            }

            // Check whether another user already uses this email
            $existing = $model->findByEmail($d['email']);

            if ($existing && (int)$existing['user_id'] !== $id) {
                $errors[] = 'This email is already registered to another user.';
            }

            if (!$errors) {

                try {

                    $success = $model->updateUser(
                        $id,
                        $d['username'],
                        $d['email'],
                        $password !== '' ? $password : null
                    );

                    if ($success) {

                        // Update current session if user edits their own account
                        if ((int)($_SESSION['user_id'] ?? 0) === $id) {
                            $_SESSION['username'] = $d['username'];
                        }

                        flash('User information updated successfully.');
                        redirect('users');

                    } else {
                        $errors[] = 'No changes were made or the account could not be updated.';
                    }

                } catch (PDOException $e) {

                    if ($e->getCode() === '23000') {
                        $errors[] = 'This email is already registered.';
                    } else {
                        throw $e;
                    }
                }
            }
        }

        require __DIR__ . '/../Views/users/edit.php';
    }

    // Activate or deactivate Admin and Staff
    public function toggle(): void {

        require_admin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed.');
        }

        verify_csrf();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $active = (string)($_POST['active'] ?? '');

        if (!$id || !in_array($active, ['0', '1'], true)) {
            flash('Invalid account request.', 'error');
            redirect('users');
        }

        $model = new User($this->db);
        $target = $model->findById($id);

        if (!$target) {
            flash('User account not found.', 'error');
            redirect('users');
        }

        if ($target['role'] === 'main_admin') {
            flash('Main Administrator accounts are protected.', 'error');
            redirect('users');
        }

        if ($target['role'] === 'admin' && !is_main_admin()) {
            flash('Only the Main Administrator can manage administrator accounts.', 'error');
            redirect('users');
        }

        if (!in_array($target['role'], ['admin', 'staff'], true)) {
            flash('Invalid account role.', 'error');
            redirect('users');
        }

        $success = $model->setActive($id, $active === '1');

        flash(
            $success
                ? 'User account status updated successfully.'
                : 'Account status was unchanged.',
            $success ? 'success' : 'error'
        );

        redirect('users');
    }
}
