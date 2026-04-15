<?php
class Admin {
    private $conn;
    
    public function __construct($conn) {
        global $conn;
        $this->conn = $conn;
    }
    
    public function add($username, $password) {
        $u = mysqli_real_escape_string($this->conn, $username);
        $p = mysqli_real_escape_string($this->conn, $password);
        $cek = q("SELECT * FROM admin WHERE username='$u'");
        if (mysqli_num_rows($cek) > 0) {
            $_SESSION['msg'] = "Username Admin sudah digunakan!";
            return false;
        } else {
            q("INSERT INTO admin (username, password) VALUES ('$u', '$p')");
            $_SESSION['msg'] = "Admin baru berhasil ditambahkan!";
            return true;
        }
    }
    
    public function updatePassword($username, $password) {
        global $conn;
        $username = mysqli_real_escape_string($conn, $username);
        $password = mysqli_real_escape_string($conn, $password);
        q("UPDATE admin SET password='$password' WHERE username='$username'");
        $_SESSION['msg'] = "Password admin diperbarui!";
    }
    
    public function delete($username) {
        global $conn;
        $username = mysqli_real_escape_string($conn, $username);
        q("DELETE FROM admin WHERE username='$username'");
    }
    
    public function getAll() {
        return q("SELECT * FROM admin");
    }
}
?>

