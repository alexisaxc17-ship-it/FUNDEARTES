<div class="modal fade " id="verChildresn<?php echo ($fila['idInstrumento']) ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #68cdbfe6 !important;">
                <h6 class="modal-title" style="color: #fff; text-align: center;">
                    Imformacion del instrumento
                </h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>


            <form method="POST">
                <input type="hidden" name="idmodal" id="idmodal" value="<?php echo ($fila['idInstrumento']); ?>">


                <div class="modal-body" id="cont_modal">


                    <div class="col-md-12" style="display: flex; justify-content: center; border:none; ">
                        <div class="image view view-first" style="width: 230px; padding: 2% 0; height:225px ;  display: flex; justify-content: center;  background-color: #a8f0e6a2;  border-radius: 20px;">


                            <img class="img-responsive img-circle" src=" ..<?php echo ($fila['fotoIsntrumento']); ?>" id="fotoIsntrumento" alt="Sin imagen" title="cambiar el avatar" style="width: 200px; display: block; height:195px; display: flex; justify-content: center; border: none; border-radius: 20px;">


                        </div>
                    </div>


                    <div class="col-md-12" style="display: flex; justify-content: center; margin-top: 20px;">
                        <div class="x_panel">
                            <div class="x_title" style="display: flex; justify-content: center;">
                                <h2> Código:&nbsp&nbsp<?php echo ($fila['idInstrumento']); ?> &nbsp&nbsp&nbspNombre: <?php echo ($fila['nombreInstrumeto']); ?></h2>

                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group row" style="display: flex; justify-content: center;">

                                <br>
                                <div class="col-md-9 col-sm-9">
                                    <label class="control-label col-md-12" style="text-align: center;">Categoría de Instrumento
                                    </label>
                                </div>

                                <div class="col-md-9 col-sm-9  form-group has-feedback">
                                    <input type="email" disabled class="form-control has-feedback-left" name="" id="" placeholder="juanperez@ues.edu.sv" value="<?php echo ($fila['nombreCategoria']); ?>">
                                    <span class="fa fa-check form-control-feedback left" aria-hidden="true"></span>
                                </div>
                                <div class="col-md-9 col-sm-9">
                                    <label class="control-label col-md-12" style="text-align: center;">Marca de Instrumento
                                    </label>
                                </div>

                                <div class="col-md-9 col-sm-9  form-group has-feedback">
                                    <input type="email" disabled class="form-control has-feedback-left" name="" id="" placeholder="juanperez@ues.edu.sv" value="<?php echo ($fila['nombreMarca']); ?>">
                                    <span class="fa fa-check form-control-feedback left" aria-hidden="true"></span>
                                </div>
                                <div class="col-md-9 col-sm-9">
                                <label class="control-label col-md-12" style="text-align: center;">ESTADO
                                    </label>
                                </div>
                                <div class="col-md-9 col-sm-9  form-group has-feedback">
                                    <input type="text" <?php if (($fila['estado']) == "INACTIVO") { ?> style="background-color: #e74d3c7a;" <?php } else { ?> style="background-color: #32ae349f;" <?php } ?> disabled class="form-control has-feedback-left" name="" id="" placeholder="" value="<?php echo ($fila['estado']); ?>">
                                    <span class="fa fa-list-alt form-control-feedback left" aria-hidden="true"></span>

                                </div>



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