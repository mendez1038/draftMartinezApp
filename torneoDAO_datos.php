<?php

    if (isset($_POST)) {



        require_once 'includes/conexion.php';

        if (!isset($_SESSION)) {

            session_start();

        }



        //RECOGER

        $primo = isset($_POST["primo"]) ? mysqli_real_escape_string($db, $_POST["primo"]) : false;

        $torneo = isset($_POST["torneo"]) ? mysqli_real_escape_string($db, $_POST["torneo"]) : false;

        $puesto = isset($_POST["puesto"]) ? mysqli_real_escape_string($db, $_POST["puesto"]) : false;

        $equipo = isset($_POST["equipo"]) ? mysqli_real_escape_string($db, $_POST["equipo"]) : false;

        $puntos = isset($_POST["puntos"]) ? mysqli_real_escape_string($db, $_POST["puntos"]) : false;

        $gf = isset($_POST["gf"]) ? mysqli_real_escape_string($db, $_POST["gf"]) : false;

        $gc = isset($_POST["gc"]) ? mysqli_real_escape_string($db, $_POST["gc"]) : false;

        $v = isset($_POST["v"]) ? mysqli_real_escape_string($db, $_POST["v"]) : false;

        $e = isset($_POST["e"]) ? mysqli_real_escape_string($db, $_POST["e"]) : false;

        $d = isset($_POST["d"]) ? mysqli_real_escape_string($db, $_POST["d"]) : false;

        //ERRORES

        $errores = array();



        //VALIDAR

        if (!empty($primo) && is_numeric($primo)) {

            $primo_validado = true;

        } else {

            $primo_validado = false;

            $errores['primo2']="Seleciona un primo";

        }

        if (!empty($torneo) && is_numeric($torneo)) {

            $torneo_validado = true;

        } else {

            $torneo_validado = false;

            $errores['torneo2']="Seleciona un torneo";

        }

        if (!empty($puesto) && is_numeric($puesto)) {

            $puesto_validado = true;

         }else {

            $puesto_validado = false;

            $errores['puesto']="Indica el puesto";

        }

        

        if (!empty($equipo) && is_string($equipo)) {

            $equipo_validado = true;

         }else {

            $equipo_validado = false;

            $errores['equipo']="Indica el equipo";

        }



        if (is_numeric($puntos)) {

            $puntos_validado = true;

         }else {

            $puntos_validado = false;

            $errores['puntos']="Indica los puntos";

        }



        if (is_numeric($gf)) {

            $gf_validado = true;

         }else {

            $gf_validado = false;

            $gf=0;

        }



        if (is_numeric($gc)) {

            $gc_validado = true;

         }else {

            $gc=0;

        }



        if (is_numeric($v)) {

            $v_validado = true;

         }else {

            $v=0;

        }



        if (is_numeric($e)) {

            $e_validado = true;

         }else {

            $e=0;

        }



        if (is_numeric($d)) {

            $d_validado = true;

         }else {

            $d=0;

        }
     



        $insert = false;

        if (count($errores) == 0) {

            $insert = true;

            

            

            //  QUERY

            $sql = "INSERT INTO `PRIMO_TORNEO`(`ID_PRIMO`, `ID_TORNEO`, `PUESTO`, `EQUIPO_REAL`, `PUNTOS`, `GOLES_FAVOR`, `GOLES_CONTRA`, `VICTORIAS`, `EMPATES`, `DERROTAS`) VALUES ($primo,$torneo,$puesto,upper('$equipo'),$puntos,$gf,$gc,$v,$e,$d);";

            $guardar = mysqli_query($db, $sql);
            if ($guardar) {

                $_SESSION['completado5'] = 'El dato se ha añadido';

            } else {

                $_SESSION['errores']['general5'] = 'Error al añadir el dato';

            }



        } else {

            $_SESSION['errores'] = $errores;

            

        }

        header('Location: anhadir-torneo.php');



    }

?>