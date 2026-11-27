<?php

namespace App\Models;

use App\Models\BaseModel;

class M_class_meetings extends BaseModel
{
    protected $table = 'class_meetings';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'course_class_id', 'date', 'meeting_date', 'start_time', 'end_time', 'discussion', 'meeting_name', 'subject_name', 'created_by', 'updated_by', 'is_deleted'
    ];

    public function isExists(int $courseClassId, string $date): bool
    {
        return $this->db->table($this->table)
            ->where('course_class_id', $courseClassId)
            ->groupStart()
                ->where('date', $date)
                ->orWhere('meeting_date', $date)
            ->groupEnd()
            ->countAllResults() > 0;
    }

    public function insertMeeting(int $courseClassId, string $date)
    {
        return $this->db->table($this->table)->insert([
            'course_class_id' => $courseClassId,
            'date'            => $date,
            'meeting_date'    => $date,
            'start_time'      => date('H:i:s'),
            'end_time'        => date('H:i:s'),
            'created_by'      => (int)__session('user_id'),
        ]);
    }

    public function updateMeeting(array $dataset, int $courseClassId, string $date)
    {
        $dataset['updated_by'] = (int)__session('user_id');
        return $this->db->table($this->table)
            ->where('course_class_id', $courseClassId)
            ->groupStart()
                ->where('date', $date)
                ->orWhere('meeting_date', $date)
            ->groupEnd()
            ->update($dataset);
    }

    public function getClassMeetings(int $courseClassId, string $date)
    {
        $row = $this->db->table($this->table)
            ->where('course_class_id', $courseClassId)
            ->groupStart()
                ->where('date', $date)
                ->orWhere('meeting_date', $date)
            ->groupEnd()
            ->get()
            ->getRow();

        if ($row) {
            $row->date = $row->date ?: $row->meeting_date ?: $date;
            return $row;
        }

        return (object)[
            'date'       => $date,
            'start_time' => date('H:i:s'),
            'end_time'   => date('H:i:s'),
            'discussion' => '',
        ];
    }

    public function classMeetingId(int $courseClassId, string $date): int
    {
        $row = $this->db->table($this->table)
            ->select('id')
            ->where('course_class_id', $courseClassId)
            ->groupStart()
                ->where('date', $date)
                ->orWhere('meeting_date', $date)
            ->groupEnd()
            ->get()
            ->getRow();

        return $row ? (int)$row->id : 0;
    }
}
