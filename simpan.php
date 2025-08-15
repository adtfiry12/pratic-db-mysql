<?php 

include "koneksi.php";

if (isset($_POST['submit']));{

    $nis=$_POST['nis'];
    $nama=$_POST['nama'];
    $rombel=$_POST['rombel'];
    $rayon=$_POST['rayon'];
    $no_wa=$_POST['no_wa'];
}   

$query = "INSERT INTO siswa1 (nis, nama, rombel, rayon, no_wa) VALUES ('$nis', '$nama', '$rombel', '$rayon', '$no_wa')";
mysqli_query($conn, $query);

if ($query){
    echo "<script>
    alert('Data Berhasil Ditambahkan');
    document.location.href='insert.php';
    </script>";
}