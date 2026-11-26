<?php

class Sponsor {

    public function __construct(private PDO $db) {}

    public function all(string $q = ''): array {

        if ($q !== '') {
            $s = $this->db->prepare(
                'SELECT * FROM sponsors
                 WHERE full_name LIKE ?
                    OR email LIKE ?
                    OR phone LIKE ?
                    OR country LIKE ?
                 ORDER BY created_at DESC, sponsor_id DESC'
            );

            $term = '%' . $q . '%';
            $s->execute([$term, $term, $term, $term]);

            return $s->fetchAll();
        }

        return $this->db->query(
            'SELECT * FROM sponsors ORDER BY created_at DESC, sponsor_id DESC'
        )->fetchAll();
    }

    public function find(int $id): ?array {

        $s = $this->db->prepare(
            'SELECT * FROM sponsors WHERE sponsor_id = ?'
        );

        $s->execute([$id]);

        return $s->fetch() ?: null;
    }

    public function save(array $d, ?int $id = null): void {

        if ($id) {
            $s = $this->db->prepare(
                'UPDATE sponsors
                 SET full_name=?, email=?, phone=?, country=?
                 WHERE sponsor_id=?'
            );

            $s->execute([
                $d['full_name'],
                $d['email'],
                $d['phone'],
                $d['country'],
                $id
            ]);

        } else {
            $s = $this->db->prepare(
                'INSERT INTO sponsors
                 (full_name, email, phone, country)
                 VALUES (?, ?, ?, ?)'
            );

            $s->execute([
                $d['full_name'],
                $d['email'],
                $d['phone'],
                $d['country']
            ]);
        }
    }

    public function delete(int $id): bool {

        $s = $this->db->prepare(
            'DELETE FROM sponsors WHERE sponsor_id = ?'
        );

        $s->execute([$id]);

        return $s->rowCount() > 0;
    }

    public function count(): int {

        return (int)$this->db->query(
            'SELECT COUNT(*) FROM sponsors'
        )->fetchColumn();
    }
}
