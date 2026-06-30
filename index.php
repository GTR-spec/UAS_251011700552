<?php 
include 'partials/header.php';
include 'koneksi.php';

$query = "SELECT * FROM tb_inventori";
$result = mysqli_query($koneksi, $query);
?>

<div class="main-content py-5">
    <div class="container mt-5">
        <h2 class="mb-4">Data Ebook</h2>
        <div class="row">
            <?php 
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) { 
                    $judul_buku = htmlspecialchars($row['judul_buku']);
                    $nomor_buku = htmlspecialchars($row['nomor_buku']);
                    $kategori_buku = htmlspecialchars($row['kategori_buku']);
                    $sampul = htmlspecialchars($row['sampul']);
            ?>
            <div class="col-md-4">
                <div class="card mb-4 shadow-sm">
                    <img src="uploads/<?php echo $sampul; ?>" class="card-img-top" 
                         alt="<?php echo $nomor_buku; ?>" style="height: 250px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $judul_buku; ?></h5>
                        <p class="card-text mb-1"><strong>Nomor buku:</strong> <?php echo $nomor_buku; ?></p>
                        <p class="card-text mb-3"><strong>Kategori:</strong> <?php echo $kategori_buku; ?></p>
                        <a href="detail.php?id=<?php echo urlencode($nomor_buku); ?>" class="btn btn-primary w-100">Detail</a>
                    </div>    
                </div>
            </div>
            <?php 
                } 
            } else { 
            ?>
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada data Ebook yang tersedia.</p>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>