<?php
include "koneksi.php";

// Get the ID of the record to delete
$nis = $_GET['nis'];

// SQL to delete a record
$query = "DELETE FROM siswa1 WHERE nis=$nis";
$result = mysqli_query($conn, $query);

if ($conn->query($query) === TRUE) {
    echo 
    "<script>
        alert('Data Berhasil Dihapus');
        document.location.href='insert.php';
    </script>";
}else{
    echo "Error: " . $query . "<br>" . $conn->error;
}

$conn->close();
?>