<?php
class SponsorController {
    public function __construct(private PDO $db) {}

    private function validate(?int $id = null): array {
        $d = [
            'full_name' => post_string('full_name'),
            'email' => post_string('email'),
            'phone' => post_string('phone'),
            'country' => post_string('country')
        ];

        $errors = [];

        if ($d['full_name'] === '' || mb_strlen($d['full_name']) > 150) {
            $errors[] = 'Enter a sponsor name (maximum 150 characters).';
        }

        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Enter a valid email address.';
        }

        if ($d['phone'] === '' || mb_strlen($d['phone']) > 30) {
            $errors[] = 'Enter a valid phone number.';
        }

        if ($d['country'] === '' || mb_strlen($d['country']) > 100) {
            $errors[] = 'Enter a country.';
        }

        if (filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            $check = $this->db->prepare(
                'SELECT sponsor_id FROM sponsors
                 WHERE email = ? AND sponsor_id <> ?'
            );

            $check->execute([$d['email'], $id ?? 0]);

            if ($check->fetch()) {
                $errors[] = 'That sponsor email is already in use.';
            }
        }

        return [$d, $errors];
    }

    public function index(): void {
        $q = trim((string)($_GET['q'] ?? ''));

        $sponsors = (new Sponsor($this->db))->all($q);

        require __DIR__ . '/../Views/sponsors/index.php';
    }

    public function form(?int $id = null): void {
        $model = new Sponsor($this->db);
        $sponsor = $id ? $model->find($id) : null;

        if ($id && !$sponsor) {
            flash('Sponsor not found.', 'error');
            redirect('sponsors');
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();

            [$data, $errors] = $this->validate($id);

            if (!$errors) {
                $model->save($data, $id);

                flash($id ? 'Sponsor updated.' : 'Sponsor added.');
                redirect('sponsors');
            }

            $sponsor = $data;
        }

        require __DIR__ . '/../Views/sponsors/form.php';
    }

    public function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);

        try {
            $deleted = $id > 0 &&
                (new Sponsor($this->db))->delete($id);

            if ($deleted) {
                flash('Sponsor deleted.');
            } else {
                flash('Sponsor not found.', 'error');
            }

        } catch (PDOException $e) {
            flash(
                'This sponsor has donations. Remove or reassign those donations before deleting.',
                'error'
            );
        }

        redirect('sponsors');
    }
}
