<?php 
    require_once('./includes/cabecera.php');
    require_once('./includes/utils.php');
?>
<div>



<!-- AÑADIR DATOS-->
<div class="tpl-funcionalidad">
    <div class="sta-funcionalidad_max">
        <div class="sta-funcionalidad_title">Añadir resultados del torneo</div>
        <?php if(isset($_SESSION['completado5'])) : ?>
            <div class="alerta"><?=  $_SESSION['completado5']; ?></div>
        <?php elseif(isset($_SESSION['errores']['general5'])) : ?>
            <div class="alerta2"><?=  $_SESSION['errores']['general5']; ?></div>
        <?php endif; ?> 
    </div>
</div>
<div class="tpl-form">
    <div class="sta-form_max">
        <form action="torneoDAO_datos.php" method="POST">
            <?php echo  isset($_SESSION['errores']) ? mostrarErrores($_SESSION['errores'],'primo2') : ''?>
            <label>
                <select name="primo" required>
                    <!--FIND ALL PRIMOS--> 
                    <option value=""></option>  
                    <?php 
                        $primos = listarPrimos($db); 
                        if(!empty($primos)) :
                        while($primo = mysqli_fetch_assoc($primos)) :     
                    ?>    
                    <option value="<?=$primo['ID_PRIMO']?>"><?=$primo['NOMBRE'] ?></option>
                    <?php 
                        endwhile; 
                        endif; 
                    ?>
                </select>
                <span>Primo</span>
                
            </label><?php echo  isset($_SESSION['errores']) ? mostrarErrores($_SESSION['errores'],'torneo2') : ''?><label>
                <select name="torneo" required>
                    <!--FIND ALL TORNEOS-->
                    <option value=""></option>
                    <?php 
                        $torneos = listarTorneos($db); 
                        if(!empty($torneos)) :
                        while($torneo = mysqli_fetch_assoc($torneos)) :     
                    ?>    
                    <option value="<?=$torneo['ID_TORNEO']?>"><?=$torneo['NOMBRE_TORNEO']." - ".$torneo['ANHO'] ?></option>
                    <?php 
                        endwhile; 
                        endif;
                    ?>
                </select>
                <span>Torneo</span>
            </label><?php echo  isset($_SESSION['errores']) ? mostrarErrores($_SESSION['errores'],'puesto') : ''?><label>
                
                <input type="number" name="puesto" required>
                <span>Puesto</span>
            </label><?php echo  isset($_SESSION['errores']) ? mostrarErrores($_SESSION['errores'],'equipo') : ''?><label>
                
                <input type="text" name="equipo" required>
                <span>Nombre del equipo</span>
            </label><?php echo  isset($_SESSION['errores']) ? mostrarErrores($_SESSION['errores'],'puntos') : ''?><label>
                
                <input type="number" name="puntos" required>
                <span>Puntos</span>
            </label><?php echo  isset($_SESSION['errores']) ? mostrarErrores($_SESSION['errores'],'gf') : ''?><label>
                
                <input type="number" name="gf">
                <span>Goles a favor</span>
            </label><?php echo  isset($_SESSION['errores']) ? mostrarErrores($_SESSION['errores'],'gc') : ''?><label>
                
                <input type="number" name="gc">
                <span>Goles en contra</span>
            </label><?php echo  isset($_SESSION['errores']) ? mostrarErrores($_SESSION['errores'],'v') : ''?><label>
                
                <input type="number" name="v">
                <span>Victorias</span>
            </label><?php echo  isset($_SESSION['errores']) ? mostrarErrores($_SESSION['errores'],'e') : ''?><label>
                
                <input type="number" name="e">
                        <span>Empates</span>
            </label><?php echo  isset($_SESSION['errores']) ? mostrarErrores($_SESSION['errores'],'d') : ''?><label>
                
                <input type="number" name="d">
                        <span>Derrotas</span>
            </label>
            <input type="submit" value="Añadir">
        </form>
    </div>
</div>



    <!--AÑADIR TORNEO-->
<div class="tpl-funcionalidad">
    <div class="sta-funcionalidad_max">
        <div class="sta-funcionalidad_title">Añadir torneo</div>
        <?php if(isset($_SESSION['completado'])) : ?>
            <div class="alerta"><?=  $_SESSION['completado']; ?></div>
        <?php elseif(isset($_SESSION['errores']['general'])) : ?>
            <div class="alerta2"><?=  $_SESSION['errores']['general']; ?></div>
        <?php endif; ?>    
    </div>
</div>
<div class="tpl-form">
    <div class="sta-form_max">
        <form action="torneoDAO_torneo.php" method="POST">
            <?php echo  isset($_SESSION['errores']) ? mostrarErrores($_SESSION['errores'],'nombre_torneo') : ''?>
            <label>
                <input type="text" name="nombre_torneo" required>
                <span>Nombre del torneo</span>
            </label><?php echo isset($_SESSION['errores']) ? mostrarErrores($_SESSION['errores'],'nombre_fifa') : ''?><label>
                
                <input type="text" name="nombre_fifa" required>
                <span>FIFA p.e.: FIFA15</span>
            </label>
            <input type="submit" value="Añadir">
        </form>
    </div>
</div>



