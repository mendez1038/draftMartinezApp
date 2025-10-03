<?php
    if (isset($_POST)) {

        require_once 'includes/conexion.php';
        if (!isset($_SESSION)) {
            session_start();
        }
        
        //RECOGER
        $nombre_torneo = isset($_POST["nombre_torneo"]) ? mysqli_real_escape_string($db, $_POST["nombre_torneo"]) : false;
        $nombre_fifa = isset($_POST["nombre_fifa"]) ? mysqli_real_escape_string($db, $_POST["nombre_fifa"]) : false;

        //ERRORES
        $errores = array();

        //VALIDAR
        if (!empty($nombre_torneo) && !is_numeric($nombre_torneo) && !preg_match("/[0-9]/", $nombre_torneo)) {
            $nombre_torneo_validado = true;
         }else {
            $nombre_torneo_validado = false;
            $errores['nombre_torneo']="El nombre del torneo no es válido";
        }
        if (!empty($nombre_fifa) && !is_numeric($nombre_fifa)) {
            $nombre_fifa_validado = true;
         }else {
            $nombre_fifa_validado = false;
            $errores['nombre_fifa']="El nombre del FIFA no es válido";
        }

        $insert = false;
        if (count($errores) == 0) {
            $insert = true;

            //  QUERY
            $sql = "INSERT INTO TORNEO(NOMBRE_TORNEO,ANHO) VALUES (upper('$nombre_torneo'),upper('$nombre_fifa'));";
            $guardar = mysqli_query($db, $sql);
            if ($guardar) {
                $_SESSION['completado'] = 'El torneo "'.$nombre_torneo.'" se ha añadido';
            } else {
                $_SESSION['errores']['general'] = 'Error al añadir torneo';
            }

        } else {
            $_SESSION['errores'] = $errores;
            
        }
        header('Location: anhadir-torneo.php');
    }
?>