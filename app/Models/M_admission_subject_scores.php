<?php

namespace App\Models;

use App\Models\BaseModel;

class M_admission_subject_scores extends BaseModel
{
    protected $table = 'admission_subject_scores';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'student_id',
        'subject_setting_detail_id',
        'score',
        'is_deleted',
    ];

    /**
     * Generate score records for prospective students based on subject settings.
     */
    public function generate_subject_scores(int $admissionYearId, int $admissionTypeId, int $majorId, string $subjectType): void
    {
        $this->generateSubjectScores($admissionYearId, $admissionTypeId, $majorId, $subjectType);
    }

    public function generateSubjectScores(int $admissionYearId, int $admissionTypeId, int $majorId, string $subjectType): void
    {
        $settingBuilder = $this->db->table('admission_subject_settings')
            ->where('academic_year_id', $admissionYearId)
            ->where('admission_type_id', $admissionTypeId)
            ->where('subject_type', $subjectType)
            ->where('is_deleted', 'false');

        if (__session('major_count') > 0 && $majorId > 0) {
            $settingBuilder->where('major_id', $majorId);
        }

        $setting = $settingBuilder->get()->getRow();
        if (!$setting) {
            return;
        }

        $details = $this->db->table('admission_subject_setting_details')
            ->where('subject_setting_id', $setting->id)
            ->where('is_deleted', 'false')
            ->get()
            ->getResult();

        if (empty($details)) {
            return;
        }

        $helper = new M_helper();
        $admissionYear = $helper->getAdmissionYear($admissionYearId);

        $studentBuilder = $this->db->table('users')
            ->where('is_prospective_student', 'true')
            ->where('is_deleted', 'false')
            ->where('admission_type_id', $admissionTypeId)
            ->where('LEFT(registration_number, 4) =', $admissionYear);

        if (__session('major_count') > 0 && $majorId > 0) {
            $studentBuilder->where('first_choice_id', $majorId);
        }

        $students = $studentBuilder->get()->getResult();
        if (empty($students)) {
            return;
        }

        $this->db->transStart();
        foreach ($students as $student) {
            foreach ($details as $detail) {
                $exists = $this->db->table($this->table)
                    ->where('student_id', $student->id)
                    ->where('subject_setting_detail_id', $detail->id)
                    ->countAllResults();

                if ($exists === 0) {
                    $this->db->table($this->table)->insert([
                        'student_id' => $student->id,
                        'subject_setting_detail_id' => $detail->id,
                        'score' => 0.00,
                        'is_deleted' => 'false',
                    ]);
                }
            }
        }
        $this->db->transComplete();
    }

    /**
     * Get subject scores query or count.
     */
    public function get_subject_scores(int $admissionYearId, int $admissionTypeId, int $majorId, string $subjectType, string $returnType = 'count', int $limit = 0, int $offset = 0)
    {
        return $this->getSubjectScores($admissionYearId, $admissionTypeId, $majorId, $subjectType, $returnType, $limit, $offset);
    }

    public function getSubjectScores(int $admissionYearId, int $admissionTypeId, int $majorId, string $subjectType, string $returnType = 'count', int $limit = 0, int $offset = 0)
    {
        $helper = new M_helper();
        $admissionYear = $helper->getAdmissionYear($admissionYearId);

        $builder = $this->db->table($this->table . ' x1');
        $builder->select('
            x1.id,
            x4.registration_number,
            x4.full_name,
            x3.subject_name,
            x1.score
        ');
        $builder->join('admission_subject_setting_details x2', 'x1.subject_setting_detail_id = x2.id', 'LEFT');
        $builder->join('subjects x3', 'x2.subject_id = x3.id', 'LEFT');
        $builder->join('admission_subject_settings x5', 'x2.subject_setting_id = x5.id', 'LEFT');
        $builder->join('users x4', 'x1.student_id = x4.id', 'LEFT');

        $builder->where('x5.academic_year_id', $admissionYearId);
        $builder->where('x5.admission_type_id', $admissionTypeId);
        $builder->where('x5.subject_type', $subjectType);
        $builder->where('x4.is_prospective_student', 'true');
        $builder->where('LEFT(x4.registration_number, 4) =', $admissionYear);
        $builder->where('x1.is_deleted', 'false');
        $builder->where('x2.is_deleted', 'false');
        $builder->where('x4.is_deleted', 'false');
        $builder->where('x5.is_deleted', 'false');

        if (__session('major_count') > 0 && $majorId > 0) {
            $builder->where('x5.major_id', $majorId);
            $builder->where('x4.first_choice_id', $majorId);
        }

        $builder->orderBy('x4.registration_number', 'ASC');
        $builder->orderBy('x3.subject_name', 'ASC');

        if ($returnType === 'count') {
            return (int) $builder->countAllResults();
        }

        if ($limit > 0) {
            $builder->limit($limit, $offset);
        }

        return $builder->get();
    }

    /**
     * Save single row or batch scores.
     */
    public function save($data = null): bool
    {
        if (empty($data)) {
            return false;
        }

        // Check if multiple scores passed: [ ['id' => 1, 'score' => 80], ... ]
        if (is_array($data) && isset($data[0]) && is_array($data[0])) {
            $this->db->transStart();
            $updated = 0;
            foreach ($data as $item) {
                if (isset($item['id'])) {
                    $id = _toInteger($item['id']);
                    $score = isset($item['score']) ? (float) $item['score'] : 0.00;
                    $ok = $this->db->table($this->table)
                        ->where('id', $id)
                        ->update(['score' => $score]);
                    if ($ok) {
                        $updated++;
                    }
                }
            }
            $this->db->transComplete();
            return $this->db->transStatus() && $updated > 0;
        }

        return parent::save($data);
    }
}
