<?php

namespace App\Models;

use App\Models\BaseModel;

class M_registrants_unapproved extends BaseModel
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $admissionYear;

    public function __construct()
    {
        parent::__construct();
        $year = __session('admission_year');
        $this->admissionYear = ($year !== null && $year > 0) ? $year : (int)date('Y');
    }

    public function getWhere(string $keyword = '', string $returnType = 'count', int $limit = 0, int $offset = 0)
    {
        $fields = [
            'x1.id',
            'x1.registration_number',
            'LEFT(x1.created_at, 10) AS created_at',
            'x1.full_name',
            'x1.birth_date',
            'x1.gender',
            'x1.is_deleted'
        ];

        $builder = $this->db->table($this->table . ' x1');
        $builder->select(implode(', ', $fields));
        $builder->where('x1.is_prospective_student', 'true');
        $builder->where('x1.is_deleted', 'false');
        $builder->where('LEFT(x1.registration_number, 4) = ', $this->admissionYear);
        $builder->where('x1.selection_result', 'unapproved');

        if (!empty($keyword)) {
            $builder->groupStart();
            $builder->like('x1.full_name', $keyword);
            $builder->orLike('x1.registration_number', $keyword);
            $builder->orLike('x1.created_at', $keyword);
            $builder->orLike('x1.birth_date', $keyword);
            $builder->orLike('x1.gender', $keyword);
            $builder->groupEnd();
        }

        $builder->orderBy('x1.registration_number', 'ASC');

        if ($returnType === 'count') {
            return $builder->countAllResults();
        }
        if ($limit > 0) {
            $builder->limit($limit, $offset);
        }
        return $builder->get();
    }

    public function admissionReports()
    {
        $mStudents = new M_students();
        $query = $mStudents->studentQuery();
        $query .= " AND x1.is_prospective_student='true' AND x1.selection_result = 'unapproved' ORDER BY x1.registration_number, x1.full_name ASC";
        return $this->db->query($query);
    }
}
