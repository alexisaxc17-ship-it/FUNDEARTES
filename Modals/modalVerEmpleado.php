<div class="modal fade " id="verChildresn<?php echo ($fila['idEmpleado']) ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content ">
            <div class="modal-header" style="background-color: #68cdbfe6 !important;">
                <h6 class="modal-title" style="color: #fff; text-align: center;">
                    Imformacion Empleado
                </h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>



            <form method="POST">
                <input type="hidden" name="idmodal" id="idmodal" value="<?php echo ($fila['idEmpleado']); ?>">
                <input type="hidden" name="opcion" id="opcion" value="registroTelefono">


                <div class="modal-body" id="cont_modal">


                    <div class="col-md-12" style="display: flex; justify-content: center; border:none; ">
                        <div class="image view view-first" style="width: 230px; padding: 2% 0; height:225px;  display: flex; justify-content: center; border:1px solid gray  ;  background-color: #a8f0e6a2; border-radius: 100%;">


                            <img class="img-responsive img-circle" src=" ..<?php echo ($fila['foto']); ?>" id="imagenPrevisualizacion" alt="Sin imagen" title="cambiar el avatar" style="width: 200px; display: block; height:195px; display: flex; justify-content: center; border: none;">


                        </div>
                    </div>


                    <div class="col-md-12" style="display: flex; justify-content: center; margin-top: 20px;">
                        <div class="x_panel">
                            <div class="x_title" style="display: flex; justify-content: center;">
                                <h2> &nbsp&nbsp<?php echo ($fila['idEmpleado']); ?> &nbsp&nbsp&nbsp<?php echo ($fila['nombreCompleto']); ?></h2>

                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group row" style="display: flex; justify-content: center;">

                                <br>
                                <div class="col-md-9 col-sm-9">
                                    <label class="control-label col-md-6" style="text-align: center;">Correo Electronico
                                    </label>
                                </div>

                                <div class="col-md-9 col-sm-9  form-group has-feedback">
                                    <input type="email" disabled class="form-control has-feedback-left" name="" id="" placeholder="juanperez@ues.edu.sv" value="<?php echo ($fila['correoElectronico']); ?>">
                                    <span class="fa fa-envelope form-control-feedback left" aria-hidden="true"></span>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <label class="control-label col-md-6" for="first-name">Fecha Nacimiento <span class=""></span>
                                    </label>
                                </div>
                                <div class="col-md-6 col-sm-6" style="text-align: left;">
                                    <label class="control-label col-md-6" for="first-name" style="margin-top: 10px;">DUI<span class="required"></span>
                                    </label>
                                </div>

                                <div class="col-md-6 col-sm-6  form-group has-feedback">
                                    <input type="date" disabled class="form-control" name="" id="" value="<?php echo ($fila['fechaNacimiento']); ?>">
                                    <div class="clearfix"></div>
                                </div>
                                <div class="col-md-6 col-sm-6  form-group has-feedback">
                                    <input type="text" disabled class="form-control has-feedback-left" data-inputmask="'mask' : '99999999-9'" name="" id="" placeholder="89451289-8" value="<?php echo ($fila['dui']); ?>">
                                    <span class="fa fa-list-alt form-control-feedback left" aria-hidden="true"></span>



                                </div>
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

                                <div class="col-md-12 col-sm-12">
                                    <label class="control-label " style="text-align: center;" style="margin-top: 10px;">Direccion<span class="required"></span>
                                    </label>
                                </div>

                                <div class="col-md-9 col-sm-9  form-group has-feedback">
                                    <textarea class="form-control" disabled name="" id="" rows="2"><?php echo ($fila['direccion']); ?></textarea>

                                </div>
                                <div class="col-md-6 col-sm-6" style="text-align: left;">
                                    <label class="control-label col-md-6" for="first-name" style="margin-top: 10px;">Cargo de Trabajo<span class="required"></span>
                                    </label>
                                </div>
                                <div class="col-md-6 col-sm-6" style="text-align: left;">
                                    <label class="control-label col-md-6" for="first-name" style="margin-top: 10px;">Estado<span class="required"></span>
                                    </label>
                                </div>

                                <div class="col-md-6 col-sm-6  form-group has-feedback">
                                    <input type="text" disabled class="form-control has-feedback-left" name="" id="" placeholder="89451289-8" value="<?php echo ($fila['cargo']); ?>">
                                    <span class="fa fa-list-alt form-control-feedback left" aria-hidden="true"></span>



                                </div>
                                <div class="col-md-6 col-sm-6  form-group has-feedback">
                                    <input type="text" <?php if (($fila['estado']) == "INACTIVO") { ?> style="background-color: #e74d3c7a;" <?php } else { ?> style="background-color: #32ae349f;" <?php } ?> disabled class="form-control has-feedback-left" name="" id="" placeholder="" value="<?php echo ($fila['estado']); ?>">
                                    <span class="fa fa-list-alt form-control-feedback left" aria-hidden="true"></span>

                                </div>
                                <div class="col-md-12 col-sm-12  form-group has-feedback">

                                    <h2 style="text-align: center;"> CONTACTOS </h2>

                                </div>
                                <?php
                                include "../config/conexion.php";

                                $sql11 = "SELECT
	 
                                                telefonos.numero , empleado.idEmpleado
                                            FROM
                                                empleado
                                                INNER JOIN
                                                telefonos
                                                ON 
                                                    empleado.idEmpleado = telefonos.idEmpleado where empleado.idEmpleado =?";
                                $stmt11 = $conexion->prepare($sql11);
                                $stmt11->bind_param('s', ($fila['idEmpleado']));
                                $stmt11->execute();
                                $result11 = $stmt11->get_result();

                                while ($tel = $result11->fetch_assoc()) { ?>
                                    <div class="col-md-5 col-sm-5  form-group has-feedback">

                                        <input type="text" disabled class="form-control has-feedback-left" placeholder="Juan Jose" value="<?php echo ($tel['numero']) ?>">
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