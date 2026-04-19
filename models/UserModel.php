<?php

class UserModel extends Model {

    /* =========================
       AUTH SECTION
    ==========================*/

    public function findByEmail($email) {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

   // CREATE USER (DEFAULT NONAKTIF)
    public function create($nama, $email, $password, $role, $nik)
    {
        global $conn;

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("
            INSERT INTO users (nama, email, password, role, nik, status, created_at) 
            VALUES (?, ?, ?, ?, ?, 'nonaktif', NOW())
        ");

        $stmt->bind_param("sssss", $nama, $email, $hash, $role, $nik);
        $stmt->execute();

        return $conn->insert_id;
    }

    // CARI NIK
    public function findByNik($nik)
    {
        global $conn;

        $stmt = $conn->prepare("SELECT * FROM users WHERE nik = ? LIMIT 1");
        $stmt->bind_param("s", $nik);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function getByEmail($email)
    {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function setResetToken($email, $token, $expired) {
        global $conn;

        $stmt = $conn->prepare("UPDATE users SET reset_token=?, reset_expired=? WHERE email=?");
        $stmt->bind_param("sss", $token, $expired, $email);

        return $stmt->execute();
    }

    public function findByToken($token) {
        global $conn;

        $stmt = $conn->prepare("
            SELECT * FROM users 
            WHERE reset_token=? 
            AND reset_expired > NOW()
        ");

        $stmt->bind_param("s", $token);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    /* =========================
       ADMIN SECTION
    ==========================*/
   public function getAll()
    {
       $query = "SELECT id_user, nama, email, nik, role, status, created_at 
          FROM users 
          ORDER BY id_user DESC";

        $result = $this->db->query($query);

        if (!$result) {
            die("Query Error getAll Users: " . $this->db->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }
    // ============================================
    // DIREKSI UNDUH USER 
    // ============================================
            public function getById($id)
        {
            $id = (int) $id;

            $query = "
                SELECT id_user, nama, email, role, status, created_at
                FROM users
                WHERE id_user = $id
                LIMIT 1
            ";

            $result = $this->db->query($query);

            if (!$result) {
                die("Query Error getById User: " . $this->db->error);
            }

            return $result->fetch_assoc();
        }

    public function countAll() {
        global $conn;

        $result = $conn->query("SELECT COUNT(*) as total FROM users");
        $row = $result->fetch_assoc();

        return $row['total'];
    }

    public function countByStatus($status) {
        global $conn;

        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM users WHERE status=?");
        $stmt->bind_param("s", $status);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc()['total'];
    }

    public function delete($id) {
        global $conn;

        $stmt = $conn->prepare("DELETE FROM users WHERE id_user=?");
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    public function find($id) {
        global $conn;

        $stmt = $conn->prepare("SELECT * FROM users WHERE id_user=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id, $nama, $email, $role, $status) {
        global $conn;

        $stmt = $conn->prepare("
            UPDATE users 
            SET nama=?, email=?, role=?, status=? 
            WHERE id_user=?
        ");

        $stmt->bind_param("ssssi", $nama, $email, $role, $status, $id);

        return $stmt->execute();
    }

    public function countByRole() {
        global $conn;

        $result = $conn->query("
            SELECT role, COUNT(*) as total 
            FROM users 
            GROUP BY role
        ");

        $data = [
            'admin' => 0,
            'hr' => 0,
            'peserta' => 0,
            'direksi' => 0
        ];

        while ($row = $result->fetch_assoc()) {
            $data[$row['role']] = $row['total'];
        }

        return $data;
    }

    public function getPendingUsers(){
        global $conn;
        return $conn->query("SELECT * FROM users WHERE status='nonaktif' ORDER BY id_user DESC");
    }

        public function approve($id)
        {
            global $conn;

            $stmt = $conn->prepare("UPDATE users SET status='aktif' WHERE id_user=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();

            return true;
        }

public function updateNIK($id_user, $nik)
    {
        $stmt = $this->db->prepare("UPDATE users SET nik = ? WHERE id_user = ?");
        $stmt->bind_param("si", $nik, $id_user);
        return $stmt->execute();
    }
 

}