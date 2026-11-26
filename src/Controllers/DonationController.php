<?php
class DonationController {
    public function __construct(private PDO $db) {}

    private function validate(array $sponsors, array $children): array {
        $d = [
            'sponsor_id' => (int)($_POST['sponsor_id'] ?? 0),
            'child_id' => (int)($_POST['child_id'] ?? 0),
            'amount' => trim((string)($_POST['amount'] ?? '')),
            'donated_at' => trim((string)($_POST['donated_at'] ?? '')),
            'purpose' => trim((string)($_POST['purpose'] ?? ''))
        ];

        $errors = [];

        $sponsorIds = array_map('intval', array_column($sponsors, 'sponsor_id'));
        $childIds = array_map('intval', array_column($children, 'child_id'));

        if (!in_array($d['sponsor_id'], $sponsorIds, true)) {
            $errors[] = 'Select an existing sponsor.';
        }

        if ($d['child_id'] !== 0 &&
            !in_array($d['child_id'], $childIds, true)) {
            $errors[] = 'Select an existing child.';
        }

        if (!is_numeric($d['amount']) ||
            !is_finite((float)$d['amount']) ||
            (float)$d['amount'] <= 0 ||
            (float)$d['amount'] > 9999999999.99) {
            $errors[] = 'Enter a valid donation amount greater than zero.';
        }

        if (!valid_date($d['donated_at'])) {
            $errors[] = 'Enter a valid donation date.';
        }

        if ($d['purpose'] === '' || mb_strlen($d['purpose']) > 255) {
            $errors[] = 'Enter the donation purpose (maximum 255 characters).';
        }

        return [$d, $errors];
    }

    public function index(): void {
        $q = trim((string)($_GET['q'] ?? ''));
        $donations = (new Donation($this->db))->all($q);

        require __DIR__ . '/../Views/donations/index.php';
    }

    public function create(): void {
        $this->form();
    }

    public function edit(): void {
        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            flash('Invalid donation ID.', 'error');
            redirect('donations');
        }

        $this->form($id);
    }

    private function form(?int $id = null): void {
        $model = new Donation($this->db);
        $sponsors = (new Sponsor($this->db))->all();
        $children = (new Child($this->db))->all();

        $donation = $id ? $model->find($id) : null;

        if ($id && !$donation) {
            flash('Donation not found.', 'error');
            redirect('donations');
        }

        $errors = [];

        $d = $donation ?? [
            'sponsor_id' => '',
            'child_id' => '',
            'amount' => '',
            'donated_at' => date('Y-m-d'),
            'purpose' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();

            [$d, $errors] = $this->validate($sponsors, $children);

            if (!$errors) {
                try {
                    if ($id) {
                        $model->update($d, $id);
                        flash('Donation updated successfully.');
                    } else {
                        $model->create($d);
                        flash('Donation recorded successfully.');
                    }

                    redirect('donations');

                } catch (PDOException $e) {
                    $errors[] = 'Unable to save the donation. Please try again.';
                }
            }
        }

        $pageTitle = $id ? 'Edit donation' : 'Record donation';

        require __DIR__ . '/../Views/donations/form.php';
    }

    public function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0) {
            flash('Invalid donation ID.', 'error');
            redirect('donations');
        }

        try {
            $deleted = (new Donation($this->db))->delete($id);

            flash(
                $deleted ? 'Donation deleted successfully.' : 'Donation not found.',
                $deleted ? 'success' : 'error'
            );

        } catch (PDOException $e) {
            flash('Unable to delete this donation.', 'error');
        }

        redirect('donations');
    }
}
