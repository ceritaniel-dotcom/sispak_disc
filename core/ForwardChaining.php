<?php

class ForwardChaining {

    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function hitungRekomendasi($skor_d, $skor_i, $skor_s, $skor_c)
    {
        // ===============================
        // 1. Ambil jumlah soal per dimensi
        // ===============================
        $queryN = $this->conn->query("
            SELECT tipe, COUNT(*) as jumlah 
            FROM soal_disc 
            GROUP BY tipe
        ");

        $jumlahSoal = ['D'=>0,'I'=>0,'S'=>0,'C'=>0];

        while ($row = $queryN->fetch_assoc()) {
            $jumlahSoal[$row['tipe']] = $row['jumlah'];
        }

        $N_d = $jumlahSoal['D'];
        $N_i = $jumlahSoal['I'];
        $N_s = $jumlahSoal['S'];
        $N_c = $jumlahSoal['C'];

        // ===============================
        // 2. Normalisasi (BAB II)
        // ===============================
        $norm_d = ($N_d > 0) ? (($skor_d + $N_d) / (2 * $N_d)) * 100 : 0;
        $norm_i = ($N_i > 0) ? (($skor_i + $N_i) / (2 * $N_i)) * 100 : 0;
        $norm_s = ($N_s > 0) ? (($skor_s + $N_s) / (2 * $N_s)) * 100 : 0;
        $norm_c = ($N_c > 0) ? (($skor_c + $N_c) / (2 * $N_c)) * 100 : 0;

        // ===============================
        // 3. Hitung ranking rule
        // ===============================
        $queryRule = $this->conn->query("SELECT * FROM rule_pakar");

        $hasil = [];

        while ($rule = $queryRule->fetch_assoc()) {

            // total bobot
            $totalBobot =
                $rule['bobot_d'] +
                $rule['bobot_i'] +
                $rule['bobot_s'] +
                $rule['bobot_c'];

            // nilai mentah
            $nilaiRaw =
                ($norm_d * $rule['bobot_d']) +
                ($norm_i * $rule['bobot_i']) +
                ($norm_s * $rule['bobot_s']) +
                ($norm_c * $rule['bobot_c']);

            // NORMALISASI ke persen (ini kunci!)
            $nilai = ($totalBobot > 0) ? ($nilaiRaw / $totalBobot) : 0;

            $hasil[] = [
                'kode_posisi' => $rule['kode_posisi'],
                'nama_posisi' => $rule['nama_posisi'],
                'nilai'       => $nilai
            ];
        }

        // ===============================
        // 4. Sorting ranking tertinggi
        // ===============================
        usort($hasil, function($a, $b) {
            return $b['nilai'] <=> $a['nilai'];
        });

        // ===============================
        // 5. Tentukan tipe DISC
        // ===============================
        $tipe = $this->tentukanTipe([
            'D' => $norm_d,
            'I' => $norm_i,
            'S' => $norm_s,
            'C' => $norm_c
        ]);

        return [
            'ranking' => $hasil,
            'norm' => [
                'D' => $norm_d,
                'I' => $norm_i,
                'S' => $norm_s,
                'C' => $norm_c
            ],
            'tipe' => $tipe
        ];
    }

    // ===============================
    // 6. Tentukan tipe DISC dominan
    // ===============================
    private function tentukanTipe($norm)
    {
        arsort($norm); // urutkan dari terbesar
        $keys = array_keys($norm);

        return $keys[0] . $keys[1]; // contoh: DS, IC, dll
    }
}