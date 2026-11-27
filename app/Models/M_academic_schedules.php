<?php

namespace App\Models;

use App\Models\BaseModel;

class M_academic_schedules extends BaseModel
{
    protected $table = 'course_classes';
    protected $primaryKey = 'id';

    public function getWhere(string $keyword = '', string $returnType = 'count', int $limit = 0, int $offset = 0)
    {
        $employeeId = (int)__session('user_id');
        $builder = $this->db->table($this->table . ' x1');
        $builder->select("
            x1.id,
            x1.academic_year_id,
            x2.academic_year,
            IF(x1.semester = 'odd', 'Ganjil', 'Genap') AS semester,
            CONCAT(x3.class_group, IF((x4.major_short_name <> ''), CONCAT(' ',x4.major_short_name),''),IF((x3.sub_class_group <> ''),CONCAT(' - ',x3.sub_class_group),'')) AS class_name,
            x5.subject_name,
            x1.is_deleted
        ");
        $builder->join('academic_years x2', 'x1.academic_year_id = x2.id', 'LEFT');
        $builder->join('class_groups x3', 'x1.class_group_id = x3.id', 'LEFT');
        $builder->join('majors x4', 'x3.major_id = x4.id', 'LEFT');
        $builder->join('subjects x5', 'x1.subject_id = x5.id', 'LEFT');
        $builder->where('x1.employee_id', $employeeId);
        $builder->where('x1.is_deleted', 'false');

        if (!empty($keyword)) {
            $builder->groupStart();
            $builder->like('x2.academic_year', $keyword);
            $builder->orLike('x3.class_group', $keyword);
            $builder->orLike('x5.subject_name', $keyword);
            $builder->groupEnd();
        }

        if ($returnType === 'count') {
            return $builder->countAllResults();
        }
        if ($limit > 0) {
            $builder->limit($limit, $offset);
        }
        return $builder->get();
    }
}
