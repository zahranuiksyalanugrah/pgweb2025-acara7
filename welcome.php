<html>
<body>
Selamat datang 
<?php 
if (isset($_POST["nama"])) {
    echo $_POST["nama"]; 
}
?>.<br/>
Umur anda 
<?php 
if (isset($_POST["umur"])) {
    echo $_POST["umur"]; 
}
?> tahun.
</body>
</html>