<div class="modal fade " id="verChildresn<?php echo ($fila['idAdquisicio']) ?>" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content ">
            <div class="modal-header" style="background-color: #68cdbfe6 !important;">
                <h6 class="modal-title" style="color: #fff; text-align: center;">
                    Información de la adquisición
                </h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>



            <form method="POST">
                <input type="hidden" name="idmodal" id="idmodal" value="<?php echo ($fila['idAdquisicio']); ?>">



                <div class="modal-body" id="cont_modal">





                    <div class="col-md-12"
                        style="display: flex; justify-content: center; margin-top: 20px; border:none;">
                        <div class="x_panel">
                            <div class="x_title" style="display: flex; justify-content: center;">




                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group row" style="display: flex; justify-content: center;">

                                <br>

                                <?php if (strcmp(strval($fila['idDonante']), '') == 0) { ?>

                                    <h2> &nbsp&nbsp
                                        <?php echo ($fila['formaAdquisicion']); ?>
                                    </h2>

                                <?php } else { ?>

                                    <?php
                                    include "../config/conexion.php";


                                    $sql11 = "SELECT donantes.*, CONCAT('Nombre: ', nombres, ' ', apellidos) AS nombre 
                                    FROM donantes 
                                    WHERE idDonante = ?;
                                    ";
                                    $stmt11 = $conexion->prepare($sql11);
                                    $stmt11->bind_param('s', $fila['idDonante']);
                                    $stmt11->execute();
                                    $result11 = $stmt11->get_result();
                                    $fila1 = $result11->fetch_assoc()
                                        ?>

                                    <div class="col-md-12" style="display: flex; justify-content: center; border:none; ">
                                        <div class="image view view-first"
                                            style="width: 230px; padding: 2% 0; height:225px;  display: flex; justify-content: center; border:1px solid gray  ;  background-color: #a8f0e6a2; border-radius: 100%;">


                                            <img class="img-responsive img-circle" src=" ..<?php echo ($fila1['foto']); ?>"
                                                id="imagenPrevisualizacion" alt="Sin imagen" title="cambiar el avatar"
                                                style="width: 200px; display: block; height:195px; display: flex; justify-content: center; border: none;">


                                        </div>
                                    </div>
                                    <h2> &nbsp&nbsp
                                        <?php echo ($fila1['nombre']); ?>
                                    </h2>


                                <?php } ?>



















                                <div class="clearfix"></div>
                                <div class="col-md-12 col-sm-12">
                                    <div class="clearfix"></div>
                                </div>
                                <div class="col-md-12 col-sm-12">
                                    <div class="clearfix"></div>
                                </div>
                                <div class="col-md-12 col-sm-12">
                                    <div class="clearfix"></div>
                                </div>



                                <div class="col-md-12 col-sm-12  form-group has-feedback">

                                    <h2 style="text-align: center;"> Instrumentos adquiridos</h2>

                                </div>
                                <?php
                                include "../config/conexion.php";

                                $sql11 = "SELECT
                                instrumento.fotoIsntrumento,
                                CONCAT( 'Codigo del inventario: ', inventario.idInventario ) AS inb,
                                CONCAT( 'Nombre: ', instrumento.nombreInstruemento, ', Marca:', marca.nombreMarca, ', Categória: ', categoria.nombreCategoria ) AS nom 
                            FROM
                                inventario
                                LEFT JOIN adquisicion ON inventario.idAdquisicion = adquisicion.idAdquisicio
                                LEFT JOIN instrumento ON inventario.idInstrumento = instrumento.idInstrumento
                                LEFT JOIN marca ON instrumento.idMarca = marca.idMarca
                                LEFT JOIN categoria ON instrumento.idCategoria = categoria.idCategoria 
                            WHERE
                                inventario.idAdquisicion =?";
                                $stmt11 = $conexion->prepare($sql11);
                                $stmt11->bind_param('s', ($fila['idAdquisicio']));
                                $stmt11->execute();
                                $result11 = $stmt11->get_result();



                                echo "<ul class='col-md-9 lista-empleados' id='lista-empleados' style='display: block; justify-content: center; border:none;'>";
                                while ($fi = $result11->fetch_assoc()) {

                                    echo "<li class='col-md-12 empleado' onmouseover='realizarZoom(this)' onmouseout='restaurarZoom(this)' onclick='capturarDatos(\"" . $encriptar($fila['idAdquisicio']) . "\")'>";

                                    echo "<div class='col-md-1' style='display: flex; justify-content: center; border:none;'>";
                                    echo "<span class='col-md-12'><img class='img-responsive img-circle' src='.." . $fi['fotoIsntrumento'] . "' id='imagenPrevisualizacion' alt='Sin imagen' title='cambiar el avatar' style='width: 70px; display: block; height:70px; display: flex; justify-content: center; border: none;'></span>";
                                    echo " </div>";
                                    echo "<div class='col-md-10'style='margin-left: 40px; margin-top: 20px; border: black ;' >";
                                    echo "<span class='col-md-12 nombre'>" . $fi['inb'] . "</span>";
                                    echo "<span class='col-md-12 puesto'>" . $fi['nom'] . "</span>";
                                    echo " </div>";
                                    echo "</li>";
                                }
                                echo "</ul>";


                                ?>



                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" id="btn-eliminar" style=" background-color: transparent !important; border: none;"
                    data-toggle="tooltip" data-placement="top" title="Eliminar" name="btn-eliminar"
                    class="btn btn-danger btn-sm"
                    onclick="confirmacionDelete('<?php echo ($fila['idAdquisicio']) ?>','<?php echo ($fila['idAdquisicio']) ?>')"><img
                        src="../img/sistema/eliminar.png" width="25" height="25" /></button>

                <div class="modal-footer" style="background-color: #68cdbfe6;">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>


                </div>
            </form>

        </div>
    </div>
</div>
<!---fin ventana Update --->