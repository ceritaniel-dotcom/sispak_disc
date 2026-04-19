<?php

class JadwalModel extends Model {

    private $table = "jadwal_ujian";

    // Ambil semua jadwal
    public function getAll() {
        $sql = "SELECT ju.*, u.nama as nama_hr
                FROM $this->table ju
                LEFT JOIN users u ON ju.dibuat_oleh = u.id_user
                ORDER BY ju.tanggal DESC";

        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Ambil jadwal berdasarkan HR login
    public function getByHR($id_user) {
        $stmt = $this->db->prepare("
            SELECT * FROM $this->table
            WHERE dibuat_oleh = ?
            ORDER BY tanggal DESC
        ");
        $stmt->bind_param("i", $id_user);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Insert jadwal baru
    public function insert($data) {

        $stmt = $this->db->prepare("
            INSERT INTO jadwal_ujian
            (nama_jadwal, tanggal, jam_mulai, jam_selesai, lokasi, status, dibuat_oleh)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssssssi",
            $data['nama_jadwal'],
            $data['tanggal'],
            $data['jam_mulai'],
            $data['jam_selesai'],
            $data['lokasi'],
            $data['status'],
            $data['dibuat_oleh']
        );

        return $stmt->execute();
    }

    // Hapus jadwal
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM $this->table WHERE id_jadwal=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function insertGetId($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO jadwal_ujian
            (nama_jadwal, tanggal, jam_mulai, jam_selesai, lokasi, status, dibuat_oleh)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssssssi",
            $data['nama_jadwal'],
            $data['tanggal'],
            $data['jam_mulai'],
            $data['jam_selesai'],
            $data['lokasi'],
            $data['status'],
            $data['dibuat_oleh']
        );

        $stmt->execute();
        return $this->db->insert_id;
    }


    public function getById($id)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM jadwal_ujian WHERE id_jadwal = ?
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE jadwal_ujian 
            SET nama_jadwal=?, tanggal=?, jam_mulai=?, jam_selesai=?, lokasi=?, status=?
            WHERE id_jadwal=?
        ");

        $stmt->bind_param(
            "ssssssi",
            $data['nama_jadwal'],
            $data['tanggal'],
            $data['jam_mulai'],
            $data['jam_selesai'],
            $data['lokasi'],
            $data['status'],
            $id
        );

        return $stmt->execute();
    }

public function getJadwalAktifByPeserta($id_peserta)
{
    $stmt = $this->db->prepare("
        SELECT j.*
        FROM peserta_jadwal pj
        JOIN jadwal_ujian j ON pj.id_jadwal = j.id_jadwal
        WHERE pj.id_peserta = ?
        AND CONCAT(j.tanggal,' ',j.jam_selesai) >= NOW()
        ORDER BY j.tanggal ASC, j.jam_mulai ASC
        LIMIT 1
    ");

    $stmt->bind_param("i", $id_peserta);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
}

    public function getStatusOtomatis($jadwal)
    {
        $now = time();

        $mulai   = strtotime($jadwal['tanggal'].' '.$jadwal['jam_mulai']);
        $selesai = strtotime($jadwal['tanggal'].' '.$jadwal['jam_selesai']);

        if ($now < $mulai) {
            return "Belum Ujian";
        }

        if ($now >= $mulai && $now <= $selesai) {
            return "Sedang Ujian";
        }

        return "Terlaksana";
    }


    public function getActive()
    {
        $stmt = $this->db->prepare("
            SELECT * FROM jadwal_ujian
            WHERE status = 'Sedang Ujian'
            ORDER BY id_jadwal DESC
            LIMIT 1
        ");
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // ===============================
    // LAPORAN PESERTA PER JADWAL
    // ===============================
    public function getLaporanPesertaPerJadwal()
    {
        $sql = "
            SELECT 
                ju.id_jadwal,
                ju.nama_jadwal,
                ju.tanggal,
                ju.jam_mulai,
                ju.jam_selesai,
                ju.lokasi,
                ju.status AS status_jadwal,

                u.nama,
                u.email,
                u.nik,

                pj.status AS status_ujian,
                pj.waktu_mulai

            FROM peserta_jadwal pj
            JOIN jadwal_ujian ju ON pj.id_jadwal = ju.id_jadwal
            JOIN peserta p ON pj.id_peserta = p.id_peserta
            JOIN users u ON p.id_user = u.id_user
            ORDER BY ju.tanggal ASC, ju.jam_mulai ASC
        ";

        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ===============================
    // LAPORAN GELombang UJIAN
    // ===============================
    public function getLaporanGelombang()
    {
        $sql = "
            SELECT 
                ju.nama_jadwal,
                ju.tanggal,
                ju.jam_mulai,
                ju.jam_selesai,
                ju.lokasi,
                ju.status,
                u.nama AS nama_hr
            FROM jadwal_ujian ju
            LEFT JOIN users u ON ju.dibuat_oleh = u.id_user
            ORDER BY ju.tanggal ASC, ju.jam_mulai ASC
        ";

        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }


    public function updateStatus($id_jadwal, $status)
    {
        $stmt = $this->db->prepare("
            UPDATE jadwal_ujian
            SET status = ?
            WHERE id_jadwal = ?
        ");

        $stmt->bind_param("si", $status, $id_jadwal);
        return $stmt->execute();
    }
}
