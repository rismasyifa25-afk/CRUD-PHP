<?php
include ('koneksi.php');
$db = new database();

$aksi = $_GET['aksi'];
if($aksi=="tambah"){
    $db->tambah_data($_POST['nama'], $_POST['kelas'], $_POST['hobi']);
    header('location:tampil.php');
}

elseif ($aksi=="update") {
    $db->update($_POST['nis'], $_POST['nama'], $_POST['kelas'], $_POST['hobi']);
    header("location:tampil.php");
}

elseif ($aksi=="hapus") {
    $db->hapus($_GET['id']);
    header("location:tampil.php");
}


?>
<?php 
// mengaktifkan session php
session_start();
 
// menghubungkan dengan koneksi
include 'koneksi.php';
 
// menangkap data yang dikirim dari form
$email = $_POST['Email'];
$password = $_POST['password'];
 
// menyeleksi data admin dengan Email dan password yang sesuai
$data = mysqli_query($koneksi,"select * from admin where Email='$email' and password='$password'");
 
// menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($data);
 
if($cek > 0){
	$_SESSION['Email'] = $email;
	$_SESSION['status'] = "login";
	header("location:tugasbunungki/tampil.php");

}else{
	header("location:index.php?pesan=gagal");
}
?>