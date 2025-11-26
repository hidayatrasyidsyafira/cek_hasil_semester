<?php
    require 'koneksi.php';
    if(ISSET($_POST['search'])){
 ?>
    <table class="table table-striped"> <!-- kode model tabel -->
        <thead class="alert-info">
            <tr>
                <th>NISN</th>
                <th>NAMA SISWA</th>
                <th>KELAS</th>
                <TH>NILAI SUMAITF</th>
                <th>STATUS</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $nisn = $_POST['keyword'];
                // // $query = mysqli_query($koneksi, "SELECT * FROM tbl_perolehan_bintang where nisn='$nisn'");
                // $query = mysqli_query($koneksi, "SELECT tbl_perolehan_bintang.id, tbl_perolehan_bintang.nisn, tbl_perolehan_bintang.nama, 
                // tbl_perolehan_bintang.nm_kls, tbl_perolehan_bintang.jml_bintang, tbl_perolehan_bintang.ket, tbl_perolehan_bintang.hari_ujian, tbl_photo_siswa.foto, tbl_photo_siswa.nisn, tbl_token.nisn, tbl_token.sesi 
                // FROM tbl_perolehan_bintang, tbl_photo_siswa, tbl_token 
                // WHERE tbl_photo_siswa.nisn = tbl_perolehan_bintang.nisn AND tbl_perolehan_bintang.nisn ='$nisn' AND tbl_token.nisn='$nisn'");
                
                $query = mysqli_query($koneksi,"SELECT tbl_hasil_sumatif.nisn, tbl_hasil_sumatif.hasil, tbl_hasil_sumatif.status, tbl_perolehan_bintang.nisn, tbl_perolehan_bintang.nama, tbl_perolehan_bintang.nm_kls
                FROM tbl_hasil_sumatif, tbl_perolehan_bintang WHERE tbl_hasil_sumatif.nisn = tbl_perolehan_bintang.nisn AND tbl_hasil_sumatif.nisn ='$nisn'");
                $data = mysqli_num_rows($query);

                if ($data > 0) {
                    while($fetch = mysqli_fetch_array($query)){
            ?>
                <tr>
                    <td><?php echo $fetch['nisn']?></td>
                    <td><?php echo $fetch['nama']?></td>
                    <td><?php echo $fetch['nm_kls']?></td>
                    <td><?php echo $fetch['hasil']?></td>
                    <td><?php echo $fetch['status']?></td>

                    <!-- <td><a href="" class="btn btn-sm btn-info" data-toggle="myModal" data-target="#myModal<a?php echo $data['id_siswa']; ?>">Edit</a></td>       -->
                    <!-- <td><a href="" class="btn btn-primary" id="btn-search" data-toggle="modal" data-target=".bs-example-modal-lg ">&nbsp;&nbsp; &nbsp; ABSEN &nbsp;&nbsp; &nbsp;</button>    -->
                  
                </tr>
            <?php
                    }
                }else{
                    echo "<tr><td colspan='3' class='text-danger'><center>Data siswa tidak ditemukan</center></td></tr>";
                }
            ?>              
        </tbody>
    </table>
    
    <?php
        }else{
    ?>
        
            </tbody>
        </table>
    <?php
         }
    ?>         


<!-- <select class="custom-pc" name="processor" id="processor" onChange="fun()">
            <option value=""select>Pilih Sesi</option>
            
            <option value="">1</option>
            <option value="">2</option>                
    </select>
    
    <script type='text/javascript'>
    function fun()
    {
            var e = document.getElementById("processor");
            var dspText = e.options[e.selectedIndex].text;
            var dspValue = e.options[e.selectedIndex].value;
            var pilihan_sesi = document.getElementById("pilihan_sesi")
            pilihan_sesi.value = (dspText); -->
         <!-- if(document.getElementById("processor").value!="") -->
        <!-- if(document.getElementById("pilihan_sesi").value !="Pilih Sesi")
            alert("OK");
            // document.getElementById("kartu_tes").disabled=false;
            
        else
            document.getElementById("kartu_tes").disabled=true;

    }
    </script> -->
