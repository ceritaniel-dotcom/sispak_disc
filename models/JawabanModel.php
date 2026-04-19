<?php

class JawabanModel extends Model
{
    protected $table = 'jawaban_ujian';

    public function hitungSkorDISC($id_peserta)
    {
        $query = "
            SELECT s.tipe as dimensi, SUM(j.nilai) as total
            FROM jawaban_ujian j
            JOIN soal_disc s ON j.id_soal = s.id_soal
            WHERE j.id_peserta = ?
            GROUP BY s.tipe
        ";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id_peserta);
        $stmt->execute();
        $result = $stmt->get_result();

        $skor = [
            'D' => 0,
            'I' => 0,
            'S' => 0,
            'C' => 0
        ];

        while ($row = $result->fetch_assoc()) {
            $skor[$row['dimensi']] = $row['total'];
        }

        return $skor;
    }
}
