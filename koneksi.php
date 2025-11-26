<?php
 $host = "localhost";
 $user = "hidayat";
 $pass = "cahayailahi";
 $db = "db_absensi";
 $koneksi = mysqli_connect($host,$user,$pass,$db);

 if(!$koneksi) {
  die("Koneksi dengan database gagal: ".mysql_connect_error());
 }
?>