<?php 
    require_once('./includes/cabecera.php');
    require_once('./includes/utils.php');
?>
    <div>
        <div class="tpl-funcionalidad">
            <div class="sta-funcionalidad_max">
                <div class="sta-funcionalidad_title">Palmarés</div>
            </div>
        </div>
        <div class="tpl-table">
          <div class="sta-table_max">
            <table id="myTable">
              <tr>
                <th></th>
                <th onclick="sortTable(1)">1º</th>
                <th onclick="sortTable(2)">2º</th>
                <th onclick="sortTable(3)">3º</th>
              </tr>
              <?php
                $primos = listarPrimos($db);
                if(!empty($primos)) :
                  while($primo = mysqli_fetch_assoc($primos)) :
                    $var1 = mysqli_fetch_assoc(verPalmares1($db, $primo['ID_PRIMO']));
                    $var2 = mysqli_fetch_assoc(verPalmares2($db, $primo['ID_PRIMO']));
                    $var3 = mysqli_fetch_assoc(verPalmares3($db, $primo['ID_PRIMO']));
              ?>
              <tr>
                  <td><?=$primo['NOMBRE']?></td>
                  <td><?=$var1['PRIMERO']?></td>
                  <td><?=$var2['SEGUNDO']?></td>
                  <td><?=$var3['TERCERO']?></td>
              </tr>
              <?php
                  endwhile;
                endif;
              ?>
            </table>
          </div>
        </div>
    </div>
    <script>
        function sortTable(n) {
  var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
  table = document.getElementById("myTable");
  switching = true;
  //Set the sorting direction to ascending:
  dir = "asc"; 
  /*Make a loop that will continue until
  no switching has been done:*/
  while (switching) {
    //start by saying: no switching is done:
    switching = false;
    rows = table.rows;
    /*Loop through all table rows (except the
    first, which contains table headers):*/
    for (i = 1; i < (rows.length - 1); i++) {
      //start by saying there should be no switching:
      shouldSwitch = false;
      /*Get the two elements you want to compare,
      one from current row and one from the next:*/
      x = rows[i].getElementsByTagName("TD")[n];
      y = rows[i + 1].getElementsByTagName("TD")[n];
      /*check if the two rows should switch place,
      based on the direction, asc or desc:*/
      if (dir == "asc") {
        if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
          //if so, mark as a switch and break the loop:
          shouldSwitch= true;
          break;
        }
      } else if (dir == "desc") {
        if (x.innerHTML.toLowerCase() < y.innerHTML.toLowerCase()) {
          //if so, mark as a switch and break the loop:
          shouldSwitch = true;
          break;
        }
      }
    }
    if (shouldSwitch) {
      /*If a switch has been marked, make the switch
      and mark that a switch has been done:*/
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
      //Each time a switch is done, increase this count by 1:
      switchcount ++;      
    } else {
      /*If no switching has been done AND the direction is "asc",
      set the direction to "desc" and run the while loop again.*/
      if (switchcount == 0 && dir == "asc") {
        dir = "desc";
        switching = true;
      }
    }
  }
}
    </script>
<?php 
    require_once('./includes/footer.php');
?>   