<?php

function mostrarErrores($errores, $campo){
    $alerta = "";
    if(isset($errores[$campo]) && !empty($campo)){
        $alerta = "<div class='error'>".$errores[$campo]."</div>";
    } 
    return $alerta;
}

function borrarErrores(){
    $borrar = false;

    if(isset($_SESSION['errores'])){
        $_SESSION['errores'] = null;
        $borrar = session_unset();
    }
    if(isset($_SESSION['completado']) || isset($_SESSION['completado2']) || isset($_SESSION['completado3']) || isset($_SESSION['completado4']) || isset($_SESSION['completado5'])){
        $_SESSION['completado'] = null;
        $_SESSION['completado2'] = null;
        $_SESSION['completado3'] = null;
        $_SESSION['completado4'] = null;
        $_SESSION['completado5'] = null;
        $borrar = session_unset();
    }
    return $borrar;
}

function listarTorneos($conexion){
    $sql = "select T.ID_TORNEO, T.NOMBRE_TORNEO, T.ANHO FROM TORNEO T order by T.ANHO DESC;";
    $torneos = mysqli_query($conexion, $sql);
    $result = array();
    if ($torneos && mysqli_num_rows($torneos) >= 1) {
        $result = $torneos;
    }
    return $result;
}

function listarPrimos($conexion){
    $sql = "SELECT P.ID_PRIMO, P.NOMBRE FROM PRIMO P order by P.ID_PRIMO ASC;";
    $primos = mysqli_query($conexion, $sql);
    $result = array();
    if ($primos && mysqli_num_rows($primos) >= 1) {
        $result = $primos;
    }
    return $result;
}

function listarJugadores($conexion){
    $sql = "select J.ID_JUGADOR, J.NOMBRE_JUGADOR FROM JUGADOR J order by J.ID_JUGADOR;";
    $jugadores = mysqli_query($conexion, $sql);
    $result = array();
    if ($jugadores && mysqli_num_rows($jugadores) >= 1) {
        $result = $jugadores;
    }
    return $result;
}

function verTorneos($conexion, $id){
    $sql = "SELECT PT.PUESTO, PT.EQUIPO_REAL EQUIPO,P.NOMBRE, PT.PUNTOS,PT.GOLES_FAVOR GF,PT.GOLES_CONTRA GC,PT.VICTORIAS V,PT.EMPATES E,PT.DERROTAS D, T.NOMBRE_TORNEO TORNEO, T.ANHO AÑO
    FROM PRIMO P INNER JOIN PRIMO_TORNEO PT ON P.ID_PRIMO = PT.ID_PRIMO
    INNER JOIN TORNEO T ON PT.ID_TORNEO = T.ID_TORNEO
    WHERE T.ID_TORNEO = ".$id." 
    ORDER BY PT.PUESTO ASC;";
    $verTorneos = mysqli_query($conexion, $sql);
    $result = array();
    if ($verTorneos && mysqli_num_rows($verTorneos) >= 1) {
        $result = $verTorneos;
    }
    return $result;

}

function verPichichi($conexion, $id){
    $sql = "SELECT P.NOMBRE, J.NOMBRE_JUGADOR PICHICHI, PI.GOLES
    FROM JUGADOR J INNER JOIN PICHICHI PI ON PI.ID_JUGADOR = J.ID_JUGADOR
    INNER JOIN TORNEO T ON PI.ID_TORNEO = T.ID_TORNEO
    INNER JOIN PRIMO P ON P.ID_PRIMO = PI.ID_PRIMO
    WHERE T.ID_TORNEO = ".$id.";";
    $verPichichi = mysqli_query($conexion, $sql);
    $result = array();
    if ($verPichichi && mysqli_num_rows($verPichichi) >= 1) {
        $result = $verPichichi;
    }
    return $result;

}

function verPalmares1($conexion, $id){
    $sql = "SELECT count(PT.PUESTO) PRIMERO 
    FROM PRIMO P INNER JOIN PRIMO_TORNEO PT ON P.ID_PRIMO = PT.ID_PRIMO
    WHERE P.ID_PRIMO = ".$id." AND PT.PUESTO = 1;";
    $var = mysqli_query($conexion, $sql);
    $result = array();
    if ($var && mysqli_num_rows($var) >= 1) {
        $result = $var;
    }
    return $result;
}

function verPalmares2($conexion, $id){
    $sql = "SELECT count(PT.PUESTO) SEGUNDO 
    FROM PRIMO P INNER JOIN PRIMO_TORNEO PT ON P.ID_PRIMO = PT.ID_PRIMO
    WHERE P.ID_PRIMO = ".$id." AND PT.PUESTO = 2;";
    $var = mysqli_query($conexion, $sql);
    $result = array();
    if ($var && mysqli_num_rows($var) >= 1) {
        $result = $var;
    }
    return $result;
}

function verPalmares3($conexion, $id){
    $sql = "SELECT count(PT.PUESTO) TERCERO 
    FROM PRIMO P INNER JOIN PRIMO_TORNEO PT ON P.ID_PRIMO = PT.ID_PRIMO
    WHERE P.ID_PRIMO = ".$id." AND PT.PUESTO = 3;";
    $var = mysqli_query($conexion, $sql);
    $result = array();
    if ($var && mysqli_num_rows($var) >= 1) {
        $result = $var;
    }
    return $result;
}


?>