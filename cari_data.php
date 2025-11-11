<?php

error_reporting(E_ALL & ~E_DEPRECATED); 

include("koneksi.php");

$dbb = new database();

$dbb->cek_login(); 

if(isset($_GET['cari'])){
    $cari = $_GET['cari'];
    $data_barang = $dbb->cari_data($cari); 
} else {
    $data_barang = $dbb->tampil_data();
    $cari = null;
}

$link_cetak = "cetak.php";
if (!empty($cari)) {
    $link_cetak = "cetak.php?cari=" . urlencode($cari);
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <style type="text/css">
        
        body { 
            font-family: Arial, sans-serif;
            max-width: 1000px; 
            margin: 20px auto; 
        }
        
        .header-top { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 10px; 
        }
        .action-area { display: flex; gap: 10px; align-items: center; }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
            font-size: 13px; 
        }
        
        th, td { 
            border: 1px solid black; 
            padding: 5px 8px; 
            text-align: left; 
        }

        th:nth-child(1), td:nth-child(1) { width: 5%; text-align: center; }
        th:nth-child(3) { width: 25%; } 
        th:nth-child(4) { width: 8%; } 
        th:last-child { width: 15%; text-align: center; }

        .footer-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }

    </style>
</head>
<body>

<?php include('menu.php'); ?>

    <div class="header-top">
        
        <div>
            <form action="tambah_data.php" method="get" style="display: inline-block;">
                <input type="submit" value="Tambah Data">
            </form>
            
            <form action="<?php echo $link_cetak; ?>" method="get" target="_blank" style="display: inline-block;">
                <input type="submit" value="Print Data Barang">
            </form>
        </div>
        
        <div class="action-area">
            <form method="get" action=""> 
                Cari Nama Barang
                <input type="text" name="cari" value="<?php echo htmlspecialchars($cari ?? ''); ?>">
                <input type="submit" value="Cari">
            </form>
        </div>
    </div>
    
    <?php
    if(isset($_GET['cari']) && !empty($cari)){
        echo "<b>Hasil Pencarian : ".htmlspecialchars($cari)."</b>";
    }
    ?>

    <table border="1">
        <tr>
            <th>No</th>
            <th>Kode Barang</th> 
            <th>Barang</th>
            <th>Stok</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Action</th>
        </tr>
        
        <?php
        $no = 1;
        if ($data_barang) {
            foreach($data_barang as $row){
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row['kd_barang']; ?></td>
                    <td><?php echo $row['nama_barang']; ?></td>
                    <td><?php echo number_format($row['stok']); ?></td>
                    <td><?php echo number_format($row['harga_beli']); ?></td>
                    <td><?php echo number_format($row['harga_jual']); ?></td>
                    
                    <td> 
                        <a href="edit_data.php?id_barang=<?php echo $row['id_barang']; ?>">Edit</a>
                        <a href="proses_barang.php?id_barang=<?php echo $row['id_barang']; ?>&action=delete" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                    </td>
                    
                </tr>
                <?php
            }
        } else {
            echo '<tr><td colspan="7" style="text-align:center;">Data tidak ditemukan!</td></tr>';
        }
        ?>
    </table>

    <div class="footer-actions">
        
        <div>
            <form action="logout.php" method="post" style="display: inline-block;">
                <input type="submit" value="Keluar Aplikasi">
            </form>
        </div>

        <div>
            <form action="cetak_satuan.php" method="GET" target="_blank" style="display: inline-block;">
                <input type="text" name="kd_barang" placeholder="BRG01" required>
                <input type="submit" value="Print Satuan Barang">
            </form>
        </div>
    </div>
    
</body>
</html>