<?php
// proses/crud_user.php
require_once "../config.php";
require_once "connect.php";

// Cek login dan level admin
check_login();
if ($_SESSION['level_turetcoffe'] != 1) {
    safe_redirect('/TuretCoffe/home');
}

// CREATE - Add User
if (isset($_POST['action']) && $_POST['action'] == 'add') {
    $username = htmlentities($_POST['username']);
    $password = md5(htmlentities($_POST['password']));
    $level = intval($_POST['level']);
    
    // Validasi level hanya 1 atau 2
    if (!in_array($level, [1, 2])) {
        $_SESSION['message'] = "Level tidak valid!";
        $_SESSION['message_type'] = "danger";
        safe_redirect('/TuretCoffe/user');
    }
    
    // Cek username sudah ada atau belum
    $check = mysqli_query($conn, "SELECT id FROM tb_user WHERE username = '$username'");
    if (mysqli_num_rows($check) > 0) {
        $_SESSION['message'] = "Username sudah digunakan!";
        $_SESSION['message_type'] = "danger";
        safe_redirect('/TuretCoffe/user');
    }
    
    $query = "INSERT INTO tb_user (username, password, level) 
              VALUES ('$username', '$password', $level)";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = "User berhasil ditambahkan!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Gagal menambahkan user: " . mysqli_error($conn);
        $_SESSION['message_type'] = "danger";
    }
    safe_redirect('/TuretCoffe/user');
}

// UPDATE - Edit User
elseif (isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id_user = intval($_POST['id_user']);
    $username = htmlentities($_POST['username']);
    $level = intval($_POST['level']);
    
    // Validasi level hanya 1 atau 2
    if (!in_array($level, [1, 2])) {
        $_SESSION['message'] = "Level tidak valid!";
        $_SESSION['message_type'] = "danger";
        safe_redirect('/TuretCoffe/user');
    }
    
    // Cek username sudah digunakan oleh user lain
    $check = mysqli_query($conn, "SELECT id FROM tb_user WHERE username = '$username' AND id != $id_user");
    if (mysqli_num_rows($check) > 0) {
        $_SESSION['message'] = "Username sudah digunakan oleh user lain!";
        $_SESSION['message_type'] = "danger";
        safe_redirect('/TuretCoffe/user');
    }
    
    $update_password = "";
    if (!empty($_POST['password'])) {
        $password = md5(htmlentities($_POST['password']));
        $update_password = ", password = '$password'";
    }
    
    $query = "UPDATE tb_user SET 
              username = '$username',
              level = $level
              $update_password
              WHERE id = $id_user";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = "User berhasil diupdate!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Gagal update user: " . mysqli_error($conn);
        $_SESSION['message_type'] = "danger";
    }
    safe_redirect('/TuretCoffe/user');
}

// DELETE - Delete User
elseif (isset($_POST['action']) && $_POST['action'] == 'delete') {
    $id_user = intval($_POST['id_user']);
    
    // Cegah menghapus diri sendiri
    if ($id_user == $_SESSION['id_user']) {
        $_SESSION['message'] = "Tidak bisa menghapus user sendiri!";
        $_SESSION['message_type'] = "danger";
        safe_redirect('/TuretCoffe/user');
    }
    
    $query = "DELETE FROM tb_user WHERE id = $id_user";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = "User berhasil dihapus!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Gagal hapus user: " . mysqli_error($conn);
        $_SESSION['message_type'] = "danger";
    }
    safe_redirect('/TuretCoffe/user');
}
?>