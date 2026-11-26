<?php
class ApiController {
    public function __construct(private PDO $db) {}

    public function childrenSearch(): void {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');

        $q = trim((string)($_GET['q'] ?? ''));

        if (mb_strlen($q) > 80) {
            http_response_code(422);
            echo json_encode(['error' => 'Search text is too long.']);
            return;
        }

        $rows = (new Child($this->db))->all($q);

        echo json_encode(['data' => array_map(fn($r) => [
            'child_id' => (int)$r['child_id'],
            'full_name' => $r['full_name'],
            'gender' => $r['gender'],
            'dob' => $r['dob'],
            'admission_date' => $r['admission_date'],
            'health_notes' => $r['health_notes'] ?? ''
        ], $rows)], JSON_UNESCAPED_UNICODE);
    }

    public function sponsorsSearch(): void {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');

        $q = trim((string)($_GET['q'] ?? ''));

        if (mb_strlen($q) > 80) {
            http_response_code(422);
            echo json_encode(['error' => 'Search text is too long.']);
            return;
        }

        $rows = (new Sponsor($this->db))->all($q);

        echo json_encode(['data' => array_map(fn($s) => [
            'sponsor_id' => (int)$s['sponsor_id'],
            'full_name' => $s['full_name'],
            'email' => $s['email'],
            'phone' => $s['phone'],
            'country' => $s['country']
        ], $rows)], JSON_UNESCAPED_UNICODE);
    }

    public function donationsSearch(): void {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');

        $q = trim((string)($_GET['q'] ?? ''));

        if (mb_strlen($q) > 80) {
            http_response_code(422);
            echo json_encode(['error' => 'Search text is too long.']);
            return;
        }

        $rows = (new Donation($this->db))->all($q);

        echo json_encode(['data' => array_map(fn($d) => [
            'donation_id' => (int)$d['donation_id'],
            'donated_at' => $d['donated_at'],
            'sponsor_name' => $d['sponsor_name'],
            'child_name' => $d['child_name'],
            'amount' => number_format((float)$d['amount'], 2),
            'purpose' => $d['purpose'],
            'health_notes' => $d['health_notes'] ?? ''
        ], $rows)], JSON_UNESCAPED_UNICODE);
    }
}
