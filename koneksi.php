<?php

class database {
    var $host = "localhost";
    var $username = "root";
    var $password = "";
    var $database = "belajar_oop";
    var $koneksi = "";

    function __construct(){
        // MEMULAI SESSION
        session_start(); 
        
        $this->koneksi = mysqli_connect($this->host, $this->username, $this->password, $this->database);
        
        if(mysqli_connect_errno()){
            echo "Koneksi database gagal : " . mysqli_connect_error();
        }
    }
    
    // --- FUNGSI BARU UNTUK LOGIN/LOGOUT ---

    function login($username, $password){
        $query = "SELECT * FROM user WHERE username='$username' AND password='$password'";
        $result = mysqli_query($this->koneksi, $query);
        $cek = mysqli_num_rows($result);

        if($cek > 0){
            $data = mysqli_fetch_assoc($result);
            
            $_SESSION['username'] = $data['username'];
            $_SESSION['tipe_user'] = $data['tipe_user'];
            $_SESSION['status'] = "login";

            return true;
        } else {
            return false;
        }
    }

    function cek_login(){
        // Fungsi untuk mengamankan halaman, jika belum login akan diredirect ke form login
        if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
            header("location:index.php?pesan=belum_login");
            exit(); 
        }
    }

    function logout(){
        // Fungsi untuk menghapus session
        session_destroy();
        header("location:index.php?pesan=logout");
        exit();
    }
    
    // --- FUNGSI CRUD (DIPERTAHANKAN) ---

    function tampil_data(){
        $query = "SELECT *, (harga_jual - harga_beli) AS keuntungan FROM tb_barang";
        $data = mysqli_query($this->koneksi, $query);
        $hasil = []; 
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }

    function tambah_data($kd_barang, $nama_barang, $stok, $harga_beli, $harga_jual){
        // 'real_escape_string' biar aman
        $kd_barang = mysqli_real_escape_string($this->koneksi, $kd_barang);
        $nama_barang = mysqli_real_escape_string($this->koneksi, $nama_barang);
        
        $query = "INSERT INTO tb_barang (kd_barang, nama_barang, stok, harga_beli, harga_jual) 
                    VALUES ('$kd_barang', '$nama_barang','$stok','$harga_beli','$harga_jual')";
        
        try {
            // Coba jalankan query
            $result = mysqli_query($this->koneksi, $query);
            
            if ($result) {
                return true; // Berhasil
            } else {
                return false; // Gagal karena alasan lain
            }

        } catch (mysqli_sql_exception $e) {
            // Jika ditangkap, cek kodenya
            if ($e->getCode() == 1062) {
                // Kode 1062 = Duplicate Entry
                return "duplicate"; 
            } else {
                // Error SQL lainnya
                return false; 
            }
        }
    }

    function tampil_edit($id_barang){
        $data = mysqli_query($this->koneksi,"select * from tb_barang where id_barang='$id_barang'");
        $hasil = []; 
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }

    function edit($id_barang, $kd_barang, $nama_barang, $stok, $harga_beli, $harga_jual){
        // 'real_escape_string' biar aman
        $kd_barang = mysqli_real_escape_string($this->koneksi, $kd_barang);
        $nama_barang = mysqli_real_escape_string($this->koneksi, $nama_barang);
        $id_barang = (int)$id_barang; // Pastiin ID-nya angka

        // Query-nya di-update biar ganti kd_barang juga
        $query = "UPDATE tb_barang SET 
                    kd_barang = '$kd_barang', 
                    nama_barang = '$nama_barang', 
                    stok = '$stok', 
                    harga_beli = '$harga_beli', 
                    harga_jual = '$harga_jual' 
                  WHERE id_barang = $id_barang"; // Tetep update berdasarkan ID unik

        try {
            // Coba jalankan query
            $result = mysqli_query($this->koneksi, $query);
            
            if ($result) {
                return true; // Berhasil
            } else {
                return false; // Gagal karena alasan lain
            }
        } catch (mysqli_sql_exception $e) {
            // Kalo error, tangkep
            if ($e->getCode() == 1062) {
                // Kode 1062 = Duplicate Entry
                return "duplicate"; 
            } else {
                // Error SQL lainnya
                return false; 
            }
        }
    }
    
    function delete($id_barang){
        return mysqli_query($this->koneksi,"delete from tb_barang where id_barang='$id_barang'");
    }

    function cari_data($nama_barang){
        // Menggunakan LIKE %...% untuk pencarian yang fleksibel
        $data = mysqli_query($this->koneksi,"select * from tb_barang where nama_barang LIKE '%$nama_barang%'");
        $hasil = []; 
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }

    function ambil_data_by_kd_barang($kd_barang){
        // 'real_escape_string' untuk keamanan
        $kd_barang_safe = mysqli_real_escape_string($this->koneksi, $kd_barang);
        
        $query = "SELECT *, (harga_jual - harga_beli) AS keuntungan 
                FROM tb_barang 
                WHERE kd_barang = '$kd_barang_safe'";
                
        $result = mysqli_query($this->koneksi, $query);
        
        // Cek jika data ditemukan
        if(mysqli_num_rows($result) > 0){
            return mysqli_fetch_assoc($result); // Ambil satu baris data
        } else {
            return false; // Tidak ditemukan
        }
    } 

    function tampil_data_customer(){
        $query = "SELECT * FROM tb_customers";
        $data = mysqli_query($this->koneksi, $query);
        $hasil = []; 
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }

    function cari_data_customer($nama){
        $data = mysqli_query($this->koneksi,"SELECT * FROM tb_customers WHERE nama_customer LIKE '%$nama%'");
        $hasil = []; 
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }

    function tampil_data_supplier(){
        $query = "SELECT * FROM tb_supplier";
        $data = mysqli_query($this->koneksi, $query);
        $hasil = []; 
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }

    function cari_data_supplier($nama){
        $data = mysqli_query($this->koneksi,"SELECT * FROM tb_supplier WHERE nama_supplier LIKE '%$nama%'");
        $hasil = []; 
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }

} 

?>