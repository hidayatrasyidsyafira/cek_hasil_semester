<link href="sweetalert.css" rel="stylesheet" type="text/css"/>
    <script src="sweet-alert.min.js" type="text/javascript"></script>

<?php
include 'koneksi.php';
                        // If submit button is clicked
                        
                        if (isset($_POST['submit']))
                        {
                          // get name from the form when submitted
                          $name = $_POST['name'];   
                          $nisn = $_POST['nisn'];   
                          $kls = $_POST['kls']; 
                          $cek_status = 'Belum diperiksa';                    
 
                          if (isset($_FILES['pdf_file']['name'])) 
                          {   
                          // If the ‘pdf_file’ field has an attachment
                            $file_name = $_FILES['pdf_file']['name'];
                            $file_tmp = $_FILES['pdf_file']['tmp_name'];
                            
                           $cek_data = mysqli_query($koneksi,"SELECT * FROM tbl_upload_pdf WHERE nisn='$nisn'");
                           $cek = mysqli_num_rows($cek_data);

                           if ($cek > 0) {
                                echo "
                                <script type='text/javascript'>
                                setTimeout(function () { 
                                    swal('OPPS', 'Tugas yang Anda upload sudah ada', 'error')
                                },10); 
                                window.setTimeout(function(){ 
                                window.location.replace('lihat_tugas_pdf.php');
                                } ,3000); 
                                </script>";
                           }else{


                            // Move the uploaded pdf file into the pdf folder
                            move_uploaded_file($file_tmp,"./pdf/".$file_name);
                            // Insert the submitted data from the form into the table
                            $insertquery = 
                            "INSERT INTO tbl_upload_pdf(nisn,nama,kls,nama_file,cek) VALUES('$nisn','$name','$kls','$file_name','$cek_status')";
                             
                            // Execute insert query
                            $iquery = mysqli_query($koneksi, $insertquery);      
 
                                if ($iquery)

                              
                               {       
                                
                                echo "
                                <script type='text/javascript'>
                                 setTimeout(function () { 
                                    swal('UPLOAD SUKSES', 'Tugas Berhasil diUpload', 'success')
                                 },10); 
                                 window.setTimeout(function(){ 
                                  window.location.replace('lihat_tugas_pdf.php');
                                 } ,3000); 
                                </script>";

                                }else{
                                    echo "
                                        <script type='text/javascript'>
                                            setTimeout(function () {
                                                swal('UPLOAD GAGAL', 'Gagal Upload Tugas', 'error')
                                            },10); 
                                            window.setTimeout(function(){ 
                                                window.location.replace('upload_pdf.php');
                                            } ,3000); 
                                        </script>";
                                }
                                
                    ?>                                              
                                
                                 

                                <?php
                                }
                            }
                     
                        }
                    ?>