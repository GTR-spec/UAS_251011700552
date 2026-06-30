<?php 
include 'partials/header.php'; 
include 'koneksi.php';

$query = "SELECT * FROM tb_inventori";
$result = mysqli_query($koneksi, $query);
?>

<div class="main-content">
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-lg-12">
   
                <header class="d-flex justify-content-between align-items-center py-3 mb-3 border-bottom">
                    <h1 class="h2 mb-0">Katalog Data Ebook</h1>
                    <div>
                        <a href="tambah.php" class="btn btn-primary">
                            <i class="fa-solid fa-plus me-1"></i> Tambah Ebook
                        </a>
                        <a href="report.php" class="btn btn-danger" target="_blank">
                            <i class="fa-solid fa-file-pdf me-1"></i> Cetak PDF
                        </a>
                    </div>
                </header>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered w-100" id="tabel_inventoris">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 15%;">Sampul</th>
                                <th>Nomor Buku</th>
                                <th>Judul Buku</th>
                                <th>Status Buku</th>
                                <th>Tanggal Terbit</th>
                                <th>Kategori Buku</th>
                                <th>Pengarang</th>
                                <th style="width: 12%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result)) {
                                $id_encode   = urlencode($row['nomor_buku']);
                                $nomor_buku      = htmlspecialchars($row['nomor_buku']);
                                $judul_buku = htmlspecialchars($row['judul_buku']);
                                $status_buku     = htmlspecialchars($row['status_buku']);
                                $tgl_terbit    = htmlspecialchars($row['tgl_terbit']);
                                $kategori_buku      = htmlspecialchars($row['kategori_buku']);
                                $pengarang      = htmlspecialchars($row['pengarang']);
                                $sampul      = htmlspecialchars($row['sampul']);
                            ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <img src="uploads/<?php echo $sampul; ?>" alt="<?php echo $judul_buku; ?>" class="img-thumbnail" style="max-width: 80px; height: auto;">
                                    </td>
                                    <td><?php echo $nomor_buku; ?></td>
                                    <td><?php echo $judul_buku; ?></td>
                                    <td>
                                        <span class="badge <?php echo ($status_buku == 'Baru') ? 'bg-success' : 'bg-danger'; ?>">
                                            <?php echo $status_buku; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $tgl_terbit; ?></td>
                                    <td><?php echo $kategori_buku; ?></td>
                                    <td><?php echo $pengarang; ?></td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="edit.php?id=<?php echo $id_encode; ?>" class="btn btn-sm btn-warning">Edit</a> 
                                            <a href="hapus.php?id=<?php echo $id_encode; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php 
                            } 
                            ?>
                        </tbody>
                    </table>        
                </div>

            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    if ($.fn.DataTable) {
        $('#tabel_inventoris').DataTable({
            "responsive": true,
            "language": {
                "url": "https://cdn.datatables.net/plug-ins/1.13.4/i18n/id.json"
            }
        });
    }
});
</script>

<?php include 'partials/footer.php'; ?>