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
                <th>STATUS</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $nisn = $_POST['keyword'];
                // $query = mysqli_query($koneksi, "SELECT * FROM tbl_perolehan_bintang where nisn='$nisn'");
                $query = mysqli_query($koneksi, "SELECT tbl_perolehan_bintang.id, tbl_perolehan_bintang.nisn, tbl_perolehan_bintang.nama, 
                tbl_perolehan_bintang.nm_kls, tbl_perolehan_bintang.jml_bintang, tbl_perolehan_bintang.ket, tbl_perolehan_bintang.hari_ujian, tbl_photo_siswa.foto, tbl_photo_siswa.nisn, tbl_token.nisn, tbl_token.sesi 
                FROM tbl_perolehan_bintang, tbl_photo_siswa, tbl_token 
                WHERE tbl_photo_siswa.nisn = tbl_perolehan_bintang.nisn AND tbl_perolehan_bintang.nisn ='$nisn' AND tbl_token.nisn='$nisn'");
                $data = mysqli_num_rows($query);

                if ($data > 0) {
                    while($fetch = mysqli_fetch_array($query)){
            ?>
                <tr>
                    <td><?php echo $fetch['nisn']?></td>
                    <td><?php echo $fetch['nama']?></td>
                    <td><?php echo $fetch['nm_kls']?></td>
                    <!-- <td><a href="" class="btn btn-sm btn-info" data-toggle="myModal" data-target="#myModal<a?php echo $data['id_siswa']; ?>">Edit</a></td>       -->
                    <!-- <td><a href="" class="btn btn-primary" id="btn-search" data-toggle="modal" data-target=".bs-example-modal-lg ">&nbsp;&nbsp; &nbsp; ABSEN &nbsp;&nbsp; &nbsp;</button>    -->
                    <td>
<!-- Button untuk modal -->
<a href="" type="button" class="btn btn-primary btn-md" data-toggle="modal" data-target="#myModal<?php echo $fetch['nisn']; ?>">Cek Status Ujian</a>
<!-- <a target="_blank" href="tampilkan-pdf.php" class="btn btn-sm btn-primary"> <i class="fa fa-file-pdf-o"></i> Print  Details</a> -->
<!-- <a target="_blank" href="tampilkan-pdf.php?id=<a?php echo $fetch['nisn']?>" class="btn btn-sm btn-primary"> <i class="fa fa-file-pdf-o"></i> Print  Details</a>    -->
<!--============================== BAGIAN MODAL ========================================--> 
<!-- Modal -->
<div class="modal fade" id="myModal<?php echo $fetch['nisn']; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="MyPopup">NISN : <?php echo $fetch['nisn']; ?></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
                                                    </button>
      </div>
      <div class="modal-body">
         <form>
         <table>
         <center>
                <span class="info-box-icon"><img class="" src='photo siswa/<?php echo $fetch['foto']; ?>' height='140' width='140'  class=img-circle profile_img> 
                    </center>   
                    </br>
              <tr>
                <td>Nama Lengkap</td>
                <td>:</td>
                <td><label for=""><?php echo $fetch['nama']; ?></label>
              </tr>

              <tr>
                <td>Kelas</td>
                <td>:</td>
                <td><label for=""><?php echo $fetch['nm_kls']; ?></label>
              </tr>

              <tr>
                <td>Perolehan Bintang</td>
                <td>:</td>
                <td><label for=""><?php echo $fetch['jml_bintang']; ?></label>

              </tr>
              <tr>
                  <input type="hidden" name="sesi_asli" id="sesi_asli" value="<?php echo $fetch['sesi'];?>"></td>     
                  <input type="hidden" name="ket" id ="ket" value="<?php echo $fetch['ket'];?>"></td>
                  <input type="hidden" name="tanggal_ujian" id="tanggal_ujian" value="<?php echo $fetch['hari_ujian'];?>"></td>
                  <input type="hidden" name="tanggal_sekarang" id="tanggal_sekarang" value=" 
                    <?php
                      date_default_timezone_set("Asia/Makassar");

                      
                      echo Date('d-m-Y'); 
                    ?>">  
                   <!-- <input type="text" name="pilihan_sesi" id="pilihan_sesi"></td>   -->
                  
                  </td>

              </tr>
              

            </table>
                   </form>

      </div>
      <div class="modal-footer"> 
      <!-- <a href="bukti_pdf.php" target="_blank" class="btn btn-success" id="tes_pdf"><i class="fa fa-file-pdf-o"></i> &nbsp DOWNLOAD</a> -->
      <a target="_blank" href="surat_ket_pdf.php?id=<?php echo $fetch['id']?>"><button id="bukti_ket"  class="btn btn-sm btn-primary"> Download Bebas Tes</button></a>   
      <a target="_blank" href="kartu_tes.php?id=<?php echo $fetch['id']?>"><button id="kartu_tes" class="btn btn-sm btn-info"> Download Kartu Tes</button></a> 
      <!-- <button id="myButton">Click me!</button>       -->
     
      <script>
        $(document).ready(function(){
          var ket = $('#ket').val().trim();
          
          if(ket == 'BEBAS TES'){
            // document.getElementById("kartu").style.visibility="hidden";
            const button = document.getElementById("kartu_tes");
            button.disabled = true; //tombol kartu tes dinonakatifkan

            document.getElementById("pilih").style.visibility="hidden";

          }else{
            // document.getElementById("kartu").style.visibility="show";
            // document.getElementById("bukti").style.visibility="hidden";
            const button = document.getElementById("bukti_ket");
            button.disabled = true;
        }}) ;
    </script> 

    <script>
        $(document).ready(function(){
          var tanggal_ujian = $('#tanggal_ujian').val().trim();
          var tanggal_sekarang = $('#tanggal_sekarang').val().trim();
          var sesi_asli = $('#sesi_asli').val().trim();
          var pilihan_sesi = $('#pilihan_sesi').val().trim();
          
        if(tanggal_sekarang == tanggal_ujian && sesi_asli == pilihan_sesi) {
            const button = document.getElementById("kartu_tes");
            button.disabled = false; //tombol dinonaktifkan
          }else{
            const button = document.getElementById("kartu_tes");
            button.disabled = true;
          }}) ;
     </script> 

    </div>
  </div>
</div>
<!--============================== SAMPAI DISNI BAGIAN MODAL ========================================--> 
</td> 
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
