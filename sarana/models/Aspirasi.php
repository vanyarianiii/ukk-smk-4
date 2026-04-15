<?php
class Aspirasi {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    public function submit($nis, $id_kategori, $lokasi, $ket) {
        global $msg;
        $tgl_skrg = date("Y-m-d H:i:s");
        q("INSERT INTO input_aspirasi (nis, id_kategori, lokasi, ket, waktu) VALUES ('$nis', '$id_kategori', '$lokasi', '$ket', '$tgl_skrg')");
        $msg = "Aspirasi berhasil dikirim!";
    }
    
    public function process($id_pelaporan, $status, $feedback) {
        global $msg, $conn;
        $id = mysqli_real_escape_string($conn, $id_pelaporan);
        $st = mysqli_real_escape_string($conn, $status);
        $fb = mysqli_real_escape_string($conn, $feedback);
        $c = q("SELECT * FROM aspirasi WHERE id_pelaporan='$id'");
        if (mysqli_num_rows($c) > 0) {
            q("UPDATE aspirasi SET status='$st', feedback='$fb' WHERE id_pelaporan='$id'");
        } else {
            $res_ia = q("SELECT id_kategori FROM input_aspirasi WHERE id_pelaporan='$id'");
            $data_ia = mysqli_fetch_assoc($res_ia);
            $kat = $data_ia['id_kategori'];
            q("INSERT INTO aspirasi (id_pelaporan, id_kategori, status, feedback) VALUES ('$id', '$kat', '$st', '$fb')");
        }
        $msg = "Tanggapan diperbarui!";
    }
    
    public function getSiswaHistori($nis) {
        return q("SELECT ia.*, ap.status, ap.feedback FROM input_aspirasi ia LEFT JOIN aspirasi ap ON ia.id_pelaporan=ap.id_pelaporan WHERE ia.nis='$nis' ORDER BY ia.id_pelaporan DESC");
    }
    
    public function getAdminList($where = '') {
        $sql = "SELECT ia.*, ap.status, ap.feedback 
                FROM input_aspirasi ia 
                LEFT JOIN aspirasi ap ON ia.id_pelaporan=ap.id_pelaporan 
                $where ORDER BY ia.id_pelaporan DESC";
        return q($sql);
    }
}
?>

