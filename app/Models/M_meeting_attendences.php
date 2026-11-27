<?php

namespace App\Models;

use App\Models\BaseModel;

class M_meeting_attendences extends BaseModel
{
    protected $table = 'meeting_attendences';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'class_meeting_id', 'student_id', 'presence', 'notes', 'created_by', 'updated_by', 'is_deleted'
    ];

    public function getMeetingAttendences(int $classMeetingId)
    {
        return $this->db->table($this->table . ' x1')
            ->select('x1.id, x2.nis, x2.full_name, x1.presence, x1.notes')
            ->join('users x2', 'x1.student_id = x2.id', 'LEFT')
            ->where('x1.class_meeting_id', $classMeetingId)
            ->where('x1.is_deleted', 'false')
            ->orderBy('x2.full_name', 'ASC')
            ->get()
            ->getResult();
    }

    public function insertAttendances(int $classMeetingId, int $academicYearId, int $classGroupId)
    {
        if ($classMeetingId <= 0) return false;

        $students = $this->db->table('class_group_students x1')
            ->select('x1.student_id')
            ->join('class_group_settings x2', 'x1.class_group_setting_id = x2.id', 'LEFT')
            ->where('x2.academic_year_id', $academicYearId)
            ->where('x2.class_group_id', $classGroupId)
            ->where('x1.is_deleted', 'false')
            ->get()
            ->getResult();

        foreach ($students as $s) {
            $exists = $this->db->table($this->table)
                ->where('class_meeting_id', $classMeetingId)
                ->where('student_id', $s->student_id)
                ->countAllResults();

            if ($exists === 0) {
                $this->db->table($this->table)->insert([
                    'class_meeting_id' => $classMeetingId,
                    'student_id'       => $s->student_id,
                    'presence'         => 'present',
                    'created_by'       => (int)__session('user_id'),
                ]);
            }
        }
        return true;
    }

    public function updateAttendances(array $attendances): int
    {
        $count = 0;
        foreach ($attendances as $row) {
            if (isset($row['id']) && isset($row['presence'])) {
                $this->db->table($this->table)
                    ->where('id', _toInteger($row['id']))
                    ->update([
                        'presence'   => $row['presence'],
                        'updated_by' => (int)__session('user_id'),
                    ]);
                $count++;
            }
        }
        return $count;
    }

    public function studentPresenceReport(string $keyword = '', string $returnType = 'count', int $limit = 0, int $offset = 0)
    {
        $studentId = (int)__session('user_id');
        $builder = $this->db->table($this->table . ' x1');
        $builder->select("
            x1.id,
            COALESCE(x2.date, x2.meeting_date) AS meeting_date,
            x2.start_time,
            x2.end_time,
            x4.subject_name,
            x1.presence,
            x1.notes,
            x1.is_deleted
        ");
        $builder->join('class_meetings x2', 'x1.class_meeting_id = x2.id', 'LEFT');
        $builder->join('course_classes x3', 'x2.course_class_id = x3.id', 'LEFT');
        $builder->join('subjects x4', 'x3.subject_id = x4.id', 'LEFT');
        $builder->where('x1.student_id', $studentId);
        $builder->where('x1.is_deleted', 'false');

        if (!empty($keyword)) {
            $builder->groupStart();
            $builder->like('x4.subject_name', $keyword);
            $builder->orLike('x1.presence', $keyword);
            $builder->groupEnd();
        }

        $builder->orderBy('x2.meeting_date', 'DESC');

        if ($returnType === 'count') {
            return $builder->countAllResults();
        }
        if ($limit > 0) {
            $builder->limit($limit, $offset);
        }
        return $builder->get();
    }

    public function getDailyAttendanceReport(int $academicYearId, string $semester, int $classGroupId, string $startDate, string $endDate)
    {
        return $this->db->table($this->table . ' x1')
            ->select("
                x4.id AS student_id,
                x4.nis,
                x4.full_name,
                COALESCE(x2.date, x2.meeting_date) AS date,
                x1.presence
            ")
            ->join('class_meetings x2', 'x1.class_meeting_id = x2.id', 'LEFT')
            ->join('course_classes x3', 'x2.course_class_id = x3.id', 'LEFT')
            ->join('users x4', 'x1.student_id = x4.id', 'LEFT')
            ->where('x3.academic_year_id', $academicYearId)
            ->where('x3.semester', $semester)
            ->where('x3.class_group_id', $classGroupId)
            ->where('COALESCE(x2.date, x2.meeting_date) >=', $startDate)
            ->where('COALESCE(x2.date, x2.meeting_date) <=', $endDate)
            ->where('x1.is_deleted', 'false')
            ->orderBy('x4.full_name', 'ASC')
            ->get()
            ->getResult();
    }

    public function getSemesterAttendanceReport(int $academicYearId, string $semester, int $classGroupId)
    {
        return $this->db->table($this->table . ' x1')
            ->select("
                x4.id AS student_id,
                x4.nis,
                x4.full_name,
                IF(x4.gender = 'M', 'L', 'P') AS gender,
                CASE
                    WHEN x1.presence IN ('present', 'H') THEN 'H'
                    WHEN x1.presence IN ('sick', 'S') THEN 'S'
                    WHEN x1.presence IN ('permit', 'I') THEN 'I'
                    WHEN x1.presence IN ('absent', 'A') THEN 'A'
                    ELSE 'NA'
                END AS presence
            ")
            ->join('class_meetings x2', 'x1.class_meeting_id = x2.id', 'LEFT')
            ->join('course_classes x3', 'x2.course_class_id = x3.id', 'LEFT')
            ->join('users x4', 'x1.student_id = x4.id', 'LEFT')
            ->where('x3.academic_year_id', $academicYearId)
            ->where('x3.semester', $semester)
            ->where('x3.class_group_id', $classGroupId)
            ->where('x1.is_deleted', 'false')
            ->where('x2.is_deleted', 'false')
            ->orderBy('x4.full_name', 'ASC')
            ->get()
            ->getResult();
    }

    public function get_meeting_attendance_summary_report(int $courseClassId, string $startDate, string $endDate)
    {
        return $this->db->table('class_meetings x1')
            ->select("
                x1.id,
                COALESCE(x1.date, x1.meeting_date) AS date,
                x1.start_time,
                x1.end_time,
                x1.discussion,
                COUNT(CASE WHEN x2.presence IN ('present', 'H') THEN 1 END) AS H,
                COUNT(CASE WHEN x2.presence IN ('sick', 'S') THEN 1 END) AS S,
                COUNT(CASE WHEN x2.presence IN ('permit', 'I') THEN 1 END) AS I,
                COUNT(CASE WHEN x2.presence IN ('absent', 'A') THEN 1 END) AS A,
                COUNT(x2.id) AS total
            ")
            ->join('meeting_attendences x2', 'x1.id = x2.class_meeting_id AND x2.is_deleted = "false"', 'LEFT')
            ->where('x1.course_class_id', $courseClassId)
            ->where('COALESCE(x1.date, x1.meeting_date) >=', $startDate)
            ->where('COALESCE(x1.date, x1.meeting_date) <=', $endDate)
            ->where('x1.is_deleted', 'false')
            ->groupBy('x1.id')
            ->orderBy('COALESCE(x1.date, x1.meeting_date)', 'ASC')
            ->get()
            ->getResult();
    }

    public function get_meeting_attendance_detail_report(int $courseClassId, string $startDate, string $endDate)
    {
        return $this->db->table($this->table . ' x1')
            ->select("
                x3.nis,
                x3.full_name,
                COALESCE(x2.date, x2.meeting_date) AS date,
                CASE
                    WHEN x1.presence IN ('present', 'H') THEN 'H'
                    WHEN x1.presence IN ('sick', 'S') THEN 'S'
                    WHEN x1.presence IN ('permit', 'I') THEN 'I'
                    WHEN x1.presence IN ('absent', 'A') THEN 'A'
                    ELSE 'NA'
                END AS presence
            ")
            ->join('class_meetings x2', 'x1.class_meeting_id = x2.id', 'LEFT')
            ->join('users x3', 'x1.student_id = x3.id', 'LEFT')
            ->where('x2.course_class_id', $courseClassId)
            ->where('COALESCE(x2.date, x2.meeting_date) >=', $startDate)
            ->where('COALESCE(x2.date, x2.meeting_date) <=', $endDate)
            ->where('x1.is_deleted', 'false')
            ->where('x2.is_deleted', 'false')
            ->orderBy('x3.full_name', 'ASC')
            ->get()
            ->getResult();
    }
}
