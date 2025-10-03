<?php
    if (isset($_POST)) {

        require_once 'includes/conexion.php';
        if (!isset($_SESSION)) {
            session_start();
        }

        //RECOGER
        $primo = isset($_POST["primo"]) ? mysqli_real_escape_string($db, $_POST["primo"]) : false;
        $torneo = isset($_POST["torneo"]) ? mysqli_real_escape_string($db, $_POST["torneo"]) : false;
        $jugador = isset($_POST["jugador"]) ? mysqli_real_escape_string($db, $_POST["jugador"]) : false;
        $goles = isset($_POST["goles"]) ? mysqli_real_escape_string($db, $_POST["goles"]) : false;
        //ERRORES
        $errores = array();

        //VALIDAR
        if (!empty($primo) && is_numeric($primo)) {
            $primo_validado = true;
        } else {
            $primo_validado = false;
            $errores['primo']="Seleciona un primo";
        }
        if (!empty($torneo) && is_numeric($torneo)) {
            $torneo_validado = true;
        } else {
            $torneo_validado = false;
            $errores['torneo']="Seleciona un torneo";
        }
        if (!empty($jugador) && is_numeric($jugador)) {
            $jugador_validado = true;
        } else {
            $jugador_validado = false;
            $errores['jugador']="Seleciona un jugador";
        }
        if (!empty($goles) && is_numeric($goles) && !preg_match("/[A-Za-z]/", $goles)) {
            $goles_validado = true;
         }else {
            $goles_validado = false;
            $errores['goles']="Indica el número de goles";
        }

        $insert = false;
        if (count($errores) == 0) {
            $insert = true;

            //  QUERY
            $sql = "INSERT INTO PICHICHI(ID_PRIMO, ID_TORNEO, ID_JUGADOR, GOLES) VALUES  ($primo,$torneo,$jugador,$goles);";
            $guardar = mysqli_query($db, $sql);
            if ($guardar) {
                $_SESSION['completado4'] = 'El pichichi se ha añadido';
            } else {
                $_SESSION['errores']['general4'] = 'Error al añadir pichichi';
            }

        } else {
            $_SESSION['errores'] = $errores;
            
        }
        header('Location: anhadir-torneo.php');

    }
?>