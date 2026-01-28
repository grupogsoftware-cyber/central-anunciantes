<!--
Revisado Nov.2019
Genilson Silva
-->
<?php include 'modulos/ajuda/imagem_capa.php'; ?>
<div class="portlet">
    <div class="portlet-body">
        <h2 class="form-section">
            <i class="fa fa-reorder"></i> Capriche no background
        </h2>
        <p>
            Acrescentar imagem de capa na página, deixa o layaut com um aspecto incrível, 
            passará mais credibilidade ao usuário que visitar a vitrine favorecendo projetar ainda melhor sua marca. 
        </p>        
    </div>
</div>
<br><br>
<div class="note note-success" style="display:none;" id="msgcapa">
    <h4 class="block"><i class="fa fa-check" style="font-size:20px;"></i> Removido com sucesso</h4>
    <p>
        É importante que sua loja contenha uma imagem de capa.
    </p>
</div>    
<div id="logotipo-fotos">
    <div class='container' id='sortable'>
        <div class='uploadlogotipo upload-video' style="font-size: 9em;">
            <i class="icon-image-add"></i>
        </div>
    </div>
    <div style="display: none;">
        <form action='<?php echo base_url('adicionar-imagem-capa'); ?>' method='post' enctype='multipart/form-data' id='form-imgcapa'>
            <input type='file' name='file[]' id='file-upload' multiple/>
        </form>
    </div>
</div>
<div class="popover confirmation fade left in" id="confirmationimgcapa" style="top: 190px; left: 910px; display: none;">
    <div class="arrow" style="top: 50%;"></div>
        <h3 class="popover-title"> <i class="fa fa-trash-o"></i> Remover Capa?</h3>
        <div class="popover-content text-center">
            <div class="btn-group">
                <a class="btn btn-xs btn-success" data-apply="confirmation">
                Remover</a>
                <a class="btn btn-xs btn-danger" data-dismiss="confirmation">
                Cancelar</a>
            </div>
        </div>
    </div>
</div>