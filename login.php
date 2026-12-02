<?php
$con = mysqli_connect(
    getenv('MYSQLHOST'),
    getenv('MYSQLUSER'),
    getenv('MYSQLPASSWORD'),
    getenv('MYSQLDATABASE'),
    (int) getenv('MYSQLPORT')
);
mysqli_set_charset($con, 'utf8mb4');

 //Trabajando con las variables

 $usuario=$_POST["usuario"];
 $password=$_POST["password"];
 $stmt = mysqli_prepare($con, "SELECT usuario FROM academia WHERE usuario = ? AND password = ?");
 mysqli_stmt_bind_param($stmt, "ss", $usuario, $password);
 mysqli_stmt_execute($stmt);
 mysqli_stmt_store_result($stmt);
 $nr = mysqli_stmt_num_rows($stmt);
 //Uso de mi Condicional
 if($nr==1){
    header("Location:pagina.html");
 }
else{
     echo"<script>alert('Usuario Incorrecto')</script>";
     echo"<script>window.location.href=('login.html')</script>";
}



?>