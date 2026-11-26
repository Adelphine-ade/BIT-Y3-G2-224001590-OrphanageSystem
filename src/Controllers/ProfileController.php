<?php
declare(strict_types=1);

class ProfileController {

    public function __construct(private PDO $db) {}

    // Main Admin's personal profile
    public function edit(): void {

        require_login();

        if (!is_main_admin()) {
            http_response_code(403);
            exit('Only the Main Administrator can access this page.');
        }

        $model = new User($this->db);

        $id = (int)$_SESSION['user_id'];
        $user = $model->findById($id);

        if (!$user || $user['role'] !== 'main_admin') {
            http_response_code(403);
            exit('Main Administrator account not found.');
        }

        $errors = [];

        $d = [
            'username' => $user['username'],
            'email' => $user['email']
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            verify_csrf();

            $action = (string)($_POST['action'] ?? '');

            // Update username and email
            if ($action === 'update_profile') {

                $d['username'] = trim(
                    (string)($_POST['username'] ?? '')
                );

                $d['email'] = trim(
                    (string)($_POST['email'] ?? '')
                );

                if (
                    strlen($d['username']) < 3 ||
                    strlen($d['username']) > 60
                ) {
                    $errors[] = 'Username must contain 3 to 60 characters.';
                }

                if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Enter a valid email address.';
                }

                $existing = $model->findByEmail($d['email']);

                if (
                    $existing &&
                    (int)$existing['user_id'] !== $id
                ) {
                    $errors[] = 'This email is already used by another account.';
                }

                if (!$errors) {
                    try {
                        $model->updateOwnProfile(
                            $id,
                            $d['username'],
                            $d['email']
                        );

                        $_SESSION['username'] = $d['username'];

                        flash('Your profile was updated successfully.');
                        redirect('profile');

                    } catch (PDOException $e) {
                        if ($e->getCode() === '23000') {
                            $errors[] = 'This email is already registered.';
                        } else {
                            throw $e;
                        }
                    }
                }

            // Change password
            } elseif ($action === 'change_password') {

                $currentPassword = (string)(
                    $_POST['current_password'] ?? ''
                );

                $newPassword = (string)(
                    $_POST['new_password'] ?? ''
                );

                $confirmPassword = (string)(
                    $_POST['confirm_password'] ?? ''
                );

                if (!password_verify(
                    $currentPassword,
                    $user['password_hash']
                )) {
                    $errors[] = 'Your current password is incorrect.';
                }

                if (strlen($newPassword) < 8) {
                    $errors[] = 'New password must contain at least 8 characters.';
                }

                if ($newPassword !== $confirmPassword) {
                    $errors[] = 'New passwords do not match.';
                }

                if (
                    !$errors &&
                    password_verify($newPassword, $user['password_hash'])
                ) {
                    $errors[] = 'Your new password must be different from your current password.';
                }

                if (!$errors) {
                    $model->updateOwnPassword($id, $newPassword);

                    session_regenerate_id(true);

                    flash('Your password was changed successfully.');
                    redirect('profile');
                }

            } else {
                $errors[] = 'Invalid request.';
            }
        }

        require __DIR__ . '/../Views/profile/edit.php';
    }
}
