<?php
class Siswa {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    public function add($nis, $nama, $kelas) {
        $nis_esc = mysqli_real_escape_string($this->conn, $nis);
        $nama_esc = mysqli_real_escape_string($this->conn, $nama);
        $kelas_esc = mysqli_real_escape_string($this->conn, $kelas);
        $c = q("SELECT * FROM siswa WHERE nis='$nis_esc'");
        if (mysqli_num_rows($c) > 0) {
            $_SESSION['msg'] = "NIS '$nis' Telah digunakan";
            return false;
        }
        try {
            $result = q("INSERT INTO siswa (nis, nama_siswa, kelas) VALUES ('$nis_esc', '$nama_esc', '$kelas_esc')");
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                $_SESSION['msg'] = "NIS '$nis' sudah ada";
            } else {
                $_SESSION['msg'] = "Error database: " . $e->getMessage();
            }
            return false;
        }
        $_SESSION['msg'] = "Data Siswa '$nis' berhasil ditambahkan";
        return true;
    }
    
    public function updateKelas($nis, $kelas) {
        q("UPDATE siswa SET kelas='$kelas' WHERE nis='$nis'");
    }
    
    public function delete($nis) {
        $ids = q("SELECT ia.id_pelaporan FROM input_aspirasi ia WHERE ia.nis='$nis'");
        while ($row = mysqli_fetch_assoc($ids)) {
            q("DELETE FROM aspirasi WHERE id_pelaporan = '$row[id_pelaporan]'");
        }
        q("DELETE FROM input_aspirasi WHERE nis='$nis'");
        q("DELETE FROM siswa WHERE nis='$nis'");
    }
    
    public function getAll() {
        return q("SELECT * FROM siswa ORDER BY nama ASC");
    }
}
?>

