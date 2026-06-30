<?php 
include 'partials/header.php'; 
include 'koneksi.php';

$row = null;

if (isset($_GET['id']) && !empty(trim($_GET['id']))) {
    $id = $_GET['id'];

    $query = "SELECT * FROM tb_inventori WHERE nomor_buku = ?";
    $stmt = mysqli_prepare($koneksi, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
    }
}
?>

<div class="main-content py-5">
    <div class="container mt-5">
        <h2 class="text-center mb-4">Detail Data Ebook</h2>
        <div class="row justify-content-center">
            <div class="col-md-6">
                
                <?php if ($row): ?>
                    <div class="card mb-4 shadow-sm">
                        <img src="uploads/<?php echo htmlspecialchars($row['sampul']); ?>" class="card-img-top" 
                            alt="<?php echo htmlspecialchars($row['judul_buku']); ?>" style="height: 250px; object-fit: cover;">
                        
                        <div class="card-body">
                            <h5 class="card-title fw-bold mb-3"><?php echo htmlspecialchars($row['judul_buku']); ?></h5>
                            
                            <p class="card-text mb-2"><strong>Nomor Buku:</strong> <?php echo htmlspecialchars($row['nomor_buku']); ?></p>
                            <p class="card-text mb-2"><strong>Status:</strong> 
                                <span class="badge <?php echo ($row['status_buku'] === 'Baru') ? 'bg-success' : 'bg-danger'; ?>">
                                    <?php echo htmlspecialchars($row['status_buku']); ?>
                                </span>
                            </p>
                            <p class="card-text mb-2"><strong>Kategori:</strong> <?php echo htmlspecialchars($row['kategori_buku']); ?></p>
                            <p class="card-text mb-2"><strong>Tanggal Terbit:</strong> <?php echo date('d-m-Y', strtotime($row['tgl_terbit'])); ?></p>
                            <p class="card-text mb-3"><strong>Pengarang:</strong> <?php echo nl2br(htmlspecialchars($row['pengarang'])); ?></p>
                            
                            <a href="index.php" class="btn btn-secondary w-100">Kembali</a>
                        </div>    
                    </div>
                
                <?php else: ?>
                    <div class="alert alert-danger text-center" role="alert">
                        <h4 class="alert-heading">Data Tidak Ditemukan!</h4>
                        <p>Nomor buku tidak valid atau aset telah dihapus dari sistem.</p>
                        <hr>
                        <a href="inventaris.php" class="btn btn-danger btn-sm">Kembali ke Daftar Buku</a>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>