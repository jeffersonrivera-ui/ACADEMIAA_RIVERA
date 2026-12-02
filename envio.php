<?php
$con = mysqli_connect(
    getenv('MYSQLHOST'),
    getenv('MYSQLUSER'),
    getenv('MYSQLPASSWORD'),
    getenv('MYSQLDATABASE'),
    (int) getenv('MYSQLPORT')
);
mysqli_set_charset($con, 'utf8mb4');

   //trabajando con las variables

   $nombres =$_POST["nombres"];
   $direction =$_POST["direction"];
   $correo =$_POST["correo"];
   $comentarios =$_POST["comentarios"];
   $stmt = mysqli_prepare($con, "INSERT INTO datos (nombres, direction, correo, comentarios) VALUES (?, ?, ?, ?)");
   mysqli_stmt_bind_param($stmt, "ssss", $nombres, $direction, $correo, $comentarios);
   $ejecutar = mysqli_stmt_execute($stmt);

   ///Usamos las condiciones
   if(!$ejecutar){
     echo"<script>alert('Problemas al Enviar')</script>";
     echo"<script>window.location.href=('index.html')</script>";
   }
   else{
     echo"<script>alert('Datos enviado correctamente')</script>";
     echo"<script>window.location.href=('index.html')</script>";

   }


?>