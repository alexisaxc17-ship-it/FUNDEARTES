<div class="modal fade " id="editChildresn<?php echo ($fila['idEmpleado']) ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #26B99A !important;">
                <h6 class="modal-title" style="color: #fff; text-align: center;">
                    Contactos Empleado
                </h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>


            <form method="POST">
                <input type="hidden" name="idmodal" id="idmodal" value="<?php echo ($fila['idEmpleado']); ?>">
                <input type="hidden" name="opcion" id="opcion" value="registroTelefono">
               

                <div class="modal-body" id="cont_modal">


                <div class="col-md-12" style="display: flex; justify-content: center;">
                        <h2 style="display: flex; justify-content: center;">
                            <img src="../img/sistema/directorio-telefonico.png" width="40" height="40" /> &nbsp&nbsp <?php echo ($fila['nombreCompleto']); ?>

                        </h2>
                    </div>


                    <div class="col-md-12" style="display: flex; justify-content: center;">
                        <div class="x_panel">
                            <div class="x_title">
                                <h2><img src="../img/sistema/telefono.png" width="30" height="30" /> &nbsp&nbsp Nuevo Contacto</h2>
                                <ul class="nav navbar-right panel_toolbox">
                                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                                    </li>

                                </ul>
                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group row">
                                <label class="control-label col-md-3 col-sm-3 col-xs-3">Numero De Telefono</label>
                                <div class="col-md-9 col-sm-9 col-xs-9">
                                    <input type="text" class="form-control" id="telefono<?php echo ($fila['idEmpleado']) ?>" name="telefono<?php echo ($fila['idEmpleado']) ?>" data-inputmask="'mask' : '(503)+ 9999-9999'">
                                    <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" onclick="validarTelefonos('<?php echo($fila['idEmpleado']); ?>')">Guardar</button>

                </div>
            </form>

        </div>
    </div>
</div>
<!---fin ventana Update --->