<!--AÑADIR PRIMO-->
<div class="tpl-funcionalidad">
    <div class="sta-funcionalidad_max">
        <div class="sta-funcionalidad_title">Añadir primo</div>
        <?php if(isset($_SESSION['completado2'])) : ?>
            <div class="alerta"><?=  $_SESSION['completado2']; ?></div>
        <?php elseif(isset($_SESSION['errores']['general2'])) : ?>
            <div class="alerta2"><?=  $_SESSION['errores']['general2']; ?></div>
        <?php endif; ?>  
    </div>
</div>
<div class="tpl-form">
    <div class="sta-form_max">
        <form action="torneoDAO_primo.php" method="POST">
            <?php echo  isset($_SESSION['errores']) ? mostrarErrores($_SESSION['errores'],'nombre_primo') : ''?>
            <label>
                <input type="text" name="nombre_primo" required>
                <span>Nombre del primo</span>
            </label>
            <input type="submit" value="Añadir">
        </form>
    </div>
</div>



<!-- AÑADIR JUGADOR-->
<div class="tpl-funcionalidad">
    <div class="sta-funcionalidad_max">
        <div class="sta-funcionalidad_title">Añadir jugador</div>
        <?php if(isset($_SESSION['completado3'])) : ?>
            <div class="alerta"><?=  $_SESSION['completado3']; ?></div>
        <?php elseif(isset($_SESSION['errores']['general3'])) : ?>
            <div class="alerta2"><?=  $_SESSION['errores']['general3']; ?></div>
        <?php endif; ?> 
    </div>
</div>
<div class="tpl-form">
    <div class="sta-form_max">
        <form action="torneoDAO_jugador.php" method="POST">
            <?php echo  isset($_SESSION['errores']) ? mostrarErrores($_SESSION['errores'],'nombre_jugador') : ''?>
            <label>
                <input type="text" name="nombre_jugador"required>
                <span>Nombre del jugador</span>
            </label>
            <input type="submit" value="Añadir">
        </form>
    </div>
</div>



<!-- AÑADIR PICHICHI-->
<div class="tpl-funcionalidad">
    <div class="sta-funcionalidad_max">
        <div class="sta-funcionalidad_title">Añadir pichichi</div>
        <?php if(isset($_SESSION['completado4'])) : ?>
            <div class="alerta"><?=  $_SESSION['completado4']; ?></div>
        <?php elseif(isset($_SESSION['errores']['general4'])) : ?>
            <div class="alerta2"><?=  $_SESSION['errores']['general4']; ?></div>
        <?php endif; ?> 
    </div>
</div>
<div class="tpl-form">
    <div class="sta-form_max">
        <form action="torneoDAO_pichichi.php" method="POST">
            <?php echo  isset($_SESSION['errores']) ? mostrarErrores($_SESSION['errores'],'primo') : ''?>
            <label>
                <select name="primo" required>
                    <!--FIND ALL PRIMOS--> 
                    <option value=""></option>  
                    <?php 
                        $primos = listarPrimos($db); 
                        if(!empty($primos)) :
                        while($primo = mysqli_fetch_assoc($primos)) :     
                    ?>    
                    <option value="<?=$primo['ID_PRIMO']?>"><?=$primo['NOMBRE'] ?></option>
                    <?php 
                        endwhile; 
                        endif; 
                    ?>
                </select>
                <span>Primo</span>
            </label><?php echo  isset($_SESSION['errores']) ? mostrarErrores($_SESSION['errores'],'torneo') : ''?><label>
                
                <select name="torneo" required>
                    <!--FIND ALL TORNEOS-->
                    <option value=""></option>
                    <?php 
                        $torneos = listarTorneos($db); 
                        if(!empty($torneos)) :
                        while($torneo = mysqli_fetch_assoc($torneos)) :     
                    ?>    
                    <option value="<?=$torneo['ID_TORNEO']?>"><?=$torneo['NOMBRE_TORNEO']." - ".$torneo['ANHO'] ?></option>
                    <?php 
                        endwhile; 
                        endif;
                    ?>
                </select>
                        <span>Torneo</span>
            </label><?php echo  isset($_SESSION['errores']) ? mostrarErrores($_SESSION['errores'],'jugador') : ''?><label>
                
                <select name="jugador" required>
                    <!--FIND ALL JUGADORES-->
                    <option value=""></option>
                    <?php 
                        $jugadores = listarJugadores($db); 
                        if(!empty($jugadores)) :
                        while($jugador = mysqli_fetch_assoc($jugadores)) :     
                    ?>    
                    <option value="<?=$jugador['ID_JUGADOR']?>"><?=$jugador['NOMBRE_JUGADOR'] ?></option>
                    <?php 
                        endwhile;
                        endif;
                    ?>
                </select>
                        <span>Jugador</span>
            </label><?php echo  isset($_SESSION['errores']) ? mostrarErrores($_SESSION['errores'],'goles') : ''?><label>
                
                <input type="number" name="goles" required>
                        <span>Goles</span>
            </label>
            <input type="submit" value="Añadir">
        </form>
        <?php borrarErrores(); ?>
    </div>
</div>



</div>
<?php 
    require_once('./includes/footer.php');
?>  