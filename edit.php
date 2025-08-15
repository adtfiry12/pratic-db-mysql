<?php
include "koneksi.php";

// Get data from form
$nis = $_POST['nis'];
$nama = $_POST['nama'];
$rombel = $_POST['rombel'];
$rayon = $_POST['rayon'];
$no_wa = $_POST['no_wa'];


// Update query
$query = "UPDATE siswa1 SET nama='$nama',rombel='$rombel',rayon='$rayon',no_wa='$no_wa' WHERE nis='$nis'";
$result = mysqli_query($conn, $query);

if ($conn->query($query) === TRUE) {
    echo 
    "<script>
        alert('Data Berhasil Diedit');
        document.location.href='insert.php';
    </script>";
} else {
    echo 
    "<script>
        alert('nis yang anda masukkan salah');
        document.location.href='form_edit.php';
    </script>".
    $conn->error;
}

$conn->close();
?>