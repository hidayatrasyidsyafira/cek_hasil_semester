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
    table,th,td {

        padding: 5px;
        vertical-align: top;
    }
    </style>

    <img src="image/logo.jpg" style="float: left; height: 60px">

    <div style="margin-left: 20px">
        <div style="font-size: 18px"><b>PEMERINTAH PROVINSI SULAWESI SELATAN</b></div>
        <div style="font-size: 20px"><b>DINAS PENDIDIKAN</b></div>
        <div style="font-size: 22px"><b>SMA NEGERI 9 LUWU UTARA</b></div>
    </div>
    
    <hr style="border: 0.5px solid black; margin: 10px 5px 10px 5px;">';

    $id = $_GET['id'];
    $sql_data ="SELECT tbl_perolehan_bintang.id, tbl_perolehan_bintang.nisn, tbl_perolehan_bintang.nama, tbl_perolehan_bintang.nm_kls, tbl_perolehan_bintang.jml_bintang, 
    tbl_perolehan_bintang.ket, tbl_photo_siswa.nisn, tbl_photo_siswa.foto  FROM tbl_perolehan_bintang, tbl_photo_siswa WHERE tbl_perolehan_bintang.nisn = tbl_photo_siswa.nisn AND tbl_perolehan_bintang.id ='$id'";
    $result_siswa = mysqli_query($koneksi, $sql_data);
    $data_siswa = mysqli_fetch_array($result_siswa);

    if (!$result_siswa) {
        die('Query Error :'. mysqli_error($koneksi));
    }


    $html .='
   
    <div style="font-size: 20px; margin-left: 250px;"><b><u>SURAT KETERANGAN</b></u></div>
    <h3>BIODATA SISWA</h3>
    <table width="100%">
        <tr>
            <td>NISN</td>
            <td>:</td>
            <td >'.$data_siswa['nisn'] .'</td>

            
            <td rowspan="4" align="center"><img src="photo siswa/'. $data_siswa['foto']. '" width="130px" height="150px"></td>
        </tr>
        <tr>
            <td>Nama Siswa</td>
            <td>:</td>
            <td>' . $data_siswa['nama'] .'</td>
            
        </tr>
        
        <tr>
            <td>Kelas</td>
            <td>:</td>
            <td>' . $data_siswa['nm_kls'] .'</td>
            
        </tr>
        <tr>
            <td>Jumlah Bintang</td>
            <td>:</td>
            <td>' . $data_siswa['jml_bintang'] .'</td>
            
        </tr>
    </table>';

    $html .='
         <div style="margin-left: 20px">
        <div style="font-size: 18px">Dengan melihat hasil pencapaian anda selama semeseter GENAP Tahun Pelajaran 2023/2024,
        maka dengan ini kami menyatakan <b><i>'.$data_siswa['ket'].'</b></i> dalam mata pelajaran pilihan INFORMATIKA.</div>
     ';

     $html .='
     <h3></h3>
     ';
     
    $html .='
    <div style="font-size: 18px; margin-left: 370px;"><i>Cendana Putih, '.date("d M Y").'</i></div>
    <div style="font-size: 18px; margin-left: 370px;">Guru Mapel</div>
  ';

    $html .='
        <table width="100%">             
        <tr>
           <td></td>
           <td align="right" ><img src="image/TTD.png" width="130px" height="80px"></td>
           <td></td>
           <td></td>
            <td></td>
            <td></td>
        </tr>
       
        </table>
    ';
         $html .='
         <div style="font-size: 18px; margin-left: 370px;"><b><u>NURUL HIDAYATULLAH, S.Kom.</b></u></div>
         <div style="font-size: 18px; margin-left: 370px;">NIP.19850401 202221 1 021</div>
     ';

      $html .='

      <h3><b><i>Catatan</i></b></h3>
        <div style="font-size: 18px">Siswa yang dinyatakan bebas Tes/Ujian, agar kiranya surat keterangan ini 
        dikumpul sebelum H-2 pelaksanaan Ujian. </div>
     
       
     ';

    
    $dompdf->loadHtml($html);
   
    $dompdf->set_option('isRemoteEnabled',true);
    $dompdf->setPaper('A4', 'portrait'); // (Optional) Setup the paper size and orientation
    $dompdf->render(); // Render the HTML as PDF
    $dompdf->stream('print-details.pdf',['Attachment'=>false]); // Output the generated PDF to Browser


?>
    