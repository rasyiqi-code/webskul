<?php

namespace App\Models;

use App\Models\BaseModel;

/**
 * Model Helper
 * Menyediakan operasi CRUD generik yang dapat dipakai oleh semua controller.
 * Method insert() CI4 Model sengaja tidak di-override; gunakan insertData() untuk
 * menghindari konflik dengan signature parent::insert().
 */
class M_helper extends BaseModel
{
    protected $table      = '';
    protected $primaryKey = 'id';

    /**
     * Insert data baru dengan pencatatan created_by.
     * Menggunakan nama insertData() (bukan insert()) agar tidak konflik
     * dengan method parent CodeIgniter\Model::insert().
     */
    public function insertData(string $table, array $dataset): bool
    {
        $db = db_connect();
        if ($db->fieldExists('created_by', $table) && !isset($dataset['created_by'])) {
            $dataset['created_by'] = session('user_id');
        }
        $db->transStart();
        $db->table($table)->insert($dataset);
        $db->transComplete();

        return $db->transStatus();
    }

    /**
     * Update data berdasarkan ID dengan pencatatan updated_by.
     */
    public function updateData(int $id, string $table, array $dataset): bool
    {
        $db = db_connect();
        if ($db->fieldExists('updated_by', $table) && !isset($dataset['updated_by'])) {
            $dataset['updated_by'] = session('user_id');
        }
        $db->transStart();
        $db->table($table)->where('id', $id)->update($dataset);
        $db->transComplete();

        return $db->transStatus();
    }

    /**
     * Insert atau Update berdasarkan ID (jika ID valid = update, jika tidak = insert).
     */
    public function upsert(int $id, string $table, array $dataset): bool
    {
        $db = db_connect();
        $field = _isNaturalNumber($id) ? 'updated_by' : 'created_by';
        if ($db->fieldExists($field, $table) && !isset($dataset[$field])) {
            $dataset[$field] = session('user_id');
        }
        $db->transStart();

        if (_isNaturalNumber($id)) {
            $db->table($table)->where('id', $id)->update($dataset);
        } else {
            $db->table($table)->insert($dataset);
        }
        $db->transComplete();

        return $db->transStatus();
    }

    /**
     * Hapus permanen berdasarkan key-value.
     */
    public function deletePermanently(string $key, array $value, string $table): bool
    {
        $db = db_connect();
        $db->transStart();
        $db->table($table)->whereIn($key, $value)->delete();
        $db->transComplete();

        return $db->transStatus();
    }

    /**
     * Hapus data berdasarkan primary key id.
     */
    public function deleteData(int $id, string $table): bool
    {
        return $this->deletePermanently('id', [$id], $table);
    }

    /**
     * Soft delete — set is_deleted ke 'true'.
     */
    public function softDelete(array $ids, string $table): bool
    {
        $db = db_connect();
        $update = ['is_deleted' => 'true'];
        if ($db->fieldExists('deleted_by', $table)) {
            $update['deleted_by'] = session('user_id');
        }
        if ($db->fieldExists('deleted_at', $table)) {
            $update['deleted_at'] = date('Y-m-d H:i:s');
        }
        $db->transStart();
        $db->table($table)->whereIn('id', $ids)->update($update);
        $db->transComplete();

        return $db->transStatus();
    }

    /**
     * Truncate (kosongkan) tabel.
     */
    public function truncateTable(string $table): bool
    {
        $db = db_connect();
        $db->transStart();
        $db->table($table)->truncate();
        $db->transComplete();

        return $db->transStatus();
    }

    /**
     * Restore data — set is_deleted ke 'false'.
     */
    public function restore(array $ids, string $table): bool
    {
        $db = db_connect();
        $update = ['is_deleted' => 'false'];
        if ($db->fieldExists('restored_by', $table)) {
            $update['restored_by'] = session('user_id');
        }
        if ($db->fieldExists('restored_at', $table)) {
            $update['restored_at'] = date('Y-m-d H:i:s');
        }
        $db->transStart();
        $db->table($table)->whereIn('id', $ids)->update($update);
        $db->transComplete();

        return $db->transStatus();
    }

    /**
     * Cek apakah nilai ada di tabel.
     */
    public function isExists(string $key, string $value, string $table): bool
    {
        $db    = db_connect();
        $count = $db->table($table)->where($key, $value)->countAllResults();

        return $count > 0;
    }

    /**
     * Ambil satu baris data sebagai object.
     */
    public function rowObject(string $key, $value, string $table): ?object
    {
        $db = db_connect();

        return $db->table($table)->where($key, $value)->get()->getRow();
    }

    /**
     * Hapus sesi yang sudah expired dan catatan login attempts lama.
     */
    public function clearExpiredSession(): void
    {
        $db = db_connect();
        $db->query("DELETE FROM `_sessions` WHERE DATE_FORMAT(FROM_UNIXTIME(timestamp), '%Y-%m-%d') < CURRENT_DATE");
        $db->query("DELETE FROM `login_attempts` WHERE DATE_FORMAT(created_at, '%Y-%m-%d') < CURRENT_DATE");
    }

    /**
     * Dapatkan tahun akademik berdasarkan ID.
     */
    public function getAdmissionYear(int $admission_year_id): string
    {
        $admission_year = date('Y');
        $db             = db_connect();
        $query          = $db->table('academic_years')
            ->select('academic_year')
            ->where('id', $admission_year_id)
            ->get()
            ->getRow();

        if ($query) {
            $admission_year = substr($query->academic_year, 0, 4);
        }

        return $admission_year;
    }
}
