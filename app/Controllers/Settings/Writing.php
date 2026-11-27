<?php

namespace App\Controllers\Settings;

class Writing extends \App\Controllers\AdminController
{
    protected $m_settings;
    protected $m_post_categories;

    protected $pk = 'id';
    protected $table = 'settings';

    public function __construct()
    {
        $this->m_settings = model('App\Models\M_settings');
        $this->m_post_categories = model('App\Models\M_post_categories');
    }

    public function index()
    {
        $this->vars['title'] = 'Pengaturan Menulis';
        $this->vars['settings'] = $this->vars['writing_settings'] = true;
        $this->vars['category_options'] = json_encode($this->m_post_categories->row_array());
        $this->vars['content'] = 'settings/writing';
        return view('backend/index', $this->vars);
    }

    public function pagination()
    {
        if ($this->request->isAJAX()) {
            $keyword = trim((string) $this->request->getPost('keyword'));
            $page_number = _toInteger($this->request->getPost('page_number'));
            $limit = _toInteger($this->request->getPost('per_page'));
            $offset = ($page_number * $limit);
            $query = $this->m_settings->get_where($keyword, 'writing', 'rows', $limit, $offset);
            $total_rows = $this->m_settings->get_where($keyword, 'writing');
            $total_page = $limit > 0 ? ceil(_toInteger($total_rows) / _toInteger($limit)) : 1;
            $this->vars['total_page'] = _toInteger($total_page);
            $this->vars['total_rows'] = _toInteger($total_rows);
            $this->vars['rows'] = is_array($query) || $query instanceof \CodeIgniter\Database\ResultInterface ? $query->getResult() : $query;
            return $this->response->setContentType('application/json')->setJSON($this->vars);
        }
    }

    public function save()
    {
        if ($this->request->isAJAX()) {
            $id = _toInteger($this->request->getPost('id'));
            if ($this->validation()) {
                $dataset = $this->dataset();
                $query = model('App\Models\M_helper')->updateData($id, $this->table, $dataset);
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
            'setting_value' => $this->request->getPost('setting_value')
        ];
    }

    private function validation()
    {
        $this->validation->setRules([
            'setting_value' => ['label' => 'Value', 'rules' => 'trim|required'],
        ]);
        return $this->validation->withRequest($this->request)->run();
    }
}
