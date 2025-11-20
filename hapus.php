<?php 
    include('database.php');
    
    $hapus = mysqli_query($koneksi, "DELETE FROM tamu WHERE id = $_GET[id]");
    
    if ($hapus) {
        header ('location: list.php');
    }
    else {
        print('gagal menghapus data');
    }

?>