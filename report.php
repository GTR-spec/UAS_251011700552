<?php
require_once('vendor/autoload.php');
include 'koneksi.php';

$pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
$pdf->setCreator(PDF_CREATOR);
$pdf->setTitle("Laporan Data Ebook");

$pdf->setHeaderData('', 0, 'LAPORAN DATA EBOOK', "PERPUSTAKAAN ONLINE\nDicetak pada: " . date('d-m-Y'));
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

$pdf->setMargins(15, 25, 15);
$pdf->setHeaderMargin(10);
$pdf->setFooterMargin(10);

$pdf->setAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

$pdf->AddPage();

$query = "SELECT * FROM tb_inventori";
$result = mysqli_query($koneksi, $query);

$html = '<h2 style="text-align: center; color: #333;">DAFTAR ASET EBOOK</h2>';
$html .= '<table border="1" cellpadding="6" cellspacing="0" style="width: 100%; border-collapse: collapse; font-size: 10pt;">';
$html .= '<thead style="background-color: #f2f2f2; font-weight: bold; text-align: center;">
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 15%;">Nomor Buku</th>
                <th style="width: 15%;">Sampul</th>
                <th style="width: 18%;">Judul buku</th>
                <th style="width: 12%;">Status Buku</th>
                <th style="width: 12%;">Tanggal Terbit</th>
                <th style="width: 12%;">Kategori</th>
                <th style="width: 12%;">Pengarang</th>
            </tr>
          </thead>
          <tbody>';

$no = 1;
while ($row = mysqli_fetch_assoc($result)) {
    $nomor_buku   = htmlspecialchars($row['nomor_buku']);
    $judul_buku     = htmlspecialchars($row['judul_buku']);
    $status_buku  = htmlspecialchars($row['status_buku']);
    $tgl_terbit = date('d-m-Y', strtotime($row['tgl_terbit']));
    $kategori_buku   = htmlspecialchars($row['kategori_buku']);
    $pengarang  = htmlspecialchars($row['pengarang']);
    
    $gambar_file = 'uploads/' . $row['sampul'];
    $img_html = '-';
    
    if (!empty($row['sampul']) && file_exists($gambar_file)) {
        $abs_path = realpath($gambar_file);
        $img_html = '<img src="' . $abs_path . '" style="width: 70px; height: auto;">';
    }

    $warna_status_buku = ($status_buku === 'Baru') ? 'color: green;' : 'color: red;';

    $html .= '<tr>
                <td style="text-align: center; width: 4%;">' . $no++ . '</td>
                <td style="width: 15%;">' . $nomor_buku . '</td>
                <td style="text-align: center; width: 15%;">' . $img_html . '</td>
                <td style="width: 18%;">' . $judul_buku . '</td>
                <td style="text-align: center; ' . $warna_status_buku . ' width: 12%;"><strong>' . $status_buku . '</strong></td>
                <td style="text-align: center; width: 12%;">' . $tgl_terbit . '</td>
                <td style="width: 12%;">' . $kategori_buku . '</td>
                <td style="width: 12%;">' . $pengarang . '</td>
              </tr>';
}

$html .= '</tbody></table>';

$pdf->writeHTML($html, true, false, true, false, '');

$pdf->Output('laporan_ebook' . date('Ymd') . '.pdf', 'I');
?>