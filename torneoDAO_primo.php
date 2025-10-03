<?php
    if (isset($_POST)) {

        require_once 'includes/conexion.php';
        if (!isset($_SESSION)) {
            session_start();
        }

        //RECOGER
        $nombre_primo = isset($_POST["nombre_primo"]) ? mysqli_real_escape_string($db, $_POST["nombre_primo"]) : false;

        //ERRORES
        $errores = array();

        //VALIDAR
        if (!empty($nombre_primo) && !is_numeric($nombre_primo) && !preg_match("/[0-9]/", $nombre_primo)) {
            $nombre_primo_validado = true;
        } else {
            $nombre_primo_validado = false;
            $errores['nombre_primo']="El nombre del primo no es válido";
        }

        $insert = false;
        if (count($errores) == 0) {
            $insert = true;

            //  QUERY
            $sql = "INSERT INTO PRIMO(NOMBRE) VALUES (upper('$nombre_primo'));";
            $guardar = mysqli_query($db, $sql);
            if ($guardar) {
                $_SESSION['completado2'] = 'El primo '.$nombre_primo.' se ha añadido';
            } else {
                $_SESSION['errores']['general2'] = 'Error al añadir primo';
            }

        } else {
            $_SESSION['errores'] = $errores;
            
        }
        header('Location: anhadir-torneo.php');
    }
?>