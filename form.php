<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <nav>
        <a href="index.php">Home</a>
        <!-- <a href="form.php">Daftar</a> -->
        <a href="insert.php">Data Siswa</a>
    </nav>
    <div class="form">
    <h3>Formulir pendaftaran Siswa</h3>
    
    <form action="simpan.php" method="POST">
        <fieldset>
            <!-- Input NIS  -->
            <p>
                <label for="nis">NIS: </label>
                <input type="text" name="nis" placeholder="masukan NIS Anda">
            </p>

            <!-- Input Nama  -->
            <p>
                <label for="nama">NAMA: </label>
                <input type="text" name="nama" placeholder="masukan Nama Anda">
            </p>

            <!-- Input Rombel  -->
            <p>
            <label for="rombel">KELAS: </label>
            <select name="rombel" id="rombel">
                <option value="pilih">---Pilih---</option>
                <option value="X RPL 1">X RPL 1</option>
                <option value="X RPL 2">X RPL 2</option>
                <option value="X TKJ">X TKJ</option>
                <option value="XI RPL">XI RPL</option>
                <option value="XI TKJ">XI TKJ</option>
                <option value="XII RPL">XII RPL</option>
                <option value="XII TKJ 1">XII TKJ 1</option>
                <option value="XII TKJ 2">XII TKJ 2</option>
            </select>
            </p>

            <!-- input rayon  -->
            <p>
                <label for="rayon">RAYON:</label>
                <select name="rayon" id="rayon">
                    <option value="pilih">---Pilih---</option>
                    <option value="Donorojo">Donorojo</option>
                    <option value="Cluwak">Cluwak</option>
                    <option value="Tunahan">Tunahan</option>
                    <option value="wikrama">Wikrama</option>
                    <option value="Kelet">Kelet</option>
                    <option value="Keling">Keling</option>
                </select>
            </p>

            <!-- input no wa  -->
            <p>
                <label for="no_wa">NO WA:</label>
                <input type="number" placeholder="Masukan Nomor Telepon" name="no_wa">
            </p>
            
            <p>
                <input type="submit" name="submit" value="kirim">
            </p>
        </fieldset>
    </form>
    </div>
</body>
</html>