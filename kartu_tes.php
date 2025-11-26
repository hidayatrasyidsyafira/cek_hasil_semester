<?php

include('koneksi.php');
// require 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;
use Dompdf\Options;
require 'dompdf/vendor/autoload.php';
$options = new Options();
$options->set('chroot', realpath(''));

$dompdf = new Dompdf($options);

$html = '<style>
        div {
        width:200px;
        height: 50px;
        }
        .garis_tepi1 {
        border: 2px solid black;
        }
        .garis_tepi2 {
        border: 10px dotted blue;
        }
        </style>
  ';

    $id = $_GET['id'];
    $sql_data ="SELECT tbl_perolehan_bintang.id, tbl_perolehan_bintang.nisn, tbl_perolehan_bintang.nama, tbl_perolehan_bintang.nm_kls, tbl_perolehan_bintang.jml_bintang, 
    tbl_perolehan_bintang.ket, tbl_photo_siswa.nisn, tbl_photo_siswa.foto, tbl_token.token, tbl_token.sesi  FROM tbl_perolehan_bintang, tbl_photo_siswa, tbl_token WHERE tbl_perolehan_bintang.nisn = tbl_photo_siswa.nisn AND tbl_token.nisn = tbl_perolehan_bintang.nisn AND tbl_perolehan_bintang.id ='$id'";
    $result_siswa = mysqli_query($koneksi, $sql_data);
    $data_siswa = mysqli_fetch_array($result_siswa);
    $result_siswa = mysqli_query($koneksi, $sql_data);
    $data_siswa = mysqli_fetch_array($result_siswa);

    if (!$result_siswa) {
        die('Query Error :'. mysqli_error($koneksi));
    }


    $html .='
    <table class="garis_tepi1" width="70%">
    <tr
        <th colspan="4" align="center"><img src="image/logo.jpg"  width="70px" height="60px"></th>
    </tr>
    <tr>
        <th colspan="4" align="center">PEMERINTAH PROVINSI SULAWESI SELATAN</br>
        DINAS PENDIDIKAN</br>
        SMA NEGERI 9 LUWU UTARA
        <hr style="border: 0.5px solid black; margin: 8px 5px 8px 5px;">
        </th>
    </tr>
    <tr>
        <th colspan="4">KARTU UJIAN SUMATIF</br>
         TP.2023/2024</th>
    </tr>
    <tr>
        <th colspan="1">SESI : '.$data_siswa['sesi'].'</th>
    </tr>
    <tr>
        <td>NISN</td>
        <td width="1px">:</td>
        <td>' .$data_siswa['nisn'].'</td>
        <td rowspan="4" align="center"><img src="photo siswa/'. $data_siswa['foto']. '" width="130px" height="150px"></td>
    </tr>
    <tr>
        <td >Nama Siswa</td>
        <td>:</td>
        <td>'.$data_siswa['nama'].'</td>
        
    </tr>
    <tr>
        <td>Kelas</td>
        <td>:</td>
        <td>'.$data_siswa['nm_kls'].'</td>
        
    </tr>
    <tr>
        <td>Token</td>
        <td>:</td>
        <td>'.$data_siswa['token'].'</td>
        
    </tr>    
</table>
    ';

   

    
    $dompdf->loadHtml($html);
   
    $dompdf->set_option('isRemoteEnabled',true);
    $dompdf->setPaper('A4', 'portrait'); // (Optional) Setup the paper size and orientation
    $dompdf->render(); // Render the HTML as PDF
    $dompdf->stream('print-details.pdf',['Attachment'=>false]); // Output the generated PDF to Browser


?>
    