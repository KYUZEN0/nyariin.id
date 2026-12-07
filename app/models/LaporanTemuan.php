<?php
require_once __DIR__ . '/../core/Model.php';

class LaporanTemuan extends Model
{
    protected string $table = 'laporan_temuan';
    protected string $primaryKey = 'id_lt';

    public function getByMahasiswa(int $idMahasiswa): array
    {
        return $this->where('id_mahasiswa', $idMahasiswa, 'created_at DESC');
    }

    public function getAllWithPelapor(): array
    {
        $sql = "SELECT lt.*,
                    COALESCE(m.nama_lengkap, a.nama_lengkap) AS nama_pelapor,
                    CASE WHEN lt.id_admin IS NOT NULL THEN 'Admin/Satpam' ELSE 'Mahasiswa' END AS jenis_pelapor
                FROM laporan_temuan lt
                LEFT JOIN mahasiswa m ON lt.id_mahasiswa = m.id_mahasiswa
                LEFT JOIN admin a ON lt.id_admin = a.id_admin
                ORDER BY lt.created_at DESC";
        return $this->query($sql)->fetchAll();
    }

    public function getBelumDiklaim(): array
    {
        return $this->where('status', 'belum_diklaim', 'created_at DESC');
    }

    public function countByStatus(string $status): int
    {
        return $this->count('status = :s', ['s' => $status]);
    }

    public function trendMingguan(): array
    {
        $iniMinggu = $this->count('created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)');
        $minggulalu = $this->count('created_at >= DATE_SUB(CURDATE(), INTERVAL 14 DAY) AND created_at < DATE_SUB(CURDATE(), INTERVAL 7 DAY)');
        return ['ini' => $iniMinggu, 'lalu' => $minggulalu];
    }
}
