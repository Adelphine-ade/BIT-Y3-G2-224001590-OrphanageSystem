<?php
class Donation {
    public function __construct(private PDO $db) {}

    // Display donations and search by sponsor, child, purpose or amount
    public function all(string $q = ''): array {
        $sql = 'SELECT
                    d.*,
                    s.full_name AS sponsor_name,
                    c.full_name AS child_name
                FROM donations d
                JOIN sponsors s ON d.sponsor_id = s.sponsor_id
                LEFT JOIN children c ON d.child_id = c.child_id';

        if ($q !== '') {
            $sql .= ' WHERE s.full_name LIKE ?
                       OR c.full_name LIKE ?
                       OR d.purpose LIKE ?
                       OR CAST(d.amount AS CHAR) LIKE ?
                       OR CAST(d.donation_id AS CHAR) LIKE ?';

            $sql .= ' ORDER BY d.donated_at DESC, d.donation_id DESC';

            $s = $this->db->prepare($sql);
            $term = '%' . $q . '%';
            $s->execute([$term, $term, $term, $term, $term]);

            return $s->fetchAll();
        }

        $sql .= ' ORDER BY d.donated_at DESC, d.donation_id DESC';

        return $this->db->query($sql)->fetchAll();
    }

    // Find one donation for editing
    public function find(int $id): ?array {
        $s = $this->db->prepare(
            'SELECT * FROM donations WHERE donation_id = ?'
        );

        $s->execute([$id]);

        return $s->fetch() ?: null;
    }

    // Create donation
    public function create(array $d): void {
        $s = $this->db->prepare(
            'INSERT INTO donations
            (sponsor_id, child_id, amount, donated_at, purpose)
            VALUES (?, ?, ?, ?, ?)'
        );

        $s->execute([
            $d['sponsor_id'],
            $d['child_id'] ?: null,
            $d['amount'],
            $d['donated_at'],
            $d['purpose']
        ]);
    }

    // Update donation
    public function update(array $d, int $id): void {
        $s = $this->db->prepare(
            'UPDATE donations
             SET sponsor_id = ?,
                 child_id = ?,
                 amount = ?,
                 donated_at = ?,
                 purpose = ?
             WHERE donation_id = ?'
        );

        $s->execute([
            $d['sponsor_id'],
            $d['child_id'] ?: null,
            $d['amount'],
            $d['donated_at'],
            $d['purpose'],
            $id
        ]);
    }

    // Delete donation
    public function delete(int $id): bool {
        $s = $this->db->prepare(
            'DELETE FROM donations WHERE donation_id = ?'
        );

        $s->execute([$id]);

        return $s->rowCount() > 0;
    }

    // Count donations
    public function count(): int {
        return (int)$this->db->query(
            'SELECT COUNT(*) FROM donations'
        )->fetchColumn();
    }

    // Calculate total donations
    public function total(): string {
        return (string)$this->db->query(
            'SELECT COALESCE(SUM(amount), 0) FROM donations'
        )->fetchColumn();
    }
}
