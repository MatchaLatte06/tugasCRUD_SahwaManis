<?php
include 'koneksi.php';
$dbb = new database();

// 1. AMANKAN HALAMAN DENGAN CEK LOGIN
$dbb->cek_login(); 

$action = $_GET['action'];

if ($action == "tambah") {
    // Panggil fungsi dan simpan hasilnya di variabel
    $hasil = $dbb->tambah_data(
        $_POST['kd_barang'],
        $_POST['nama_barang'],
        $_POST['stok'],
        $_POST['harga_beli'],
        $_POST['harga_jual']
    );

    // Cek hasilnya
    if ($hasil === true) {
        // 1. SUKSES: Redirect ke halaman data barang
        header("location:cari_data.php"); 
        exit;

    } elseif ($hasil === "duplicate") {
        // 2. GAGAL KARENA DUPLIKAT: Kasih alert!
        echo "<script>
                alert('GAGAL! Kode Barang (".$_POST['kd_barang'].") sudah ada. Silakan gunakan kode lain.');
                window.history.back();
            </script>";
        exit;

    } else {
        // 3. GAGAL KARENA LAINNYA: Kasih alert generic
        echo "<script>
                alert('Error: Registrasi data gagal. Terjadi kesalahan.');
                window.history.back();
            </script>";
        exit;
    }

} elseif ($action == "edit") {
    $hasil = $dbb->edit(
        $_GET['id_barang'],      
        $_POST['kd_barang'],    
        $_POST['nama_barang'],   
        $_POST['stok'],
        $_POST['harga_beli'],
        $_POST['harga_jual']
    );

    if ($hasil === true) {
        header("location:cari_data.php"); 
        exit;

    } elseif ($hasil === "duplicate") {
        echo "<script>
                alert('GAGAL! Kode Barang (".$_POST['kd_barang'].") sudah ada. Gagal mengubah data.');
                window.history.back(); // Kembali ke form edit
            </script>";
        exit;

    } else {
        echo "<script>
                alert('Error: Gagal mengubah data.');
                window.history.back(); // Kembali ke form edit
            </script>";
        exit;
    }

} elseif ($action == "delete") {

    $id_barang = $_GET['id_barang'];
    $dbb->delete($id_barang);
    // Redirect ke halaman tampil.php
    header("location:cari_data.php"); 
}

?>
