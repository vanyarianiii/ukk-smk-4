<?php
require_once 'models/Aspirasi.php';

class SiswaController {
    private $aspirasiModel;
    
    public function __construct($conn) {
        $this->aspirasiModel = new Aspirasi($conn);
    }
    
    public function handleAspirasiSubmit() {
        global $msg, $conn;
        if (isset($_POST['kirim'])) {
            $id_kategori = mysqli_real_escape_string($conn, $_POST['id_kategori']);
            $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
            $ket = mysqli_real_escape_string($conn, $_POST['ket']);
            $this->aspirasiModel->submit($_SESSION['user'], $id_kategori, $lokasi, $ket);
        }
    }
    
    public function getHistori() {
        return $this->aspirasiModel->getSiswaHistori($_SESSION['user']);
    }
}
?>

