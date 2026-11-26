<?php
class ChildController {
    public function __construct(private PDO $db) {}
    private function validate(): array {
        $d=['full_name'=>post_string('full_name'),'dob'=>post_string('dob'),'gender'=>post_string('gender'),
            'admission_date'=>post_string('admission_date'),'health_notes'=>post_string('health_notes')];
        $errors=[];
        if ($d['full_name']==='' || mb_strlen($d['full_name'])>150) $errors[]='Full name is required (maximum 150 characters).';
        if (!valid_date($d['dob']) || $d['dob']>date('Y-m-d')) $errors[]='Enter a valid date of birth that is not in the future.';
        if (!in_array($d['gender'],['Male','Female','Other'],true)) $errors[]='Select a valid gender.';
        if (!valid_date($d['admission_date'])) $errors[]='Enter a valid admission date.';
        return [$d,$errors];
    }
    public function index(): void {
        $q=trim((string)($_GET['q'] ?? ''));
        $children=(new Child($this->db))->all($q);
        require __DIR__.'/../Views/children/index.php';
    }
    public function form(?int $id=null): void {
        $model=new Child($this->db); $child=$id ? $model->find($id) : null;
        if ($id && !$child) { flash('Child record not found.','error'); redirect('children'); }
        $errors=[];
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            verify_csrf(); [$data,$errors]=$this->validate();
            if (!$errors) {
                $model->save($data,$id); flash($id?'Child record updated.':'Child registered.');
                redirect('children');
            }
            $child=$data;
        }
        require __DIR__.'/../Views/children/form.php';
    }
    public function delete(): void {
        if ($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); exit('Method not allowed'); }
        verify_csrf(); $id=(int)($_POST['id'] ?? 0);
        if ($id>0) (new Child($this->db))->delete($id);
        flash('Child record deleted.'); redirect('children');
    }
}
