<?php

namespace App\Controllers\Academic;

use App\Controllers\AdminController;

class Class_group_students extends AdminController
{
    public function __construct()
    {
        $this->pk = 'id';
        $this->table = 'class_group_students';
    }

    public function index()
    {
        return $this->create();
    }

    public function create()
    {
        $data['title'] = 'Rombongan Belajar';
        $data['academic'] = $data['academic_references'] = $data['class_group_students'] = true;
        $data['academic_year_dropdown'] = model('App\Models\M_academic_years')->dropdown();
        $data['class_group_dropdown'] = model('App\Models\M_class_groups')->dropdown();
        $data['content'] = 'academic/set_class_group_students';
        return view('backend/index', $data);
    }

    public function get_students()
    {
        if ($this->request->isAJAX()) {
            $academic_year_id = _toInteger($this->request->getPost('academic_year_id'));
            $class_group_id = $this->request->getPost('class_group_id');
            $rows = model('App\Models\M_class_group_students')->getStudents($academic_year_id, $class_group_id);
            return $this->response->setContentType('application/json')->setJSON(['rows' => $rows]);
        }
    }

    public function set_class_group_students()
    {
        if ($this->request->isAJAX()) {
            $student_ids = array_filter(explode(',', (string) $this->request->getPost('student_ids')));
            $academic_year_id = _toInteger($this->request->getPost('academic_year_id'));
            $class_group_id = _toInteger($this->request->getPost('class_group_id'));
            $query = model('App\Models\M_class_group_students')->setClassGroupStudents($student_ids, $academic_year_id, $class_group_id);
            $this->vars['status'] = $query ? 'success' : 'error';
            $this->vars['message'] = $query ? 'Data berhasil disimpan.' : 'Terjadi kesalahan dalam menyimpan data.';
            return $this->response->setContentType('application/json')->setJSON($this->vars);
        }
    }

    public function delete_permanently()
    {
        if ($this->request->isAJAX()) {
            $student_ids = array_filter(explode(',', (string) $this->request->getPost('student_ids')));
            $academic_year_id = _toInteger($this->request->getPost('academic_year_id'));
            $class_group_id = _toInteger($this->request->getPost('class_group_id'));
            $query = model('App\Models\M_class_group_students')->deletePermanently($student_ids, $academic_year_id, $class_group_id);
            $this->vars['status'] = $query ? 'success' : 'error';
            $this->vars['message'] = $query ? 'Data berhasil dihapus.' : 'Terjadi kesalahan dalam menghapus data.';
            return $this->response->setContentType('application/json')->setJSON($this->vars);
        }
    }

    public function set_as_alumni()
    {
        if ($this->request->isAJAX()) {
            $student_ids = array_filter(explode(',', (string) $this->request->getPost('student_ids')));
            $end_date = trim((string) $this->request->getPost('end_date'));
            if (!empty($student_ids)) {
                $studentStatusId = get_option_id('student_status', 'lulus');
                $db = db_connect();
                $updateData = [
                    'is_alumni' => 'true',
                    'is_student' => 'false',
                    'end_date' => $end_date ? ($end_date . '-06-30') : date('Y-m-d')
                ];
                if (_isNaturalNumber($studentStatusId)) {
                    $updateData['student_status_id'] = $studentStatusId;
                }
                $query = $db->table('users')->whereIn('id', $student_ids)->update($updateData);
                $this->vars['status'] = $query ? 'success' : 'error';
                $this->vars['message'] = $query ? 'Data berhasil diatur sebagai alumni.' : 'Terjadi kesalahan dalam memperbarui data.';
            } else {
                $this->vars['status'] = 'error';
                $this->vars['message'] = 'Tidak ada peserta didik yang dipilih.';
            }
            return $this->response->setContentType('application/json')->setJSON($this->vars);
        }
    }
}
