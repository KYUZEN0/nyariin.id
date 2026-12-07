<?php
require_once __DIR__ . '/../core/Model.php';

class Mahasiswa extends Model
{
    protected string $table = 'mahasiswa';
    protected string $primaryKey = 'id_mahasiswa';

    public function findByNim(string $nim)
    {
        return $this->findBy('nim', $nim);
    }

    public function cariAkun(string $keyword = '', string $status = ''): array
    {
        $sql = "SELECT * FROM {$this->table}";
        $where = [];
        $params = [];

        if ($keyword !== '') {
            $where[] = '(nim LIKE :q_nim OR nama_lengkap LIKE :q_nama OR email LIKE :q_email)';
            $like = '%' . $keyword . '%';
            $params['q_nim'] = $like;
            $params['q_nama'] = $like;
            $params['q_email'] = $like;
        }
        if ($status !== '') {
            $where[] = 'status = :status';
            $params['status'] = $status;
        }
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY created_at DESC, id_mahasiswa DESC';

        return $this->query($sql, $params)->fetchAll();
    }

    public function countByStatus(string $status): int
    {
        return $this->count('status = :status', ['status' => $status]);
    }
}
