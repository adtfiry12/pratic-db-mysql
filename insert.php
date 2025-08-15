<?php 
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <nav>
        <a href="index.php">Home</a>
        <a href="form.php">Daftar</a>
        <a href="insert.php">Data Siswa</a>
    </nav>
    <div class="insert">
    <h1>Daftar Siswa SMK Wikrama 1 Jepara</h1>
    <table>
        <tr>
            <th>NIS</th>
            <th>NAMA</th>
            <th>ROMBEL</th>
            <th>RAYON</th>
            <th>NO WA</th>
            <th>ACTION</th>
        </tr>
        <?php 
        $query = "SELECT * FROM siswa1";
        $result = mysqli_query($conn, $query);
        foreach($result as $data){
        ?>
        <tr>
            <td><?=$data['nis']?></td>
            <td><?=$data['nama']?></td>
            <td><?=$data['rombel']?></td>
            <td><?=$data['rayon']?></td>
            <td><?=$data['no_wa']?></td>
            <td>
                <a href="form_edit.php?nis=<?=$data['nis'];?>">Edit</a>
                <a href="delete.php?nis=<?=$data['nis'];?>">Delete</a>
            </td>
        <?php } ?>
    </table>
    </div>
</body>
</html>