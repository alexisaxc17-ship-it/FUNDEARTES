<div class="modal fade" id="lista" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 800px;">
        <div class="modal-content ">
            <div class="modal-header" style="background-color: #68cdbfe6 !important;">
                <h6 class="modal-title" style="color: #fff; text-align: center;">
                    Lista de Empleados
                </h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="col-md-12 form-group has-feedback" style="display: flex; justify-content: center; border:none; ">

                <img src="../img/sistema/detalles.png" width="30" height="30" style="margin-top: 40px; margin-right: 10px;" />
                <input class="col-md-6 form-control" type="text" id="busqueda" onkeyup="filtrarEmpleados()" placeholder="Buscar empleado" style="margin-top: 40px;"></input>




            </div>
            <div class="col-md-12" style="max-height: 400px; min-height: 400px; overflow-y: auto; display: flex; justify-content: center; border:none; ">

                <?php include "../config/conexion.php";


                $sql = "SELECT empleado.*, CONCAT( nombresEmpleado,' ',apellidosEmpleado ) as nombreCompleto, cargo.nombreCargo as cargo
            FROM
                empleado
                INNER JOIN
                cargo
                ON 
                    empleado.idCargo = cargo.idCargo

                LEFT JOIN usuario
                ON empleado.idEmpleado = usuario.idEmpleado
                WHERE usuario.idEmpleado IS NULL and empleado.estado = 'ACTIVO';";
                
                $stmt = $conexion->prepare($sql);
                $stmt->execute();
                $result = $stmt->get_result();
                echo "<ul class='col-md-9 lista-empleados' id='lista-empleados' style='display: block; justify-content: center; border:none;'>";
                while ($fila = $result->fetch_assoc()) {

                    echo "<li class='col-md-12 empleado' onmouseover='realizarZoom(this)' onmouseout='restaurarZoom(this)' onclick='capturarDatos(\"" . $encriptar($fila['idEmpleado']) . "\")'>";

                    echo "<div class='col-md-1' style='display: flex; justify-content: center; border:none;'>";
                    echo "<span class='col-md-12'><img class='img-responsive img-circle' src='.." . $fila['foto'] . "' id='imagenPrevisualizacion' alt='Sin imagen' title='cambiar el avatar' style='width: 70px; display: block; height:70px; display: flex; justify-content: center; border: none;'></span>";
                    echo " </div>";
                    echo "<div class='col-md-10'style='margin-left: 40px; margin-top: 20px; border: black ;' >";
                    echo "<span class='col-md-12 nombre'>" . $fila['nombreCompleto'] . "</span>";
                    echo "<span class='col-md-12 puesto'>" . $fila['cargo'] . "</span>";
                    echo " </div>";
                    echo "</li>";
                }
                echo "</ul>";



                ?>

            </div>



            <div class="modal-footer" style="background-color: #68cdbfe6;">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>


            </div>

        </div>
    </div>
</div>
<!---fin ventana Update --->