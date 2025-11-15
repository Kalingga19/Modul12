<?php
    require_once "koneksiMVC.php";

    class m_user {
        private $conn;
        private $table = "users";

        public function __construct() {
            global $mysqli;
            $this->conn = $mysqli;
        }

        public function authenticate($username, $password) {
            $username = $this->conn->real_escape_string($username);
            $sql = "SELECT * FROM $this->table WHERE username = '$username' LIMIT 1";
            $result = $this->conn->query($sql);

            if ($result && $result->num_rows > 0) {
                $user = $result->fetch_assoc();
                // Verify password
                if (password_verify($password, $user['password'])) {
                    return $user;
                }
            }
            return false;
        }

        public function getById($id) {
            $id = (int)$id;
            $sql = "SELECT * FROM $this->table WHERE id = $id LIMIT 1";
            $result = $this->conn->query($sql);
            return $result ? $result->fetch_assoc() : null;
        }

        public function getAll() {
            $sql = "SELECT * FROM $this->table ORDER BY nama ASC";
            $result = $this->conn->query($sql);

            $data = [];
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
            return $data;
        }

        public function insert($username, $password, $nama, $nim, $angkatan, $role, $departemen = null) {
            $username = $this->conn->real_escape_string($username);
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $nama = $this->conn->real_escape_string($nama);
            $nim = $this->conn->real_escape_string($nim);
            $angkatan = (int)$angkatan;
            $role = $this->conn->real_escape_string($role);
            $departemen = $departemen ? $this->conn->real_escape_string($departemen) : NULL;

            $sql = "INSERT INTO $this->table (username, password, nama, nim, angkatan, role, departemen)
                    VALUES ('$username', '$passwordHash', '$nama', '$nim', $angkatan, '$role', " . 
                    ($departemen ? "'$departemen'" : "NULL") . ")";

            return $this->conn->query($sql);
        }

        public function update($id, $username, $nama, $nim, $angkatan, $role, $departemen = null) {
            $id = (int)$id;
            $username = $this->conn->real_escape_string($username);
            $nama = $this->conn->real_escape_string($nama);
            $nim = $this->conn->real_escape_string($nim);
            $angkatan = (int)$angkatan;
            $role = $this->conn->real_escape_string($role);
            $departemen = $departemen ? $this->conn->real_escape_string($departemen) : NULL;

            $sql = "UPDATE $this->table 
                    SET username='$username', nama='$nama', nim='$nim', 
                        angkatan=$angkatan, role='$role', 
                        departemen=" . ($departemen ? "'$departemen'" : "NULL") . "
                    WHERE id = $id";

            return $this->conn->query($sql);
        }

        public function delete($id) {
            $id = (int)$id;
            $sql = "DELETE FROM $this->table WHERE id = $id";
            return $this->conn->query($sql);
        }
    }
?>