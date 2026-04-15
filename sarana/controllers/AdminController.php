<?php
require_once 'models/Admin.php';
require_once 'models/Siswa.php';
require_once 'models/Kategori.php';
require_once 'models/Aspirasi.php';

class AdminController {
    private $adminModel;
    private $siswaModel;
    private $kategoriModel;
    private $aspirasiModel;
    
    public function __construct($conn) {
        $this->adminModel = new Admin($conn);
        $this->siswaModel = new Siswa($conn);
        $this->kategoriModel = new Kategori($conn);
        $this->aspirasiModel = new Aspirasi($conn);
    }
    
    public function handleAdminActions() {
        global $msg;
        
        // Admin accounts
        if (isset($_POST['add_admin'])) {
            $this->adminModel->add($_POST['username'], $_POST['password']);
            header("Location: index.php?page=user_admin");
            exit;
        }
        if (isset($_POST['edit_admin'])) {
            $this->adminModel->updatePassword($_POST['username'], $_POST['password']);
            header("Location: index.php?page=user_admin");
            exit;
        }
        if (isset($_GET['del_admin'])) {
            $this->adminModel->delete($_GET['del_admin']);
            $_SESSION['msg'] = "Admin berhasil dihapus!";
            header("Location: index.php?page=user_admin");
            exit;
        }
        
        // Kategori - Single msg source
        if (isset($_POST['add_kat'])) {
            $this->kategoriModel->add($_POST['nama']);
            $_SESSION['msg'] = "Kategori baru berhasil ditambahkan!";
        } elseif (isset($_GET['del_kat'])) {
            $this->kategoriModel->delete($_GET['del_kat']);
            $_SESSION['msg'] = "Kategori berhasil dihapus!";
        }
        
        // Refresh page to show messages for kategori actions
        if (isset($_POST['add_kat']) || isset($_GET['del_kat'])) {
            header("Location: index.php?page=kategori");
            exit;
        }
        
        // Siswa
        if (isset($_POST['register'])) { // admin adding siswa
            $success = $this->siswaModel->add($_POST['nis'], $_POST['nama'], $_POST['kelas']);
            if (!$success) {
                $_SESSION['msg'] = $this->siswaModel->msg ?? "NIS Telah digunakan";
            }
        }
        if (isset($_POST['edit_siswa'])) {
            $old_nis = $_POST['nis'];
            $new_nis = $_POST['nis_edit'] ?? $old_nis;
            $nama = $_POST['nama_edit'] ?? '';
            $kelas = $_POST['kelas'];
            $check = q("SELECT * FROM siswa WHERE nis='$new_nis' AND nis != '$old_nis'");
            if (mysqli_num_rows($check) > 0) {
                $_SESSION['msg'] = "NIS $new_nis sudah digunakan!";
            } else {
                $set_fields = "kelas='$kelas'";
                if (!empty($nama)) $set_fields .= ", nama='$nama'";
                if ($new_nis != $old_nis) {
                    q("UPDATE siswa SET nis='$new_nis', $set_fields WHERE nis='$old_nis'");
                    q("UPDATE input_aspirasi SET nis='$new_nis' WHERE nis='$old_nis'");
                } else {
                    q("UPDATE siswa SET $set_fields WHERE nis='$old_nis'");
                }
                $_SESSION['msg'] = "Data siswa telah diubah";
            }
        }
        if (isset($_GET['del_siswa'])) {
            $this->siswaModel->delete($_GET['del_siswa']);
            $_SESSION['msg'] = "Siswa berhasil dihapus!";
        }
        
        // Siswa actions redirect
        if (isset($_POST['register'])) {
            $_SESSION['msg'] = "Data Siswa Telah di tambahkan";
        }
        if (isset($_POST['edit_siswa'])) {
            $_SESSION['msg'] = "Kelas Siswa NIS " . $_POST['nis'] . " Telah di ubah";
        }
        if (isset($_GET['del_siswa'])) {
            $_SESSION['msg'] = "Data Siswa Telah Di hapus";
        }
        
        if (isset($_POST['register']) || isset($_POST['edit_siswa']) || isset($_GET['del_siswa'])) {
            header("Location: index.php?page=siswa");
            exit;
        }
        
        // Aspirasi process
        if (isset($_POST['proses'])) {
            $id = $_POST['id_pelaporan'];
            $status = $_POST['status'];
            $feedback = $_POST['feedback'];
            $current = q("SELECT status, feedback FROM aspirasi WHERE id_pelaporan='$id' UNION SELECT NULL, NULL FROM input_aspirasi WHERE id_pelaporan='$id' LIMIT 1");
            $curr = mysqli_fetch_assoc($current);
            if ($curr['status'] == $status && $curr['feedback'] == $feedback) {
                global $msg;
                $msg = "Status belum diubah";
            } else {
                $this->aspirasiModel->process($id, $status, $feedback);
            }
        }
    }
}
?>

