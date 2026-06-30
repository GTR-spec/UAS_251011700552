<?php
include 'partials/header.php';
include 'koneksi.php';

$row = null;

if (isset($_GET['id']) && !empty(trim($_GET['id']))) {
    $nomor_buku = $_GET['id'];
    
    $query_select = "SELECT * FROM tb_inventori WHERE nomor_buku = ?";
    $stmt_select = mysqli_prepare($koneksi, $query_select);
    
    if ($stmt_select) {
        mysqli_stmt_bind_param($stmt_select, "s", $nomor_buku);
        mysqli_stmt_execute($stmt_select);
        $result = mysqli_stmt_get_result($stmt_select);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt_select);
    }
}

if (!$row) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='katalog.php';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_buku = $_POST['nomor_buku'];
    $judul_buku      = trim($_POST['judul_buku']);
    $status_buku   = $_POST['status_buku'];
    $tgl_terbit    = $_POST['tgl_terbit'];
    $kategori_buku           = $_POST['kategori_buku'];
    $pengarang          = trim($_POST['pengarang']);

    if (!empty($_FILES['foto']['name'])) {
        $foto = $_FILES['foto']['name'];
        $tmp  = $_FILES['foto']['tmp_name'];
        
        $ext = strtolower(pathinfo($foto, PATHINFO_EXTENSION));
        $allowed_extensions = array("jpg", "jpeg", "png", "webp");

        if (in_array($ext, $allowed_extensions)) {
            $foto_baru = uniqid('INV-', true) . '.' . $ext;
            
            if (move_uploaded_file($tmp, 'uploads/' . $foto_baru)) {
                if (!empty($row['sampul']) && file_exists('uploads/' . $row['sampul'])) {
                    unlink('uploads/' . $row['sampul']);
                }

                $query_update = "UPDATE tb_inventori SET judul_buku=?, status_buku=?, tgl_terbit=?, kategori_buku=?, pengarang=?, sampul=? WHERE nomor_buku=?";
                $stmt_update  = mysqli_prepare($koneksi, $query_update);
                
                if ($stmt_update) {
                    mysqli_stmt_bind_param($stmt_update, "sssssss", $judul_buku, $status_buku, $tgl_terbit, $kategori_buku, $pengarang, $foto_baru, $nomor_buku);
                    $execute = mysqli_stmt_execute($stmt_update);
                    mysqli_stmt_close($stmt_update);
                }
            } else {
                echo "<script>alert('Gagal mengunggah sampul baru.');</script>";
                $execute = false;
            }
        } else {
            echo "<script>alert('Format file tidak didukung! Hanya diperbolehkan JPG, JPEG, PNG, dan WEBP.');</script>";
            $execute = false;
        }
    } else {
        $query_update = "UPDATE tb_inventori SET judul_buku=?, status_buku=?, tgl_terbit=?, kategori_buku=?, pengarang=? WHERE nomor_buku=?";
        $stmt_update  = mysqli_prepare($koneksi, $query_update);
        
        if ($stmt_update) {
            mysqli_stmt_bind_param($stmt_update, "ssssss", $judul_buku, $status_buku, $tgl_terbit, $kategori_buku, $pengarang, $nomor_buku);
            $execute = mysqli_stmt_execute($stmt_update);
            mysqli_stmt_close($stmt_update);
        }
    }

    if (isset($execute) && $execute) {
        echo "<script>alert('Data berhasil diubah'); window.location.href='katalog.php';</script>";
    } elseif (isset($execute)) {
        echo "<script>alert('Gagal memperbarui data buku.');</script>";
    }
}
?>

<div class="main-content">
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-lg-12">
                <header class="py-2 border-bottom mb-4">
                    <h1 class="h2">Ubah Data Katalog</h1>
                </header>
                
                <form action="" method="post" id="myForm" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nomor_buku" class="form-label">Nomor Buku</label>
                                <input type="text" name="nomor_buku" id="nomor_buku" value="<?php echo htmlspecialchars($row['nomor_buku']); ?>" class="form-control" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="judul_buku" class="form-label">Judul Buku</label>
                                <input type="text" name="judul_buku" id="judul_buku" class="form-control" value="<?php echo htmlspecialchars($row['judul_buku']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label d-block">Status Buku</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status_buku" id="status_lama" value="Lama" <?php echo ($row['status_buku'] === 'Lama') ? 'checked' : ''; ?> required>
                                    <label class="form-check-label" for="status_lama">Lama</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status_buku" id="status_baru" value="Baru" <?php echo ($row['status_buku'] === 'Baru') ? 'checked' : ''; ?> required>
                                    <label class="form-check-label" for="status_baru">Baru</label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="tgl_terbit" class="form-label">Tanggal Terbit</label>
                                <input type="date" name="tgl_terbit" id="tgl_terbit" class="form-control" value="<?php echo htmlspecialchars($row['tgl_terbit']); ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kategori_buku" class="form-label">Kategori</label>
                                <select name="kategori_buku" id="kategori_buku" class="form-control" required>
                                    <option value="">Pilih Kategori</option>
                                    <option value="Anak" <?php echo ($row['kategori_buku'] === 'Anak') ? 'selected' : ''; ?>>Anak-anak</option>
                                    <option value="Bisnis" <?php echo ($row['kategori_buku'] === 'Bisnis') ? 'selected' : ''; ?>>Bisnis</option>
                                    <option value="Pengetahuan" <?php echo ($row['kategori_buku'] === 'Pengetahuan') ? 'selected' : ''; ?>>Pengetahuan</option>
                                    <option value="Pendidikan"<?php echo ($row['kategori_buku'] === 'Pendidikan') ? 'selected' : ''; ?>>Pendidikan</option>
                                    <option value="Novel"<?php echo ($row['kategori_buku'] === 'Novel') ? 'selected' : ''; ?>>Novel</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="pengarang" class="form-label">Pengarang</label>
                                <textarea name="pengarang" id="pengarang" class="form-control" rows="4" required><?php echo htmlspecialchars($row['pengarang']); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="foto" class="form-label">Foto Sampul (Kosongkan jika tidak diganti)</label>
                                <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                                <div class="mt-3">
                                    <img id="preview" src="uploads/<?php echo htmlspecialchars($row['sampul']); ?>" alt="Preview Sampul" style="display: <?php echo (!empty($row['sampul'])) ? 'block' : 'none'; ?>; max-width: 150px;" class="img-thumbnail">
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-4 border-top pt-3">
                            <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                            <a href="katalog.php" class="btn btn-secondary px-4">Kembali</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('foto').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('preview');
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php include 'partials/footer.php'; ?>