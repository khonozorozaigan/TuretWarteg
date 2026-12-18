<?php
// proses/update_profile.php
if (!defined('CONFIG_LOADED')) {
    require_once dirname(__DIR__) . "/config.php";
}
require_once dirname(__DIR__) . "/proses/connect.php";
check_login();

$id_user = intval($_POST['id_user'] ?? 0);
$action  = $_POST['action'] ?? '';

// Verifikasi user hanya bisa edit dirinya sendiri
$me_q = mysqli_query($conn, "SELECT id FROM tb_user WHERE username = '" . $_SESSION['username_turetcoffe'] . "'");
$me   = mysqli_fetch_array($me_q);
if (!$me || $me['id'] != $id_user) {
    $_SESSION['message']      = "Akses ditolak!";
    $_SESSION['message_type'] = "danger";
    safe_redirect('/TuretCoffe/home');
}

// ================================================================
// Pastikan kolom extra sudah ada di tb_user (safe migration)
// Kolom ini mungkin belum ada jika DB belum di-ALTER sebelumnya.
// ================================================================
$cols_needed = [
    'nama_lengkap' => "ALTER TABLE tb_user ADD COLUMN IF NOT EXISTS nama_lengkap VARCHAR(100) DEFAULT '' AFTER username",
    'bio'          => "ALTER TABLE tb_user ADD COLUMN IF NOT EXISTS bio TEXT AFTER nama_lengkap",
    'alamat'       => "ALTER TABLE tb_user ADD COLUMN IF NOT EXISTS alamat TEXT AFTER bio",
    'email'        => "ALTER TABLE tb_user ADD COLUMN IF NOT EXISTS email VARCHAR(100) DEFAULT '' AFTER alamat",
    'tema'         => "ALTER TABLE tb_user ADD COLUMN IF NOT EXISTS tema VARCHAR(10) DEFAULT 'light' AFTER email",
];

// Cek kolom yang sudah ada
$desc = mysqli_query($conn, "DESCRIBE tb_user");
$existing_cols = [];
while ($col = mysqli_fetch_assoc($desc)) {
    $existing_cols[] = $col['Field'];
}

foreach ($cols_needed as $colname => $sql) {
    if (!in_array($colname, $existing_cols)) {
        mysqli_query($conn, $sql);
    }
}

// === UPDATE PROFILE ===
if ($action === 'profile') {
    $nama_lengkap = htmlentities(trim($_POST['nama_lengkap'] ?? ''));
    $bio          = htmlentities(trim($_POST['bio']          ?? ''));
    $alamat_user  = htmlentities(trim($_POST['alamat']       ?? ''));

    // Build query hanya dari kolom yang sudah pasti ada setelah migration
    $q = "UPDATE tb_user SET
            nama_lengkap = '$nama_lengkap',
            bio          = '$bio',
            alamat       = '$alamat_user'
          WHERE id = $id_user";

    if (mysqli_query($conn, $q)) {
        $_SESSION['message']      = "✅ Profil berhasil disimpan!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message']      = "❌ Gagal menyimpan: " . mysqli_error($conn);
        $_SESSION['message_type'] = "danger";
    }
    safe_redirect('/TuretCoffe/home');
}

// === UPDATE EMAIL ===
if ($action === 'email') {
    $email = htmlentities(trim($_POST['email'] ?? ''));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message']      = "Format email tidak valid!";
        $_SESSION['message_type'] = "danger";
        safe_redirect('/TuretCoffe/home');
    }

    // Cek email duplikat
    $ck = mysqli_query($conn, "SELECT id FROM tb_user WHERE email = '$email' AND id != $id_user");
    if (mysqli_num_rows($ck) > 0) {
        $_SESSION['message']      = "Email sudah digunakan akun lain!";
        $_SESSION['message_type'] = "warning";
        safe_redirect('/TuretCoffe/home');
    }

    if (mysqli_query($conn, "UPDATE tb_user SET email = '$email' WHERE id = $id_user")) {
        $_SESSION['username_email'] = $email;
        $_SESSION['message']        = "✅ Email berhasil diperbarui!";
        $_SESSION['message_type']   = "success";
    } else {
        $_SESSION['message']      = "❌ Gagal update email: " . mysqli_error($conn);
        $_SESSION['message_type'] = "danger";
    }
    safe_redirect('/TuretCoffe/home');
}

// === UPDATE TEMA (AJAX) ===
if ($action === 'tema') {
    $tema = ($_POST['tema'] ?? '') === 'dark' ? 'dark' : 'light';
    if (mysqli_query($conn, "UPDATE tb_user SET tema = '$tema' WHERE id = $id_user")) {
        $_SESSION['tema_turetcoffe'] = $tema;
        echo json_encode(['ok' => true, 'tema' => $tema]);
    } else {
        echo json_encode(['ok' => false, 'error' => mysqli_error($conn)]);
    }
    exit();
}

safe_redirect('/TuretCoffe/home');
?>
