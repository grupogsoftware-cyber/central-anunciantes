<?php include 'modulos/ajuda/galeria_imagem.php'; ?>
<div class="portlet">
    <div class="portlet-body">
        <h2 class="form-section">
            <i class="fa fa-reorder"></i> Mostre mais do seu negócio
        </h2>
        <p>
            Valorize o seu negócio acrescentando até 24 fotos que apresentam seu estabelecimento, 
            produtos ou serviços comercializados. 
        </p>
    </div>
</div>
</br>
</br>
</br>
<div id="galeria-fotos" onload="upload()">
    <div class='container' id='sortable'>
        <div class='upload upload-video' style="font-size: 9em;">
            <input type='text' name='contador' id='contador' readonly="true" value="Até 24 imagens" />
            <i class="icon-image-add"></i>
        </div>
    </div>
    <div style="display: none;">
        <form action='<?php echo base_url('adicionar-galeria-de-fotos'); ?>' method='post' enctype='multipart/form-data' id='form-galeria'>
            <input type='file' name='file[]' id='file-upload' multiple/>
        </form>
    </div>
</div>
<div id="modal-informacoes" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?php echo base_url('ajax/salvar_informacoes_foto'); ?>" class="form-horizontal" id="form-modal-informacoes-foto">
                <div class="modal-header" id="titulo-tag">
                    <h4 class="modal-title">Adicionando informações a sua foto.</h4>
                </div>
                <div class="modal-header" id="titulo-descricao">
                    <h4 class="modal-title">Para cada foto você pode acrescentar até 3 palavras-chaves e uma descrição(texto) de até 600 cacacteres.</h4><br>
                    <h4 class="modal-title">Palavras chaves.</h4>                
                    <div class="form-group" id="input-chave">
                        <label class="control-label col-md-3">
                            Adicionando informações a sua foto
                        </label>
                        <div class="col-md-9">
                            <input id="palavra-chave" type="text" name="palavra_chave"  maxlength="600" class="form-control "  data-role="tagsinput" />
                            <span  id="lbl-tags"></span>
                            <div id="container-tags">
                                <div id="retorno-tagspan"></div>
                                <div id="retorno-tagspanid"></div>
                            </div>
                        </div>
                    </div>
                    <!--
                    <div id="del-palavra-chave">
                        <button id="del-tags" type="button" class="btn red">Remove</button>
                    </div>-->
                    <div class="form-group">
                        <label class="control-label col-md-3">Descrição</label>
                        <div class="col-md-9">
                            <textarea id="descricao-foto" class="form-control" name="descricao_foto"  maxlength="1000" rows="2" placeholder="Escreva uma descrição para sua foto."></textarea>
                            <span class="help-block" id="descricao-qtd">.</span>
                            <span>Digite a palavra-chave e tecle Enter ou vírgula</span>
                        </div> 
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="image_id" value="" id="image-id" />
                        <button id="fechar_modal" type="button" data-dismiss="modal" class="btn default btn-close">Fechar</button>
                        <button type="button" id="save-load" class="btn green btn-submit">Salvar alterações</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>