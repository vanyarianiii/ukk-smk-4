<?php
class AuthController {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    public function handleRegister() {
        global $msg;
        if (isset($_POST['register'])) {
            $nis = mysqli_real_escape_string($this->conn, $_POST['nis']);
            $kelas = mysqli_real_escape_string($this->conn, $_POST['kelas']);
            
            $c = q("SELECT * FROM siswa WHERE nis='$nis'");
            if ($c && mysqli_num_rows($c) > 0) {
                $msg = "NIS sudah terdaftar!";
            } else {
                $insert = q("INSERT INTO siswa (nis, kelas) VALUES ('$nis', '$kelas')");
                if ($insert) {
                    $msg = "Data siswa berhasil ditambahkan.";
                } else {
                    $msg = "Gagal menambah data: " . mysqli_error($this->conn);
                }
            }
        }
    }
    
        public function handleLogin() {
            global $msg;
            if (isset($_POST['login'])) {

                $u = mysqli_real_escape_string($this->conn, $_POST['username']);
                $p = mysqli_real_escape_string($this->conn, $_POST['password']);

                // cek admin
                $a = q("SELECT * FROM admin WHERE username='$u' AND password='$p'");
                if ($a && mysqli_num_rows($a) > 0) {
                    $_SESSION['role'] = "admin";
                    $_SESSION['user'] = $u;
                    $_SESSION['login_success'] = "Anda berhasil Login";
                    header("Location: index.php?page=aspirasi");
                    exit;
                }

                // cek siswa
                $s = q("SELECT * FROM siswa WHERE nis='$u' AND kelas='$p'");
                if ($s && mysqli_num_rows($s) > 0) {
                    $_SESSION['role'] = "siswa";
                    $_SESSION['user'] = $u;
                    $_SESSION['login_success'] = "Anda berhasil Login";
                    header("Location: index.php?page=form");
                    exit;
                }

                $msg = "Anda Salah Memasukan NIS atau Password";
            }
        }
    
    public function handleLogout() {
        session_destroy();
        header("Location: index.php?page=login");
        exit;
    }
}
?>

