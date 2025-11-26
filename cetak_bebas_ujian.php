<?php

require_once('dompdf/dompdf_config.inc.php');

 include 'koneksi.php';
//  $nisn = $_GET['nisn'];

// $user = mysqli_query("select * from daftar WHERE nomor='$nomor';");
//  $db=mysql_query("SELECT * FROM daftar WHERE nomor='$nomor' ");
//  $data = mysql_fetch_array($db);

$sql = mysqli_query($koneksi,"SELECT * FROM tbl_perolehan_bintang");
$user = mysqli_fetch_assoc($sql);

$nisn = $user['nisn'];
 $nama = $user['nama'];

// syntax untuk membuat tampilan data di pdf
 $html =
 '<html><body>'.
 '<center> Terimakasih <b>'.$nama.'</b> Telah mendaftar di sini.'.
 '<p>Alamat anda di <b>'.$nisn.'</b></p>'.
 '</center></body></html>';

$dompdf = new dompdf();
 $dompdf->load_html($html); //biar bisa terbaca htmlnya
 $dompdf->render();
 $dompdf->stream('Data_'.$nama.'pdf', array("Attachment"=>0)); //untuk pemberian nama

?>