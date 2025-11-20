<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <div style=" margin: auto; background-color: #1d232a; width: 500px; padding: 12px 12px; border-radius: 6px;">
        <form method="post">
            <h1 style="color: white; text-align: center;">Input Buku Tamu</h1>
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <div style="display: flex; flex-direction: row; gap: 38px;">
                    <label for="nama" style="color: white;">Nama</label>
                    <input type="text" name="nama" id="nama" style="width: 400px;">
                </div>
                <div style="display: flex; flex-direction: row; gap: 38px;">
                    <label for="email" style="color: white;">Email</label>
                    <input type="text" name="email" id="email" style="width: 400px;">
                </div>
                <div style="display: flex; flex-direction: row; gap: 12px;">
                    <label for="komentar" style="color: white;">Komentar</label>
                    <input type="text" name="komentar" id="komentar" style="height: 64px; width: 400px;">
                </div>
                <div style="display: flex; flex-direction: row; gap:12px; margin-left: 76px; justify-content: space-between;">
                    <button type="submit" name="Submit" style="background-color: #00d3bb; color: #084d49; border-radius: 6px; width: 60px; height: 30px;">Submit</button>
                    <button type="reset" name="Reset" style="background-color: #00d3bb; color: #084d49; border-radius: 6px; width: 60px; height: 30px; margin-right: 12px;">Reset</button>
                </div>
            </div>
        </form>
    </div>

    <?php
    include('database.php');

    if (isset($_POST['Submit'])) {
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $komentar = $_POST['komentar'];

        $sql = mysqli_query($koneksi, "INSERT INTO tamu(nama,email,komentar,date_created)
    VALUES ('$nama', '$email', '$komentar', NOW())");

        if ($sql) {
            echo "Terimakasih telah mengisi buku tamu <br>";
            echo "<a href=list.php>Tampilkan list tamu</a>";
        } else {
            echo "Proses input buku tamu, gagal";
        }
    }
    ?>


</body>

</html>