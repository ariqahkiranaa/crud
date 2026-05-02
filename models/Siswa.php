<?php
class Siswa {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        return $this->conn->query("SELECT * FROM siswa ORDER BY nama ASC");
    }

    public function getById($id) {
        return $this->conn->query("SELECT * FROM siswa WHERE id = '$id'");
    }

    public function create($id_siswa, $nama, $kelas, $jurusan, $jk) {
        $sql = "INSERT INTO siswa (id_siswa, nama, kelas, jurusan, jenis_kelamin) 
                VALUES ('$id_siswa', '$nama', '$kelas', '$jurusan', '$jk')";
        return $this->conn->query($sql);
    }

    public function update($id, $id_siswa, $nama, $kelas, $jurusan, $jk) {
        $sql = "UPDATE siswa SET id_siswa='$id_siswa', nama='$nama', kelas='$kelas', 
                jurusan='$jurusan', jenis_kelamin='$jk' WHERE id='$id'";
        return $this->conn->query($sql);
    }

    public function delete($id) {
        return $this->conn->query("DELETE FROM siswa WHERE id = '$id'");
    }
}
?>