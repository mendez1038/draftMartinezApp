<?php 
    require_once('./includes/cabecera.php');
    require_once('./includes/utils.php');
?>
<div>
    <div class="tpl-funcionalidad">
        <div class="sta-funcionalidad_max">
            <div class="sta-funcionalidad_title">Ver torneos</div>
        </div>
    </div>
    <div class="tpl-listado">
        <div class="sta-listado_max">
            <ul>
                <?php 
                    
                    $torneos = listarTorneos($db); 
                    if(!empty($torneos)) :
                    while($torneo = mysqli_fetch_assoc($torneos)) : 
                    
                ?>
                <li><a href="torneo.php?id=<?=$torneo['ID_TORNEO']?>"><?=$torneo['NOMBRE_TORNEO']." - ".$torneo['ANHO'] ?></a></li>
                
                <?php endwhile; endif;?>
            </ul>
        </div>
    </div>
</div>
<?php 
    require_once('./includes/footer.php');
?>  