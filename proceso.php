<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['procesa']) && !empty($_POST['usuario']) && !empty($_POST['contrasena'])) {

        $susuario   = $_POST['usuario'];
        $contrasena = $_POST['contrasena'];

        // Credenciales correctas
        $user     = "admin";
        $password = "1234";

        if ($susuario === $user && $contrasena === $password) {

            echo "<script>
                    alert('Ingreso correcto');
                    window.location.href='saludp.html';
                  </script>";
            exit();

        } else {
            echo "<script>alert('Usuario o contraseña incorrectos');</script>";
            echo "<script>window.location.href='index.php';</script>";
        }
    }
}
?>
