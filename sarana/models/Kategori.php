<?php
class Kategori {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    public function add($nama) {
        q("INSERT INTO kategori VALUES(NULL,'$nama')");
    }
    
    public function delete($id) {
        global $conn;
        
        // Count dependencies for logging
        $check1 = q("SELECT COUNT(*) as cnt FROM input_aspirasi WHERE id_kategori='$id'");
        $row1 = mysqli_fetch_assoc($check1);
        $cnt1 = $row1['cnt'];
        
        $check2 = q("SELECT COUNT(*) as cnt FROM aspirasi WHERE id_kategori='$id'");
        $row2 = mysqli_fetch_assoc($check2);
        $cnt2 = $row2['cnt'];
        
        // CORRECT CASCADE ORDER: leaf → parent
        if ($cnt2 > 0) {
            q("DELETE FROM aspirasi WHERE id_kategori='$id'");
        }
        if ($cnt1 > 0) {
            q("DELETE FROM input_aspirasi WHERE id_kategori='$id'");
        }
        
        // Delete kategori
        q("DELETE FROM kategori WHERE id_kategori='$id'");
        
        $total = $cnt1 + $cnt2;
        return true;
    }
    
    public function getAll() {
        return q("SELECT * FROM kategori");
    }
}
?>

