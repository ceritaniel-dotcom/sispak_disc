<?php

class SoalModel extends Model
{
    protected $table = 'soal_disc';

    /* =========================================
       AMBIL SEMUA SOAL (URUT BERDASARKAN NOMOR)
    ==========================================*/
    public function getAll()
    {
        $query = "SELECT * FROM soal_disc ORDER BY nomor ASC, id_soal ASC";
        $result = $this->db->query($query);

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }

    /* =========================================
       AMBIL SOAL BERDASARKAN NOMOR
    ==========================================*/
    public function getByNomor($nomor)
    {
        $nomor = (int) $nomor;

        $stmt = $this->db->prepare("
            SELECT * FROM soal_disc
            WHERE nomor = ?
            ORDER BY id_soal ASC
        ");

        $stmt->bind_param("i", $nomor);
        $stmt->execute();

        $result = $stmt->get_result();

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }

    /* =========================================
       AMBIL 1 SOAL BERDASARKAN ID
    ==========================================*/
    public function getById($id)
    {
        $id = (int)$id;
        $query = "SELECT * FROM soal_disc WHERE id_soal = $id LIMIT 1";
        $result = $this->db->query($query);
        return $result->fetch_assoc();
    }

    /* =========================================
       INSERT SOAL BARU
    ==========================================*/
    public function insert($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO soal_disc (nomor, pernyataan, tipe)
            VALUES (?, ?, ?)
        ");

        $stmt->bind_param(
            "iss",
            $data['nomor'],
            $data['pernyataan'],
            $data['tipe']
        );

        return $stmt->execute();
    }

    /* =========================================
       UPDATE SOAL
    ==========================================*/
    public function update($id, $data)
    {
        $id = (int)$id;

        $stmt = $this->db->prepare("
            UPDATE soal_disc
            SET nomor = ?, pernyataan = ?, tipe = ?
            WHERE id_soal = ?
        ");

        $stmt->bind_param(
            "issi",
            $data['nomor'],
            $data['pernyataan'],
            $data['tipe'],
            $id
        );

        return $stmt->execute();
    }

    /* =========================================
       DELETE SOAL
    ==========================================*/
    public function delete($id)
    {
        $id = (int)$id;

        $stmt = $this->db->prepare("
            DELETE FROM soal_disc
            WHERE id_soal = ?
        ");

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

      /* =========================================
       DELETE SEMUA SOAL
        ==========================================*/
      public function deleteAll()
        {
            return $this->db->query("DELETE FROM soal_disc");
        }

    /* =========================================
       AMBIL SEMUA NOMOR UNIK
    ==========================================*/
    public function getAllNomor()
    {
        $query = "
            SELECT DISTINCT nomor
            FROM soal_disc
            ORDER BY nomor ASC
        ";

        $result = $this->db->query($query);

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row['nomor'];
        }

        return $data;
    }

    /* =========================================
    INSERT 1 NOMOR (4 TIPE SEKALIGUS)
    =========================================*/
    public function insertBatch($nomor, $data)
        {
            // Cek lagi nomor sudah ada (double protection)
            $existing = $this->getByNomor($nomor);
            if (!empty($existing)) {
                return false;
            }

            $this->db->begin_transaction();

            try {

                $stmt = $this->db->prepare("
                    INSERT INTO soal_disc (nomor, pernyataan, tipe)
                    VALUES (?, ?, ?)
                ");

                foreach ($data as $tipe => $pernyataan) {
                    $stmt->bind_param("iss", $nomor, $pernyataan, $tipe);
                    $stmt->execute();
                }

                $this->db->commit();
                return true;

            } catch (Exception $e) {
                $this->db->rollback();
                return false;
            }
        }
    
    public function getAllGrouped()
    {
        $sql = "SELECT id_soal, nomor, pernyataan, tipe 
                FROM soal_disc 
                ORDER BY nomor ASC, id_soal ASC";

        $result = $this->db->query($sql);

        if (!$result) {
            die("Query Soal Error: " . $this->db->error);
        }

        $data = [];

        while ($row = $result->fetch_assoc()) {

            $data[$row['nomor']][] = [
                'id_soal'    => $row['id_soal'],
                'pernyataan' => $row['pernyataan'],
                'tipe'       => $row['tipe']
            ];
        }

        return $data;
    }




}
