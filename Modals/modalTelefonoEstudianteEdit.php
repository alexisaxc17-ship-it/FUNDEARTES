<div class="modal fade " id="edit<?php echo ($fila['idTelefono']) ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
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
                <input type="button" name="idmodal" id="idmodal" value="<?php echo ($fila['idTelefono']); ?>">
               
               

                <div class="modal-body" id="cont_modal">



                    <div class="col-md-12" style="display: flex; justify-content: center;">
                        <div class="x_panel">
                            <div class="x_title">
                                <h2><img src="../img/sistema/telefono.png" width="30" height="30" /> &nbsp&nbsp Editar Contacto</h2>
                                <ul class="nav navbar-right panel_toolbox">
                                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                                    </li>

                                </ul>
                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group row">
                                <label class="control-label col-md-3 col-sm-3 col-xs-3">Numero De Telefono</label>
                                <div class="col-md-9 col-sm-9 col-xs-9">
                                    <input type="text" class="form-control" id="telefono<?php echo ($fila['idTelefono']) ?>" name="telefono<?php echo ($fila['idTelefono']) ?>" data-inputmask="'mask' : '(503)+ 9999-9999'"
                                    value="<?php echo ($fila['numero']) ?>">
                                    <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" onclick="editarTelefonos('<?php echo($fila['idTelefono']); ?>')">Guardar</button>

                </div>
            </form>

        </div>
    </div>
</div>
<!---fin ventana Update --->