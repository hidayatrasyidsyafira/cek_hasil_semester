	
	<link href="sweetalert.css" rel="stylesheet" type="text/css"/>
    <script src="sweet-alert.min.js" type="text/javascript"></script>
	
		<?php 
		include 'koneksi.php';
		if($_POST['upload']){
			$ekstensi_diperbolehkan	= array('png','jpg');
			$nama = $_FILES['file']['name'];
			$x = explode('.', $nama);
			$ekstensi = strtolower(end($x));
			$ukuran	= $_FILES['file']['size'];
			$file_tmp = $_FILES['file']['tmp_name'];	
 
			if(in_array($ekstensi, $ekstensi_diperbolehkan) === true){
				if($ukuran < 1044070){			
					move_uploaded_file($file_tmp, 'uploads/'.$nama);
					$query = mysqli_query($koneksi,"INSERT INTO tbl_upload VALUES(NULL, '$nama')");
					if($query){
						echo "
                        <script type='text/javascript'>
                         setTimeout(function () { 
                            swal('UPLOAD SUKSES', 'Tugas Berhasil diUpload', 'success')
                         },10); 
                         window.setTimeout(function(){ 
                          window.location.replace('lihat_tugas.php');
                         } ,3000); 
                        </script>";


					}else{
						echo "
							<script type='text/javascript'>
								setTimeout(function () {
									swal('UPLOAD GAGAL', 'Gagal Upload Tugas', 'error')
								},10); 
								window.setTimeout(function(){ 
									window.location.replace('upload.php');
								} ,3000); 
							</script>";
					}
				}else{
					echo "
							<script type='text/javascript'>
								setTimeout(function () {
									swal('UPLOAD GAGAL', 'Ukuran File Terlalu Besar', 'error')
								},10); 
								window.setTimeout(function(){ 
									window.location.replace('upload.php');
								} ,3000); 
							</script>";
				}
			}else{
				echo "
							<script type='text/javascript'>
								setTimeout(function () {
									swal('UPLOAD GAGAL', 'File yang dipilih tidak sesuai', 'error')
								},10); 
								window.setTimeout(function(){ 
									window.location.replace('upload.php');
								} ,3000); 
							</script>";
			}
		}
		?>