<?php
// user.php
require_once "config.php";
include "proses/cek_akses.php";

// Hanya Admin yang bisa akses halaman User
require_akses('user');

// Get all users
$query_user = "SELECT * FROM tb_user ORDER BY id DESC";
$result_user = mysqli_query($conn, $query_user);

// Tampung semua user ke array agar bisa di-loop dua kali
// (loop 1 = tabel, loop 2 = modal di luar tbody)
$users = [];
while ($u = mysqli_fetch_assoc($result_user)) {
    $users[] = $u;
}

// Show message
if (isset($_SESSION['message'])) {
    echo '<div class="col-lg-9 mt-2">
            <div class="alert alert-' . $_SESSION['message_type'] . ' alert-dismissible fade show" role="alert">
                ' . $_SESSION['message'] . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          </div>';
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}
?>

<div class="col-lg-9 mt-2">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #541A1A; color: white;">
            <span><i class="bi bi-people-fill me-2"></i>Manajemen User</span>
            <?php if(has_akses('user_tambah')): ?>
            <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
                <i class="bi bi-person-plus"></i> Tambah User
            </button>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Level</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($users) > 0): ?>
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo get_role_badge($user['level']); ?></td>
                                <td><?php echo $user['level']; ?></td>
                                <td>
                                    <?php if(has_akses('user_edit')): ?>
                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#modalEditUser<?php echo $user['id']; ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <?php endif; ?>

                                    <?php if(has_akses('user_hapus') && $user['id'] != $_SESSION['id_user']): ?>
                                    <form action="proses/crud_user.php" method="post" class="d-inline"
                                          onsubmit="return confirm('Yakin hapus user ini?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id_user" value="<?php echo $user['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <i class="bi bi-people display-4 text-muted d-block mb-2"></i>
                                <p class="text-muted">Belum ada data user</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- SEMUA MODAL EDIT USER DI SINI — DI LUAR TABEL               -->
    <!-- Modal TIDAK BOLEH berada di dalam <tbody>/<tr>/<td>          -->
    <!-- Browser akan membuang modal keluar & merusak layout/glitch   -->
    <!-- ============================================================ -->
    <?php if(has_akses('user_edit')): ?>
        <?php foreach ($users as $user): ?>
        <div class="modal fade" id="modalEditUser<?php echo $user['id']; ?>" tabindex="-1"
             aria-labelledby="labelEditUser<?php echo $user['id']; ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="proses/crud_user.php" method="post">
                        <div class="modal-header" style="background-color: #541A1A; color: white;">
                            <h5 class="modal-title" id="labelEditUser<?php echo $user['id']; ?>">
                                <i class="bi bi-pencil-square me-2"></i> Edit User
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="action" value="edit">
                            <input type="hidden" name="id_user" value="<?php echo $user['id']; ?>">

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Username</label>
                                <input type="text" name="username" class="form-control"
                                       value="<?php echo htmlspecialchars($user['username']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Password
                                    <small class="text-muted fw-normal">(Kosongkan jika tidak diubah)</small>
                                </label>
                                <input type="password" name="password" class="form-control"
                                       placeholder="Biarkan kosong jika tidak ingin mengubah password">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Level / Role</label>
                                <select name="level" class="form-select">
                                    <option value="1" <?php echo $user['level'] == 1 ? 'selected' : ''; ?>>Admin</option>
                                    <option value="2" <?php echo $user['level'] == 2 ? 'selected' : ''; ?>>Pelanggan</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="bi bi-x-circle"></i> Batal
                            </button>
                            <button type="submit" class="btn" style="background-color: #541A1A; color: white;">
                                <i class="bi bi-check-circle"></i> Update User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div style="height: 20px;"></div>
</div>

<!-- Modal Tambah User - Hanya Admin -->
<?php if(has_akses('user_tambah')): ?>
<div class="modal fade" id="modalTambahUser" tabindex="-1"
     aria-labelledby="labelTambahUser" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="proses/crud_user.php" method="post">
                <div class="modal-header" style="background-color: #541A1A; color: white;">
                    <h5 class="modal-title" id="labelTambahUser">
                        <i class="bi bi-person-plus me-2"></i> Tambah User Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Level / Role</label>
                        <select name="level" class="form-select">
                            <option value="1">Admin</option>
                            <option value="2">Pelanggan</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Batal
                    </button>
                    <button type="submit" class="btn" style="background-color: #541A1A; color: white;">
                        <i class="bi bi-check-circle"></i> Tambah User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
