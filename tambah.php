<?php
include 'partials/header.php';
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_buku = trim($_POST['nomor_buku']);
    $judul_buku     = trim($_POST['judul_buku']);
    $status_buku   = $_POST['status_buku'];
    $tgl_terbit    = $_POST['tgl_terbit'];
    $kategori_buku           = $_POST['kategori_buku'];
    $pengarang           = trim($_POST['pengarang']);

    $foto       = $_FILES['file']['name'];
    $tmp        = $_FILES['file']['tmp_name'];
    $target_dir = "uploads/";

    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $ext = strtolower(pathinfo($foto, PATHINFO_EXTENSION));
    $allowed_extensions = array("jpg", "jpeg", "png", "webp");

    if (in_array($ext, $allowed_extensions)) {
        $fotoname    = uniqid('INV-', true) . '.' . $ext;
        $target_file = $target_dir . $fotoname;

        if (move_uploaded_file($tmp, $target_file)) {
            
            $query = "INSERT INTO tb_inventori (nomor_buku, judul_buku, status_buku, tgl_terbit, kategori_buku, pengarang, sampul) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt  = mysqli_prepare($koneksi, $query);

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sssssss", $nomor_buku, $judul_buku, $status_buku, $tgl_terbit, $kategori_buku, $pengarang, $fotoname);

                if (mysqli_stmt_execute($stmt)) {
                    echo "<script>alert('Data berhasil disimpan'); window.location.href='katalog.php';</script>";
                } else {
                    echo "<script>alert('Gagal menyimpan data ke database.');</script>";
                }
                mysqli_stmt_close($stmt);
            } else {
                echo "<script>alert('Gagal menyiapkan sistem database.');</script>";
            }

        } else {
            echo "<script>alert('Error: Gagal mengunggah sampul');</script>";
        }
    } else {
        echo "<script>alert('Format file tidak didukung! Hanya diperbolehkan JPG, JPEG, PNG, dan WEBP.');</script>";
    }
}
?>

<div class="main-content">
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-lg-12">
                <header class="py-2 border-bottom mb-4">
                    <h1 class="h2">Tambah Ebook</h1>
                </header>
                
                <form action="" method="post" id="myForm" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nomor_buku" class="form-label">Nomor Ebook</label>
                                <input type="text" name="nomor_buku" id="nomor_buku" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="judul_buku" class="form-label">Judul Ebook</label>
                                <input type="text" name="judul_buku" id="judul_buku" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label d-block">Status Buku</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status_buku" id="kondisi_rusak" value="Lama" required>
                                    <label class="form-check-label" for="kondisi_rusak">Lama</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status_buku" id="kondisi_normal" value="Baru" required>
                                    <label class="form-check-label" for="kondisi_normal">Baru</label>
                                </div> </div>
                            <div class="mb-3">
                                <label for="tgl_terbit" class="form-label">Tanggal Terbit</label>
                                <input type="date" name="tgl_terbit" id="tgl_terbit" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kategori_buku" class="form-label">kategori_buku</label>
                                <select name="kategori_buku" id="kategori_buku" class="form-control" required>
                                    <option value="">Pilih Kategori</option>
                                    <option value="Anak">Anak-anak</option>
                                    <option value="Bisnis">Bisnis</option>
                                    <option value="Pengetahuan">Pengetahuan</option>
                                    <option value="Pendidikan">Pendidikan</option>
                                    <option value="Novel">Novel</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="pengarang" class="form-label">Pengarang</label>
                                <textarea name="pengarang" id="pengarang" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="file" class="form-label">Foto Sampul</label>
                                <input type="file" name="file" id="file" class="form-control" accept="image/*" required>
                                <div class="mt-3">
                                    <img id="preview" src="#" alt="Preview Sampul" class="img-thumbnail" style="display: none; max-width: 150px; height: auto;">
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-4 border-top pt-3">
                            <button type="submit" class="btn btn-primary px-4">Simpan</button>
                            <a href="katalog.php" class="btn btn-secondary px-4">Kembali</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('file').addEventListener('change', function(event) {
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