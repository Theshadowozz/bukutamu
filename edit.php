<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php
    include('database.php');
    
    $edit = mysqli_query($koneksi, "SELECT * FROM tamu WHERE id = $_GET[id]");
    $data = mysqli_fetch_array($edit);
    ?>

    <div style=" margin: auto; background-color: #1d232a; width: 500px; padding: 12px 12px; border-radius: 6px;">
        <form method="post">
            <h1 style="color: white; text-align: center;">Input Buku Tamu</h1>
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <div style="display: flex; flex-direction: row; gap: 38px;">
                    <label for="nama" style="color: white;">Nama</label>
                    <input type="text" value="<?php echo "$data[nama]"?>" name="nama" id="nama" style="width: 400px;">
                </div>
                <div style="display: flex; flex-direction: row; gap: 38px;">
                    <label for="email" style="color: white;">Email</label>
                    <input type="text" value="<?php echo "$data[email]"?>" name="email" id="email" style="width: 400px;">
                </div>
                <div style="display: flex; flex-direction: row; gap: 12px;">
                    <label for="komentar" style="color: white;">Komentar</label>
                    <input type="text" value="<?php echo "$data[komentar]"?>" name="komentar" id="komentar" style="height: 64px; width: 400px;">
                </div>
                <div style="display: flex; flex-direction: row; gap:12px; margin-left: 76px; justify-content: space-between;">
                    <button type="submit" name="Submit" style="background-color: #00d3bb; color: #084d49; border-radius: 6px; width: 60px; height: 30px;">Edit</button>
                    <button type="reset" name="Reset" style="background-color: #00d3bb; color: #084d49; border-radius: 6px; width: 60px; height: 30px; margin-right: 12px;">Reset</button>
                </div>
            </div>
        </form>
    </div>

    <?php


    if (isset($_POST['Submit'])) {

        $update = mysqli_query($koneksi, "UPDATE tamu SET nama = '$_POST[nama]', email = '$_POST[email]', komentar = '$_POST[komentar]' WHERE id = $_GET[id]");

        if ($update) {
            echo "Terimakasih telah mengedir buku tamu <br>";
            echo "<a href=list.php style='text-align:center;'>Tampilkan list tamu</a>";
        } else {
            echo "Proses edit buku tamu, gagal";
        }
    }
    ?>


</body>

</html>