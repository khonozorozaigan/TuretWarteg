<?php
include "proses/cek_akses.php";

// Cek akses ke halaman menu
require_akses('menu');

// Get all products with category
$query_produk = "SELECT p.*, k.nama_kategori 
                 FROM tb_produk p 
                 LEFT JOIN tb_kategori k ON p.id_kategori = k.id_kategori 
                 ORDER BY p.id_produk DESC";
$result_produk = mysqli_query($conn, $query_produk);

// Get all categories for dropdown
$query_kategori = "SELECT * FROM tb_kategori ORDER BY nama_kategori";
$result_kategori = mysqli_query($conn, $query_kategori);

// Show message
if (isset($_SESSION['message'])) {
    echo '<div class="alert alert-' . $_SESSION['message_type'] . ' alert-dismissible fade show" role="alert">
            ' . $_SESSION['message'] . '
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

$level = isset($hasil['level']) ? $hasil['level'] : 0;
?>

<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #541A1A; color: white;">
            <span><i class="bi bi-cup-hot-fill me-2"></i>Daftar Menu Produk</span>
            <!-- Hanya Admin yang bisa tambah produk -->
            <?php if(has_akses('menu_tambah')): ?>
            <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
                <i class="bi bi-plus-circle"></i> Tambah Produk
            </button>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <!-- Product Grid View -->
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php while($produk = mysqli_fetch_array($result_produk)): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <img src="<?php echo !empty($produk['gambar']) ? '/TuretCoffe/gambar/img.php?f='.urlencode($produk['gambar']) : 'https://placehold.co/300x200/541A1A/white?text=Kopi'; ?>" 
                             class="card-img-top" alt="<?php echo $produk['nama_produk']; ?>" 
                             style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $produk['nama_produk']; ?></h5>
                            <p class="card-text text-muted small"><?php echo $produk['nama_kategori'] ?? 'Tanpa Kategori'; ?></p>
                            <p class="card-text"><?php echo substr($produk['deskripsi'], 0, 100) . '...'; ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="text-primary">Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></h6>
                                <span class="badge <?php echo $produk['stok'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                                    Stok: <?php echo $produk['stok']; ?>
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex gap-2">
                                <!-- Tombol Detail & Beli - Redirect ke halaman detail produk -->
                                <?php if(has_akses('detail_produk')): ?>
                                <a href="/TuretCoffe/detail_produk?id=<?php echo $produk['id_produk']; ?>" 
                                   class="btn btn-primary btn-sm flex-grow-1" style="background-color: #541A1A; border-color: #541A1A;">
                                    <i class="bi bi-eye"></i> Detail & Beli
                                </a>
                                <?php endif; ?>
                                
                                <!-- Edit & Delete - Hanya Admin -->
                                <?php if(has_akses('menu_edit')): ?>
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" 
                                        data-bs-target="#modalEditProduk<?php echo $produk['id_produk']; ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <?php endif; ?>
                                
                                <?php if(has_akses('menu_hapus')): ?>
                                <form action="proses/crud_produk.php" method="post" class="d-inline" 
                                      onsubmit="return confirm('Yakin hapus produk ini?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id_produk" value="<?php echo $produk['id_produk']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Modal Edit Produk - Hanya Admin -->
                <?php if(has_akses('menu_edit')): ?>
                <div class="modal fade" id="modalEditProduk<?php echo $produk['id_produk']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="proses/crud_produk.php" method="post" enctype="multipart/form-data" 
                                  onsubmit="this.querySelector('button[type=submit]').disabled = true; this.querySelector('button[type=submit]').innerHTML = '<i class=\'bi bi-spinner bi-spin\'></i> Menyimpan...';">
                                <div class="modal-header" style="background-color: #541A1A; color: white;">
                                    <h5 class="modal-title">Edit Produk</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="action" value="edit">
                                    <input type="hidden" name="id_produk" value="<?php echo $produk['id_produk']; ?>">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Nama Produk</label>
                                        <input type="text" name="nama_produk" class="form-control" 
                                               value="<?php echo $produk['nama_produk']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Kategori</label>
                                        <select name="id_kategori" class="form-control">
                                            <?php 
                                            $kat_query = mysqli_query($conn, "SELECT * FROM tb_kategori ORDER BY nama_kategori");
                                            while($kat = mysqli_fetch_array($kat_query)): 
                                            ?>
                                            <option value="<?php echo $kat['id_kategori']; ?>" 
                                                <?php echo ($produk['id_kategori'] == $kat['id_kategori']) ? 'selected' : ''; ?>>
                                                <?php echo $kat['nama_kategori']; ?>
                                            </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Harga</label>
                                        <input type="number" name="harga" class="form-control" 
                                               value="<?php echo $produk['harga']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Stok</label>
                                        <input type="number" name="stok" class="form-control" 
                                               value="<?php echo $produk['stok']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi</label>
                                        <textarea name="deskripsi" class="form-control" rows="3"><?php echo $produk['deskripsi']; ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Gambar</label>
                                        <input type="file" name="gambar" class="form-control" accept="image/*">
                                        <?php if(!empty($produk['gambar'])): ?>
                                        <small class="text-muted">Gambar saat ini: <?php echo $produk['gambar']; ?></small>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Varian Produk -->
                                    <div class="mb-3">
                                        <label class="form-label">Varian Produk (Berat & Harga Tambahan)</label>
                                        <div id="varian_container_edit<?php echo $produk['id_produk']; ?>">
                                            <?php 
                                            $varian_query = mysqli_query($conn, "SELECT * FROM tb_produk_varian WHERE id_produk = {$produk['id_produk']}");
                                            $varian_count = mysqli_num_rows($varian_query);
                                            if ($varian_count > 0) {
                                                while($varian = mysqli_fetch_array($varian_query)) {
                                            ?>
                                            <div class="row g-2 mb-2 varian-row">
                                                <div class="col-4">
                                                    <input type="text" name="varian_berat[]" class="form-control" placeholder="Contoh: 150g" value="<?php echo $varian['varian_berat']; ?>">
                                                </div>
                                                <div class="col-4">
                                                    <input type="number" name="harga_tambahan[]" class="form-control" placeholder="Harga Tambahan" value="<?php echo $varian['harga_tambahan']; ?>">
                                                </div>
                                                <div class="col-3">
                                                    <input type="number" name="stok_varian[]" class="form-control" placeholder="Stok" value="<?php echo $varian['stok']; ?>">
                                                </div>
                                                <div class="col-1">
                                                    <button type="button" class="btn btn-danger btn-sm remove-varian">×</button>
                                                </div>
                                            </div>
                                            <?php 
                                                }
                                            } else {
                                            ?>
                                            <div class="row g-2 mb-2 varian-row">
                                                <div class="col-4">
                                                    <input type="text" name="varian_berat[]" class="form-control" placeholder="Contoh: 150g">
                                                </div>
                                                <div class="col-4">
                                                    <input type="number" name="harga_tambahan[]" class="form-control" placeholder="Harga Tambahan" value="0">
                                                </div>
                                                <div class="col-3">
                                                    <input type="number" name="stok_varian[]" class="form-control" placeholder="Stok" value="0">
                                                </div>
                                                <div class="col-1">
                                                    <button type="button" class="btn btn-danger btn-sm remove-varian">×</button>
                                                </div>
                                            </div>
                                            <?php } ?>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-secondary mt-2 add-varian" data-target="varian_container_edit<?php echo $produk['id_produk']; ?>">
                                            <i class="bi bi-plus"></i> Tambah Varian
                                        </button>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary" style="background-color: #541A1A; border-color: #541A1A;">
                                        Update Produk
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
    
    <!-- Category Management - Hanya Admin -->
    <?php if(has_akses('menu_tambah')): ?>
    <div class="card mt-4">
        <div class="card-header" style="background-color: #541A1A; color: white;">
            <i class="bi bi-tags-fill me-2"></i>Manajemen Kategori
        </div>
        <div class="card-body">
            <form action="proses/crud_produk.php" method="post" class="row g-3 mb-3" 
                  onsubmit="this.querySelector('button[type=submit]').disabled = true; this.querySelector('button[type=submit]').innerHTML = '<i class=\'bi bi-spinner bi-spin\'></i> Menyimpan...';">
                <input type="hidden" name="action" value="add_category">
                <div class="col-md-4">
                    <input type="text" name="nama_kategori" class="form-control" placeholder="Nama Kategori" required>
                </div>
                <div class="col-md-5">
                    <input type="text" name="deskripsi" class="form-control" placeholder="Deskripsi Kategori">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn w-100" style="background-color: #541A1A; color: white;">
                        Tambah Kategori
                    </button>
                </div>
            </form>
            
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $kat_query = mysqli_query($conn, "SELECT * FROM tb_kategori ORDER BY id_kategori DESC");
                        while($kat = mysqli_fetch_array($kat_query)): 
                        ?>
                        <tr>
                            <td><?php echo $kat['id_kategori']; ?></td>
                            <td><?php echo $kat['nama_kategori']; ?></td>
                            <td><?php echo $kat['deskripsi']; ?></td>
                            <td>
                                <form action="proses/crud_produk.php" method="post" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus kategori ini?')">
                                    <input type="hidden" name="action" value="delete_category">
                                    <input type="hidden" name="id_kategori" value="<?php echo $kat['id_kategori']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <div style="height: 20px;"></div>
</div>

<!-- Modal Tambah Produk - Hanya Admin -->
<?php if(has_akses('menu_tambah')): ?>
<div class="modal fade" id="modalTambahProduk" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="proses/crud_produk.php" method="post" enctype="multipart/form-data"
                  onsubmit="this.querySelector('button[type=submit]').disabled = true; this.querySelector('button[type=submit]').innerHTML = '<i class=\'bi bi-spinner bi-spin\'></i> Menyimpan...';">
                <div class="modal-header" style="background-color: #541A1A; color: white;">
                    <h5 class="modal-title">Tambah Produk Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="id_kategori" class="form-control">
                            <option value="">Pilih Kategori</option>
                            <?php 
                            $kat_query = mysqli_query($conn, "SELECT * FROM tb_kategori ORDER BY nama_kategori");
                            while($kat = mysqli_fetch_array($kat_query)): 
                            ?>
                            <option value="<?php echo $kat['id_kategori']; ?>">
                                <?php echo $kat['nama_kategori']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                    </div>
                    
                    <!-- Varian Produk -->
                    <div class="mb-3">
                        <label class="form-label">Varian Produk (Berat & Harga Tambahan)</label>
                        <div id="varian_container_add">
                            <div class="row g-2 mb-2 varian-row">
                                <div class="col-4">
                                    <input type="text" name="varian_berat[]" class="form-control" placeholder="Contoh: 150g">
                                </div>
                                <div class="col-4">
                                    <input type="number" name="harga_tambahan[]" class="form-control" placeholder="Harga Tambahan" value="0">
                                </div>
                                <div class="col-3">
                                    <input type="number" name="stok_varian[]" class="form-control" placeholder="Stok" value="0">
                                </div>
                                <div class="col-1">
                                    <button type="button" class="btn btn-danger btn-sm remove-varian">×</button>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-secondary mt-2 add-varian" data-target="varian_container_add">
                            <i class="bi bi-plus"></i> Tambah Varian
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn" style="background-color: #541A1A; color: white;">
                        Tambah Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Script untuk Varian -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Fungsi untuk menambah varian
    document.querySelectorAll('.add-varian').forEach(function(btn) {
        btn.addEventListener('click', function() {
            let targetId = this.dataset.target;
            let container = document.getElementById(targetId);
            if (!container) return;
            
            let row = document.createElement('div');
            row.className = 'row g-2 mb-2 varian-row';
            row.innerHTML = `
                <div class="col-4">
                    <input type="text" name="varian_berat[]" class="form-control" placeholder="Contoh: 150g">
                </div>
                <div class="col-4">
                    <input type="number" name="harga_tambahan[]" class="form-control" placeholder="Harga Tambahan" value="0">
                </div>
                <div class="col-3">
                    <input type="number" name="stok_varian[]" class="form-control" placeholder="Stok" value="0">
                </div>
                <div class="col-1">
                    <button type="button" class="btn btn-danger btn-sm remove-varian">×</button>
                </div>
            `;
            container.appendChild(row);
            
            row.querySelector('.remove-varian').addEventListener('click', function() {
                if (container.querySelectorAll('.varian-row').length > 1) {
                    row.remove();
                }
            });
        });
    });
    
    // Fungsi untuk menghapus varian
    document.querySelectorAll('.remove-varian').forEach(function(btn) {
        btn.addEventListener('click', function() {
            let container = this.closest('#varian_container_add') || this.closest('[id^="varian_container_edit"]');
            if (container && container.querySelectorAll('.varian-row').length > 1) {
                this.closest('.varian-row').remove();
            }
        });
    });
});
</script>

