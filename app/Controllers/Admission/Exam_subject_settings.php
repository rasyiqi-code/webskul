<?php

namespace App\Controllers\Admission;

use App\Controllers\AdminController;

class Exam_subject_settings extends AdminController
{
    public function __construct()
    {
        $this->pk = 'id';
        $this->table = 'admission_subject_setting_details';
    }

    public function index()
    {
        $subject_setting_id = _segment(4);
        if (_isNaturalNumber($subject_setting_id)) {
            $helper = model('App\Models\M_helper');
            $query = $helper->rowObject($this->pk, $subject_setting_id, 'admission_subject_settings');
            if ($query) {
                $academic_year = $helper->rowObject($this->pk, $query->academic_year_id, 'academic_years');
                $admission_type = $helper->rowObject($this->pk, $query->admission_type_id, 'options');
                $data['title'] = 'Pengaturan Mata Pelajaran Ujian Tes Tulis';
                $sub_title = 'Tahun Pelajaran ' . ($academic_year ? $academic_year->academic_year : '') . ' Jalur ' . ($admission_type ? $admission_type->option_name : '');
                if (session('major_count') > 0 && _toInteger($query->major_id) > 0) {
                    $major = $helper->rowObject($this->pk, $query->major_id, 'majors');
                    if ($major) {
                        $sub_title .= ' - ' . $major->major_name;
                    }
                }
                $data['sub_title'] = $sub_title;
                $data['admission'] = $data['admission_settings'] = $data['admission_exam_schedules'] = true;
                $data['subjects_dropdown'] = json_encode(model('App\Models\M_subjects')->dropdown());
                $data['content'] = 'admission/exam_subject_settings';
                return view('backend/index', $data);
            }
        }
        return redirect()->to(site_url('admission/exam_schedules'));
    }

    public function pagination()
    {
        if ($this->request->isAJAX()) {
            $subject_setting_id = _toInteger($this->request->getPost('subject_setting_id'));
            $keyword = trim((string) $this->request->getPost('keyword'));
            $page_number = _toInteger($this->request->getPost('page_number'));
            $limit = _toInteger($this->request->getPost('per_page'));
            $offset = ($page_number * $limit);
            $model = model('App\Models\M_admission_subject_setting_details');
            $query = $model->get_where($keyword, $subject_setting_id, 'rows', $limit, $offset);
            $total_rows = $model->get_where($keyword, $subject_setting_id);
            $total_page = $limit > 0 ? ceil(_toInteger($total_rows) / _toInteger($limit)) : 1;
            $this->vars['total_page'] = _toInteger($total_page);
            $this->vars['total_rows'] = _toInteger($total_rows);
            $this->vars['rows'] = $query->getResult();
            return $this->response->setContentType('application/json')->setJSON($this->vars);
        }
    }

    public function save()
    {
        if ($this->request->isAJAX()) {
            $id = _toInteger($this->request->getPost('id'));
            if ($this->validation()) {
                $dataset = $this->dataset();
                $query = model('App\Models\M_helper')->upsert($id, $this->table, $dataset);
                $this->vars['status'] = $query ? 'success' : 'error';
                $this->vars['message'] = $query ? 'Data Anda berhasil disimpan.' : 'Terjadi kesalahan dalam menyimpan data';
            } else {
                $this->vars['status'] = 'error';
                $this->vars['message'] = $this->validation->getErrors();
            }
            return $this->response->setContentType('application/json')->setJSON($this->vars);
        }
    }

    private function dataset()
    {
        return [
            'subject_setting_id' => _toInteger($this->request->getPost('subject_setting_id')),
            'subject_id' => _toInteger($this->request->getPost('subject_id')),
        ];
    }

    private function validation()
    {
        $this->validation->setRules([
            'subject_id' => ['label' => 'Mata Pelajaran', 'rules' => 'trim|required|is_natural_no_zero'],
        ]);
        return $this->validation->withRequest($this->request)->run();
    }
}
