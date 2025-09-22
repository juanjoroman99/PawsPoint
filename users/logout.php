<?php
    session_start();
    session_destroy();
    header("location: ../index.php"); //Cambiar a direccion buena
    exit;
?>