<style>
/* Styling untuk card produk */
.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
}

.card-img-top {
    transition: transform 0.3s ease;
}
.card:hover .card-img-top {
    transform: scale(1.05);
}

/* Styling untuk tombol */
.btn-primary {
    background-color: #541A1A !important;
    border-color: #541A1A !important;
}
.btn-primary:hover {
    background-color: #3a1212 !important;
    border-color: #3a1212 !important;
}

.btn-success {
    background-color: #28a745 !important;
    border-color: #28a745 !important;
}
.btn-success:hover {
    background-color: #1e7e34 !important;
    border-color: #1e7e34 !important;
}

/* Badge stok */
.badge {
    font-weight: 500;
    padding: 0.4rem 0.8rem;
}

/* Modal header */
.modal-header {
    border-bottom: none;
    border-radius: 10px 10px 0 0;
}

/* Card footer */
.card-footer {
    background-color: transparent !important;
    border-top: 1px solid rgba(0,0,0,0.05);
}

/* Responsive */
@media (max-width: 768px) {
    .row-cols-md-3 > * {
        flex: 0 0 50%;
        max-width: 50%;
    }
}

@media (max-width: 576px) {
    .row-cols-md-3 > * {
        flex: 0 0 100%;
        max-width: 100%;
    }
}
</style>