<div class="modal fade " id="verChildresn<?php echo ($fila['idMantenimiento']) ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content ">
            <div class="modal-header" style="background-color: #68cdbfe6 !important;">
                <h6 class="modal-title" style="color: #fff; text-align: center;">
                    Imformacion de mantemiento
                </h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>



            <form method="POST">
                <input type="hidden" name="idmodal" id="idmodal" value="<?php echo ($fila['idMantenimiento']); ?>">
                <input type="hidden" name="opcion" id="opcion" value="registroTelefono">


                <div class="modal-body" id="cont_modal">


                    <div class="col-md-12" style="display: flex; justify-content: center; border:none; ">
                        <div class="image view view-first" style="width: 230px; padding: 2% 0; height:225px;  display: flex; justify-content: center; border:1px solid gray  ;  background-color: #a8f0e6a2; border-radius: 100%;">


                            <img class="img-responsive img-circle" src=" ..<?php echo ($fila['fotoIsntrumento']); ?>" id="imagenPrevisualizacion" alt="Sin imagen" title="cambiar el avatar" style="width: 200px; display: block; height:195px; display: flex; justify-content: center; border: none;">


                        </div>
                    </div>


                    <div class="col-md-12" style="display: flex; justify-content: center; margin-top: 20px;">
                        <div class="x_panel">
                            <div class="x_title" style="display: flex; justify-content: center;">
                                <h2> &nbsp&nbsp<?php echo ($fila['nom']); ?></h2>

                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group row" style="display: flex; justify-content: center;">

                                <br>
                               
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

                                    <h2 style="text-align: center;"> Detalles </h2>

                                </div>
                                <?php
                                include "../config/conexion.php";

                                $sql11 = "SELECT
                                CONCAT('Realizado el ', m.fechaMantenimiento, ', El trabajo realizado fue: ', m.detalleMantenimiento ) AS nom 
                            FROM
                                mantenimiento m
                                INNER JOIN inventario i ON m.idInventario = i.idInventario 
                            WHERE m.idInventario=?";
                                $stmt11 = $conexion->prepare($sql11);
                                $stmt11->bind_param('s', ($fila['idInventario']));
                                $stmt11->execute();
                                $result11 = $stmt11->get_result();

                                while ($tel = $result11->fetch_assoc()) { ?>
                                    <div class="col-md-12 col-sm-12  form-group has-feedback">

                                        <input type="text" disabled class="form-control has-feedback-left" placeholder="Juan Jose" value="<?php echo ($tel['nom']) ?>">
                                        <span class="fa fa-user form-control-feedback left" aria-hidden="true"></span>
                                    </div>

                                <?php } ?>


                             
                            </div>
                        </div>
                    </div>
                </div>


                <div class="modal-footer" style="background-color: #68cdbfe6;">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>


                </div>
            </form>

        </div>
    </div>
</div>
<!---fin ventana Update --->