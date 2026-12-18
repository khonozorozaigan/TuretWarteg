<?php
// proses/proses_login.php
require_once "../config.php";
require_once "connect.php";

$username = (isset($_POST['username'])) ? htmlentities($_POST['username']) : "";
$password = (isset($_POST['password'])) ? md5(htmlentities($_POST['password'])) : "";

if (!empty($_POST['submit_validasi'])) {
    $query = mysqli_query($conn, "SELECT * FROM tb_user WHERE username = '$username' AND password = '$password'");
    $hasil = mysqli_fetch_array($query);
    
    if($hasil){
        $_SESSION['username_turetcoffe'] = $username;
        $_SESSION['level_turetcoffe'] = $hasil['level'];
        $_SESSION['id_user'] = $hasil['id'];
        safe_redirect('/TuretCoffe/home');
    } else { ?>
        <script>
            alert('Username atau password yang anda masukan salah');
            window.location = "/TuretCoffe/login";
        </script>
<?php
    }
} else {
    safe_redirect('/TuretCoffe/login');
}
?>