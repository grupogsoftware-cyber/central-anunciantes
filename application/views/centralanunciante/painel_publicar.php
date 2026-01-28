<div class="portlet box" style="background-color: #eee;">
    <div class="portlet-title">
        <div class="caption">
            <i class="fa fa-reorder"></i>
            <span style="color: #000;">Publicar agora</span>
        </div>
    </div>
    <div class="portlet-body form">
        <form action="<?php echo base_url("central/publicar"); ?>" method="post" class="form-horizontal" id="form-informacoes">
            <div class="form-body">
                <div class="form-group">
                    <label class="col-md-3 control-label">
                        Li e aceito os <a href="">termos de serviço</a>
                    </label>
                    <div class="col-md-9">
                        <div class="checkbox-list">
                            <label class="checkbox-inline">
                                <input type="checkbox" id="publicar" name="publicar" value="sim"/>
                                Sim
                            </label>
                        </div>
                    </div>
                </div>            
            </div>
            <div class="form-actions fluid">
                <div class="col-md-offset-3 col-md-9">
                    <button type="submit" class="btn green">
                        <i class="fa fa-check"></i> 
                        Publicar
                    </button>
                    <button type="reset" class="btn default red">
                        Cancelar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>