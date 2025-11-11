<!DOCTYPE html>
<html>
<head>
    <title>Form Login</title>
</head>
<body>
    <?php 
// TIDAK BOLEH MEMANGGIL cek_login() DI SINI

// Cek dulu apakah 'pesan' ada di URL, baru cek nilainya
if(isset($_GET['pesan']) && $_GET['pesan'] == "gagal"){
    echo "<p style='color:red;'>Login gagal! Username atau password salah.</p>";
}
?>
    
    <h2>Form Login</h2>
    <form action="cek_login.php" method="POST">
        <table>
            <tr>
                <td>Username</td>
                <td>:</td>
                <td><input type="text" name="username" required></td>
            </tr>
            <tr>
                <td>Password</td>
                <td>:</td>
                <td><input type="password" name="password" required></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td>
                    <input type="submit" value="Login">
                    <input type="reset" value="Reset">
                </td>
            </tr>
        </table>
    </form>

</body>
</html>
