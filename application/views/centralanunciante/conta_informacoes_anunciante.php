<h3 class="form-section">
    <small>Informe corretamente o endereço do Anunciante</small>
</h3>

<?php if(!empty($mensagem)){echo $mensagem;}?>

<div class="note note-success" style="display:none;" id="msgsvs">
    <h4 class="block"><i class="fa fa-check" style="font-size:20px;"></i> Salvo com sucesso</h4>
    <p>
        Os dados de sua vitrine foram atualizados.
    </p>
</div>            
<div class="portlet-body form" id="svdado">
    <form action="<?php echo base_url("conta-informacoes"); ?>" method="post" class="form-horizontal" id="form-anunciantes">
        <div class="form-body">
            <div class="form-group">
                <label class="col-md-3 control-label">
                    CEP
                </label>                    
                <div class="col-md-4">
                    <button class="btn blue" id="cepbtn" type="button">Buscar</button>                              
                    <input type="text" class="cep" placeholder="CEP" id="cep" maxlength="9" name='cep' onkeypress="formatar('#####-###', this)"  value='<?php echo (set_value('cep') != '') ? set_value('cep') : $vitrine['cep']; ?>'>
                    <span class="help-block" style="color:#333;">Insira apenas números. Caso não saiba o CEP, <a target="_blank" href="http://www.buscacep.correios.com.br">clique aqui</a></span>
                    <span id="valida_cep" style="color:red; display:none;" >CEP não encontrado, confira o número digitado.</span>
                    <span id="conecta_cep" style="color:red; display:none;" >Falha ao buscar CEP, por favor tente novamente.</span>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label">
                    Endereço
                </label>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="endereco" readonly="" placeholder="Endereço" id="endereco" value='<?php echo (set_value('endereco') != '') ? set_value('endereco') : $vitrine['endereco']; ?>'>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label">
                    Bairro
                </label>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="bairro" readonly="" placeholder="Bairro" id="bairro" value='<?php echo (set_value('bairro') != '') ? set_value('bairro') : $vitrine['bairro']; ?>'>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label">
                    Cidade
                </label>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="cidade" readonly="" placeholder="Cidade" id="cidade" value='<?php echo utf8_decode((set_value('cidade') != '') ? set_value('cidade') : $vitrine['cidade']); ?>'>
                    <input type="hidden" class="form-control" name="cidade_id" id="cidade_id" value='<?php echo (set_value('cidade_id') != '') ? set_value('cidade_id') : $vitrine['cidade_id']; ?>'>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label">
                    UF
                </label>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="uf" readonly="" placeholder="UF" id="uf" value='<?php echo (set_value('uf') != '') ? set_value('uf') : $vitrine['uf']; ?>'>
                </div>
            </div>   
            <div class="form-group">
                <label class="col-md-3 control-label">
                    Número
                </label>
                <div class="col-md-4">
                    <input type="text" class="form-control" maxlength="6" name="numero" placeholder="Número" id="numero" value='<?php echo (set_value('numero') != '') ? set_value('numero') : $vitrine['numero']; ?>'>
                </div>
            </div>   
            <div class="form-group">
                <label class="col-md-3 control-label">
                    Complemento
                </label>
                <div class="col-md-4">
                    <input type="text" class="form-control" maxlength="100" name="complemento" placeholder="Complemento" id="complemento" value='<?php echo (set_value('complemento') != '') ? set_value('complemento') : $vitrine['complemento']; ?>'>
                </div>
            </div>              
        </div>            
        <div class="form-actions fluid">
            <div class="col-md-offset-3 col-md-9">
                <!--<button type="submit" class="btn green" id='ins-cep-infor'>
                    <i class="fa fa-check"></i> 
                    Enviar
                </button>-->
                <button type="submit" name="submit" id="slvform" class="btn green" data-target="#svdado" onclick="location.href='#topscroll' ">
                    <i class="fa fa-save"></i> 
                    Salvar Dados  Iniciais
                </button>
                <button type="reset" class="btn default red">
                    Cancelar
                </button>
            </div>
        </div>
    </form>
</div>
