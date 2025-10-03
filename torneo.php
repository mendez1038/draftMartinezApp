<?php 
    require_once('./includes/cabecera.php');
    require_once('./includes/utils.php');

    if (isset($_GET)) {
        
        //RECOGER
        $id = isset($_GET["id"]) ? $_GET["id"] : false; 
    } else {
        header('Location: index.php');
    }    
?>
<div>
    <div class="tpl-funcionalidad">
        <div class="sta-funcionalidad_max">
            <?php 
                $verTorneos = verTorneos($db,$id);
                if (!empty($verTorneos)) :
                    $titulos = listarTorneos($db);
                    while($titulo = mysqli_fetch_assoc($titulos)) :
                        if($titulo['ID_TORNEO'] == $id) :

            ?>
            <div class="sta-funcionalidad_title">
            <?=$titulo['NOMBRE_TORNEO']." - ".$titulo['ANHO'] ?>
            </div>
            <?php
                endif;
            endwhile;
            ?>
        </div>
    </div>
    <div class="tpl-table2">
        <div class="sta-table2_max">
            <table>
                <tr>
                    <th>PUESTO</th>
                    <th>EQUIPO</th>
                    <th>PRIMO</th>
                    <th>PUNTOS</th>
                    <th>GF</th>
                    <th>GC</th>
                    <th>V</th>
                    <th>E</th>
                    <th>D</th>
                </tr>
                <?php
                    while($verTorneo = mysqli_fetch_assoc($verTorneos)) :
                ?>
                <tr>
                    <td><?=$verTorneo['PUESTO']?></td>
                    <td><?=$verTorneo['EQUIPO']?></td>
                    <td><?=$verTorneo['NOMBRE']?></td>
                    <td><?=$verTorneo['PUNTOS']?></td>
                    <td><?=$verTorneo['GF']?></td>
                    <td><?=$verTorneo['GC']?></td>
                    <td><?=$verTorneo['V']?></td>
                    <td><?=$verTorneo['E']?></td>
                    <td><?=$verTorneo['D']?></td>
                </tr>
                <?php
                    endwhile;
                    endif;
                ?>
            </table>
        </div>
    </div>
    <div class="link">
        <div class="link_max">
            <?php
                $verPichichis = verPichichi($db,$id);
                if(!empty($verPichichis)) :
                    $verPichichi = mysqli_fetch_assoc($verPichichis);
            ?>
            <div class="title"> PICHICHI </div>
            <div class="txt">
                <?=$verPichichi['PICHICHI']?> de <?=$verPichichi['NOMBRE']?> con <?=$verPichichi['GOLES']?> goles 
            </div>
            <?php endif; ?>
            <a href="ver-torneos.php">Volver</a>
        </div>
    </div>
</div>
<?php 
    require_once('./includes/footer.php');
?>  