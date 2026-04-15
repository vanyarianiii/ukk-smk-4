<?php
// config/database.php - Database connection and query helper

$host = 'localhost';
$dbname = 'ukk_aspirasi';
$username = 'root';
$password = '';
$port = 3307;

$conn = mysqli_connect($host, $username, $password, $dbname);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

function q($s) { 
    global $conn; 
    mysqli_report(MYSQLI_REPORT_OFF);
    $result = mysqli_query($conn, $s);
    if (!$result) {
        $errno = mysqli_errno($conn);
        $error = mysqli_error($conn);
        if ($errno == 1062 || strpos(strtoupper($error), 'DUPLICATE') !== false) {
            if (isset($_SESSION)) $_SESSION['msg'] = 'NIS sudah digunakan';
            return false;
        }
        error_log("Query error: " . $error);
        if (isset($_SESSION)) $_SESSION['msg'] = 'Error teknis, coba lagi';
        return false;
    }
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    return $result; 
}
?>

