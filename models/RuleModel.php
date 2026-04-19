<?php

class RuleModel extends Model
{
    protected $table = 'rule_pakar';

    public function getAll()
    {
        $result = $this->db->query("SELECT * FROM rule_pakar ORDER BY id_rule DESC");

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }

    public function getById($id)
    {
        $id = (int)$id;
        $result = $this->db->query("SELECT * FROM rule_pakar WHERE id_rule = $id");
        return $result->fetch_assoc();
    }

    public function insert($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO rule_pakar 
            (kode_posisi, nama_posisi, bobot_d, bobot_i, bobot_s, bobot_c, deskripsi)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssdddds",
            $data['kode_posisi'],
            $data['nama_posisi'],
            $data['bobot_d'],
            $data['bobot_i'],
            $data['bobot_s'],
            $data['bobot_c'],
            $data['deskripsi']
        );

        return $stmt->execute();
    }

    public function update($id, $data)
    {
        $id = (int)$id;

        $stmt = $this->db->prepare("
            UPDATE rule_pakar SET
            kode_posisi = ?,
            nama_posisi = ?,
            bobot_d = ?,
            bobot_i = ?,
            bobot_s = ?,
            bobot_c = ?,
            deskripsi = ?
            WHERE id_rule = ?
        ");

        $stmt->bind_param(
            "ssddddsi",
            $data['kode_posisi'],
            $data['nama_posisi'],
            $data['bobot_d'],
            $data['bobot_i'],
            $data['bobot_s'],
            $data['bobot_c'],
            $data['deskripsi'],
            $id
        );

        return $stmt->execute();
    }

    public function delete($id)
    {
        $id = (int)$id;
        return $this->db->query("DELETE FROM rule_pakar WHERE id_rule = $id");
    }
}
