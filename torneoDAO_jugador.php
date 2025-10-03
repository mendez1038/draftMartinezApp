<?php
    if (isset($_POST)) {

        require_once 'includes/conexion.php';
        if (!isset($_SESSION)) {
            session_start();
        }

        //RECOGER
        $nombre_jugador = isset($_POST["nombre_jugador"]) ? mysqli_real_escape_string($db,  $_POST["nombre_jugador"]) : false;

        //ERRORES
        $errores = array();

        //VALIDAR
        if (!empty($nombre_jugador) && !is_numeric($nombre_jugador) && !preg_match("/[0-9]/", $nombre_jugador)) {
            $nombre_jugador_validado = true;
        } else {
            $nombre_jugador_validado = false;
            $errores['nombre_jugador']="El nombre del jugador no es válido";
        }

        $insert = false;
        if (count($errores) == 0) {
            $insert = true;

            //  QUERY
            $sql = "INSERT INTO JUGADOR(NOMBRE_JUGADOR) VALUES  (upper('$nombre_jugador'));";
            $guardar = mysqli_query($db, $sql);
            if ($guardar) {
                $_SESSION['completado3'] = 'El jugador "'.$nombre_jugador.'" se ha añadido';
            } else {
                $_SESSION['errores']['general3'] = 'Error al añadir jugador';
            }

        } else {
            $_SESSION['errores'] = $errores;
            
        }
        header('Location: anhadir-torneo.php');
    }
?>