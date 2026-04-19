<?php

class HasilModel extends Model
{
    protected $table = 'hasil_disc';

    /* ======================================================
       AMBIL SEMUA DATA HASIL + DATA PESERTA + JADWAL
    =======================================================*/
    public function getAllWithPeserta()
    {
        $sql = "
            SELECT 
                h.*,
                u.nama,
                u.email,
                p.jabatan_sekarang,
                j.nama_jadwal,
                j.tanggal
            FROM hasil_disc h
            JOIN peserta p ON h.id_peserta = p.id_peserta
            JOIN users u ON p.id_user = u.id_user
            LEFT JOIN jadwal_ujian j ON h.id_jadwal = j.id_jadwal
            ORDER BY h.id_hasil DESC
        ";

        $result = $this->db->query($sql);

        if(!$result){
            die("Query Error getAllWithPeserta(): " . $this->db->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /* ======================================================
       DETAIL HASIL BERDASARKAN ID
    =======================================================*/
    public function getById($id)
    {
        $id = (int) $id;

        $query = "
            SELECT 
                h.*,
                u.nama,
                u.email,
                p.jabatan_sekarang,
                j.nama_jadwal,
                j.tanggal
            FROM hasil_disc h
            JOIN peserta p ON h.id_peserta = p.id_peserta
            JOIN users u ON p.id_user = u.id_user
            LEFT JOIN jadwal_ujian j ON h.id_jadwal = j.id_jadwal
            WHERE h.id_hasil = $id
            LIMIT 1
        ";

        $result = $this->db->query($query);

        if (!$result) {
            die("Query Error getById(): " . $this->db->error);
        }

        return $result->fetch_assoc();
    }

    /* ======================================================
       HITUNG JUMLAH PESERTA YANG SUDAH UJIAN
    =======================================================*/
    public function countSudahUjian()
    {
        $query = "SELECT COUNT(DISTINCT id_peserta) as total FROM hasil_disc";
        $result = $this->db->query($query);
        $row = $result->fetch_assoc();

        return $row['total'] ?? 0;
    }

    /* ======================================================
       AMBIL HASIL TERAKHIR BERDASARKAN PESERTA
    =======================================================*/
    public function getByPeserta($id_peserta)
    {
        $id_peserta = (int) $id_peserta;

        $query = "
            SELECT *
            FROM hasil_disc
            WHERE id_peserta = $id_peserta
            ORDER BY id_hasil DESC
            LIMIT 1
        ";

        $result = $this->db->query($query);
        return $result->fetch_assoc();
    }

    /* ======================================================
       INSERT HASIL DISC (VERSI FINAL SISTEM PAKAR)
    =======================================================*/
        public function simpanHasil(
            $id_peserta,
            $id_jadwal,
            $d,
            $i,
            $s,
            $c,
            $most_d,
            $most_i,
            $most_s,
            $most_c,
            $least_d,
            $least_i,
            $least_s,
            $least_c,
            $posisi,
            $nilai,
            $tipe
        ) 
    {

    $stmt = $this->db->prepare("
        INSERT INTO hasil_disc
        (
            id_peserta,
            id_jadwal,
            skor_d,
            skor_i,
            skor_s,
            skor_c,
            most_d,
            most_i,
            most_s,
            most_c,
            least_d,
            least_i,
            least_s,
            least_c,
            rekomendasi_posisi,
            nilai_akhir,
            tipe_kepribadian,
            tanggal_hasil
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    $stmt->bind_param(
        "iiiiiiiiiiiisss",
        $id_peserta,
        $id_jadwal,
        $d,
        $i,
        $s,
        $c,
        $most_d,
        $most_i,
        $most_s,
        $most_c,
        $least_d,
        $least_i,
        $least_s,
        $least_c,
        $posisi,
        $nilai,
        $tipe
    );

    return $stmt->execute();
}

    /* ======================================================
       UPDATE HASIL
    =======================================================*/
    public function update($id, $data)
    {
        $id = (int) $id;

        $query = "
            UPDATE hasil_disc SET
                skor_d = '{$data['skor_d']}',
                skor_i = '{$data['skor_i']}',
                skor_s = '{$data['skor_s']}',
                skor_c = '{$data['skor_c']}',
                rekomendasi_posisi = '{$data['rekomendasi_posisi']}',
                nilai_akhir = '{$data['nilai_akhir']}',
                tipe_kepribadian = '{$data['tipe_kepribadian']}'
            WHERE id_hasil = $id
        ";

        return $this->db->query($query);
    }

    /* ======================================================
       HAPUS HASIL
    =======================================================*/
    public function delete($id)
    {
        $id = (int) $id;
        $query = "DELETE FROM hasil_disc WHERE id_hasil = $id";
        return $this->db->query($query);
    }

    /* ======================================================
       TOTAL SEMUA HASIL
    =======================================================*/
    public function countAll()
    {
        $query = "SELECT COUNT(*) as total FROM hasil_disc";
        $result = $this->db->query($query);
        $row = $result->fetch_assoc();

        return $row['total'] ?? 0;
    }

    /* ======================================================
       DISTRIBUSI TOTAL SKOR DISC
    =======================================================*/
    public function getDistribusiLevel()
    {
        $query = "
            SELECT 
                SUM(skor_d) as total_d,
                SUM(skor_i) as total_i,
                SUM(skor_s) as total_s,
                SUM(skor_c) as total_c
            FROM hasil_disc
        ";

        $result = $this->db->query($query);
        return $result->fetch_assoc();
    }

    /* ======================================================
       DISTRIBUSI REKOMENDASI POSISI
    =======================================================*/
    public function getDistribusiPosisi()
    {
        $query = "
            SELECT rekomendasi_posisi as posisi, COUNT(*) as total
            FROM hasil_disc
            GROUP BY rekomendasi_posisi
        ";

        $result = $this->db->query($query);

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }

        public function getFiltered($tanggal_mulai = null, $tanggal_selesai = null, $jabatan = null)
    {
        $sql = "
            SELECT 
                h.*,
                u.nama,
                u.email,
                p.jabatan_sekarang
            FROM hasil_disc h
            JOIN peserta p ON h.id_peserta = p.id_peserta
            JOIN users u ON p.id_user = u.id_user
            WHERE 1=1
        ";

        if ($tanggal_mulai && $tanggal_selesai) {
            $sql .= " AND DATE(h.tanggal_hasil) BETWEEN '$tanggal_mulai' AND '$tanggal_selesai'";
        }

        if ($jabatan) {
            $sql .= " AND p.jabatan_sekarang = '$jabatan'";
        }

        $sql .= " ORDER BY h.tanggal_hasil DESC";

        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

  public function cekHasilByPeserta($id_peserta)
{
    $stmt = $this->db->prepare("SELECT id_hasil FROM hasil_disc WHERE id_peserta = ? LIMIT 1");
    $stmt->bind_param("i", $id_peserta);
    $stmt->execute();
    $result = $stmt->get_result();

    return $result->num_rows > 0;
}



}