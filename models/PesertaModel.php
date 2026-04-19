<?php

class PesertaModel extends Model {

    private $table = "peserta";

    /* ==============================
       GET ALL PESERTA + STATUS DINAMIS
    ============================== */
    public function getAll()
    {
        $sql = "
            SELECT 
                p.id_peserta,
                p.jabatan_sekarang,
                u.nama,
                u.email,
                u.nik,
                CASE 
                    WHEN h.id_peserta IS NOT NULL 
                    THEN 'Sudah Ujian'
                    ELSE 'Belum Ujian'
                END AS status
            FROM peserta p
            JOIN users u ON p.id_user = u.id_user
            LEFT JOIN (
                SELECT DISTINCT id_peserta 
                FROM hasil_disc
            ) h ON p.id_peserta = h.id_peserta
            ORDER BY p.id_peserta DESC
        ";

        $result = $this->db->query($sql);

        if(!$result){
            die("Query Error getAll Peserta: " . $this->db->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /* ==============================
       GET BY ID
    ============================== */
    public function getById($id)
    {
        $stmt = $this->db->prepare("
            SELECT p.id_peserta, p.id_user, p.jabatan_sekarang, u.nama, u.email
            FROM peserta p
            JOIN users u ON p.id_user = u.id_user
            WHERE p.id_peserta = ?
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    /* ==============================
       INSERT PESERTA (FINAL)
    ============================== */
    public function insert($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO peserta (id_user, jabatan_sekarang)
            VALUES (?, ?)
        ");

        $stmt->bind_param(
            "is",
            $data['id_user'],
            $data['jabatan_sekarang']
        );

        return $stmt->execute();
    }

    /* ==============================
       UPDATE PESERTA
    ============================== */
    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE peserta
            SET jabatan_sekarang = ?
            WHERE id_peserta = ?
        ");

        $stmt->bind_param(
            "si",
            $data['jabatan_sekarang'],
            $id
        );

        return $stmt->execute();
    }

    /* ==============================
       DELETE PESERTA
    ============================== */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM peserta WHERE id_peserta = ?");
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    /* ==============================
       COUNT TOTAL PESERTA
    ============================== */
    public function countAll()
    {
        $result = $this->db->query("SELECT COUNT(*) as total FROM peserta");
        return $result->fetch_assoc()['total'];
    }

    /* ==============================
       DROPDOWN USER ROLE PESERTA
    ============================== */
    public function getAvailableUsers()
    {
        $sql = "
            SELECT u.id_user, u.nama, u.email, u.nik
            FROM users u
            LEFT JOIN peserta p ON u.id_user = p.id_user
            WHERE u.role = 'peserta'
            AND p.id_user IS NULL
            ORDER BY u.nama ASC
        ";

        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

        public function getByUserId($id_user)
        {
            $stmt = $this->db->prepare("SELECT * FROM peserta WHERE id_user = ?");
            $stmt->bind_param("i", $id_user);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc();
        }

        public function deleteByUserId($id_user)
        {
            $stmt = $this->db->prepare("DELETE FROM peserta WHERE id_user = ?");
            $stmt->bind_param("i", $id_user);
            return $stmt->execute();
        }


        public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO peserta (id_user, jabatan_sekarang)
            VALUES (?, ?)
        ");

        $stmt->bind_param(
            "is",
            $data['id_user'],
            $data['jabatan_sekarang']
        );

        return $stmt->execute();
    }

    public function __construct()
    {
        global $conn;
        $this->db = $conn;
    }


}