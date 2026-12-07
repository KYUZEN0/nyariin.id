<?php
require_once __DIR__ . '/../core/Model.php';

class LaporanKehilangan extends Model
{
    protected string $table = 'laporan_kehilangan';
    protected string $primaryKey = 'id_lk';

    public function getByMahasiswa(int $idMahasiswa): array
    {
        return $this->where('id_mahasiswa', $idMahasiswa, 'created_at DESC');
    }

    public function getAllWithPelapor(): array
    {
        $sql = "SELECT lk.*, m.nama_lengkap AS nama_pelapor, m.nim, m.no_hp
                FROM laporan_kehilangan lk
                JOIN mahasiswa m ON lk.id_mahasiswa = m.id_mahasiswa
                ORDER BY lk.created_at DESC";
        return $this->query($sql)->fetchAll();
    }

    /** Cari kemungkinan laporan temuan yang cocok berdasarkan kategori & kemiripan lokasi */
    public function cariKemungkinanCocok(array $laporanKehilangan): array
    {
        $sql = "SELECT * FROM laporan_temuan
                WHERE kategori = :kategori
                AND status = 'belum_diklaim'
                AND (lokasi LIKE :lokasi OR :lokasi2 LIKE CONCAT('%', SUBSTRING_INDEX(lokasi, ' ', 1), '%'))
                ORDER BY created_at DESC";
        return $this->query($sql, [
            'kategori' => $laporanKehilangan['kategori'],
            'lokasi' => '%' . $laporanKehilangan['lokasi'] . '%',
            'lokasi2' => $laporanKehilangan['lokasi'],
        ])->fetchAll();
    }

    public function countByStatus(string $status): int
    {
        return $this->count('status = :s', ['s' => $status]);
    }

    /** Hitung laporan baru 7 hari terakhir vs 7 hari sebelumnya, untuk trend asli (bukan angka fiktif) */
    public function trendMingguan(): array
    {
        $iniMinggu = $this->count('created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)');
        $minggulalu = $this->count('created_at >= DATE_SUB(CURDATE(), INTERVAL 14 DAY) AND created_at < DATE_SUB(CURDATE(), INTERVAL 7 DAY)');
        return ['ini' => $iniMinggu, 'lalu' => $minggulalu];
    }
}
