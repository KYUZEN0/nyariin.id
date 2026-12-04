<?php
require_once __DIR__ . '/../core/Model.php';

class Klaim extends Model
{
    protected string $table = 'klaim';
    protected string $primaryKey = 'id_klaim';

    public function getByMahasiswa(int $idMahasiswa): array
    {
        $sql = "SELECT k.*, lt.nama_barang, lt.foto FROM klaim k
                JOIN laporan_temuan lt ON k.id_lt = lt.id_lt
                WHERE k.id_mahasiswa = :id ORDER BY k.created_at DESC";
        return $this->query($sql, ['id' => $idMahasiswa])->fetchAll();
    }

    public function getAllWithDetail(): array
    {
        $sql = "SELECT k.*, lt.nama_barang, lt.foto AS foto_barang, lt.lokasi, lt.status AS status_barang,
                    m.nama_lengkap AS nama_pengklaim, m.nim
                FROM klaim k
                JOIN laporan_temuan lt ON k.id_lt = lt.id_lt
                JOIN mahasiswa m ON k.id_mahasiswa = m.id_mahasiswa
                ORDER BY k.created_at DESC";
        return $this->query($sql)->fetchAll();
    }

    public function adaKlaimAktif(int $idLt): bool
    {
        return $this->count('id_lt = :id AND status = :s', ['id' => $idLt, 's' => 'menunggu']) > 0;
    }

    public function countMenunggu(): int
    {
        return $this->count('status = :s', ['s' => 'menunggu']);
    }

    public function countByStatus(string $status): int
    {
        return $this->count('status = :s', ['s' => $status]);
    }
}
