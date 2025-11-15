<?php
    require_once "koneksiMVC.php";

    class m_programKerja {
        private $conn;
        private $table = "proker";

        public function __construct() {
            global $mysqli;
            $this->conn = $mysqli;
        }

        public function getAll() {
            $sql = "SELECT * FROM $this->table ORDER BY nomorProgram ASC";
            $result = $this->conn->query($sql);

            $data = [];
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }

            return $data;
        }

        public function getById($id) {
            $id = (int)$id;
            $sql = "SELECT * FROM $this->table WHERE nomorProgram = $id LIMIT 1";
            $result = $this->conn->query($sql);

            return $result->fetch_assoc();
        }

        public function insert($nomor, $nama, $surat) {
            $nomor = $this->conn->real_escape_string($nomor);
            $nama  = $this->conn->real_escape_string($nama);
            $surat = $this->conn->real_escape_string($surat);

            $sql = "INSERT INTO $this->table (nomorProgram, namaProgram, suratKeterangan)
                    VALUES ('$nomor', '$nama', '$surat')";

            return $this->conn->query($sql);
        }

        public function update($old_id, $nomor, $nama, $surat) {
            $old_id = (int)$old_id;
            $nomor = $this->conn->real_escape_string($nomor);
            $nama  = $this->conn->real_escape_string($nama);
            $surat = $this->conn->real_escape_string($surat);

            $sql = "UPDATE $this->table 
                    SET nomorProgram='$nomor', namaProgram='$nama', suratKeterangan='$surat'
                    WHERE nomorProgram = $old_id";

            return $this->conn->query($sql);
        }

        public function delete($id) {
            $id = (int)$id;
            $sql = "DELETE FROM $this->table WHERE nomorProgram = $id";
            return $this->conn->query($sql);
        }
    }
?>