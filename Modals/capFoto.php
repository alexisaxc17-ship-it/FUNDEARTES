<div class="modal fade" id="camaraModal" tabindex="-1" role="dialog" aria-labelledby="camaraModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #68cdbfe6 !important;">
                <h5 class="modal-title" id="camaraModalLabel">Tomar Fotografia</h5>
                <button type="button" id="cerrar" class="close" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <label for="seleccionCamara">Seleccionar Cámara:</label>
                <select id="seleccionCamara" class="form-control"></select>
                <video id="video" style="width: 100%; height: 100%; border-radius: 5%; margin-top: 10px;" autoplay></video>
            </div>
            <div class="modal-footer" style="background-color: #68cdbfe6 !important;">
                <button type="button" class="btn btn-danger" id="cerrar1">Cerrar</button>
                <button type="button" class="btn btn-success " id="capturarFoto">Capturar Foto</button>
            </div>
        </div>
    </div>
</div>