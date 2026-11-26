<?php
class Child {
    public function __construct(private PDO $db) {}
    public function all(string $q = ''): array {
        if ($q !== '') {
            $s = $this->db->prepare('SELECT * FROM children WHERE full_name LIKE ? ORDER BY created_at DESC, child_id DESC');
            $s->execute(['%' . $q . '%']); return $s->fetchAll();
        }
        return $this->db->query('SELECT * FROM children ORDER BY created_at DESC, child_id DESC')->fetchAll();
    }
    public function find(int $id): ?array {
        $s=$this->db->prepare('SELECT * FROM children WHERE child_id=?'); $s->execute([$id]); return $s->fetch() ?: null;
    }
    public function save(array $d, ?int $id = null): void {
        if ($id) {
            $s=$this->db->prepare('UPDATE children SET full_name=?,dob=?,gender=?,admission_date=?,health_notes=? WHERE child_id=?');
            $s->execute([$d['full_name'],$d['dob'],$d['gender'],$d['admission_date'],$d['health_notes'],$id]);
        } else {
            $s=$this->db->prepare('INSERT INTO children (full_name,dob,gender,admission_date,health_notes) VALUES (?,?,?,?,?)');
            $s->execute([$d['full_name'],$d['dob'],$d['gender'],$d['admission_date'],$d['health_notes']]);
        }
    }
    public function delete(int $id): void {
        $s=$this->db->prepare('DELETE FROM children WHERE child_id=?'); $s->execute([$id]);
    }
    public function count(): int { return (int)$this->db->query('SELECT COUNT(*) FROM children')->fetchColumn(); }
}
