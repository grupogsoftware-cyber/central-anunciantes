<!--
Revisado Nov.2019
Genilson Silva
-->
<?php include 'modulos/ajuda/dados_iniciais.php'; ?>
<?php if(!empty($alert)){ echo $alert; }?>
<div class="portlet">
    <div class="portlet-body">
        <h2 class="form-section">
            <i class="fa fa-reorder"></i> Tudo começa por aqui!
        </h2>
        <p>Digite as informações para dar o pontapé inicial na montagem da sua vitrine, capriche na descrição, selecione corretamente a categoria e tenha em mãos o CEP para informar o endereço, essa informação será necessária ainda que sua vitrine não pretenda exibir o endereço físico.
        </p>
        </br>
        <p>Ah! Caso surge alguma dúvida, note que logo acima no seu canto direito da tela você poderá contar com um AJUDA :)</p>
    </div>
</div>
</br>
</br>
</br>
<div class="portlet box" id="svdados">
    <div class="portlet-body form">
        <form action="<?php echo base_url("dados-iniciais"); ?>" method="post" class="form-horizontal" id="form-informacoes">
            <div class="form-body" >
                <h3 class="form-section">
                    Bora começar? <small> Descreva as informações a seguir.</small>
                </h3>
                <br>
                <div class="form-group">
                    <label class="col-md-1 control-label">
                        <strong>Título:</strong>
                    </label>
                    <div class="col-md-8">
                        <input type="text" class="form-control" name="titulo" maxlength="100"  placeholder="Titulo" id="titul" value='<?php  echo (set_value('titulo') != '') ? set_value('titulo') : $vitrine['titulo']; ?>'>
                        <span class="help-block" id="titulo-help">
                            Digite o título do seu negócio.
                        </span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-1 control-label">
                        <strong>Descri&ccedil;ão:</strong>
                    </label>
                    <div class="col-md-8">
                        <textarea class="form-control" name="descricao" id="descricao" rows="7" maxlength="300"><?php echo (set_value('descricao') != '') ? set_value('descricao') : $vitrine['descricao']; ?></textarea>
                        <span class="help-block" id="descricao-help">
                            Digite a descrição de seu negócio.
                        </span>
                        <span class="help-block" id="descricao-qtd">
                        </span>
                    </div>
                </div>
                <br>
                <br>
                <h3 class="form-section">
                    Categoria de seu negócio <small> selecione a que melhor se encaixa</small>
                </h3>
                </br>
                <div class="form-group">
                    <label class="col-md-3 control-label">
                        <strong>Categoria:</strong>
                    </label>
                    <div class="col-md-4">
                        <select class="form-control select2me categoria" name='categoria'>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?php echo $categoria['id']; ?>" <?php echo (set_select('categoria', $categoria['id']) != '') ? set_select('categoria', $categoria['id']) : ($categoria['id'] == $vitrine['cat_id']) ? 'selected' : ''; ?>><?php echo $categoria['nome']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label">
                        <strong>Subcategoria:</strong>
                    </label>
                    <div class="col-md-4">
                        <select class="form-control select2me subcategoria" name='subcategoria'>
                            <option value="<?php echo $vitrine['sub_cat_id']; ?>"  selected><?php echo $vitrine['sub_cat_nome']; ?></option>
                        </select>
                    </div>
                </div>
                </br>
                </br>
                <h3 class="form-section">
                    Endereço de seu negócio <small> informe corretamente o CEP.</small>
                </h3>
                </br>
                <div class="form-group " >
                    <label class="col-md-3 control-label">
                        CEP:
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
                        Endereço:
                    </label>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="endereco" readonly="" placeholder="Endereço" id="endereco" value='<?php echo (set_value('endereco') != '') ? set_value('endereco') : $vitrine['endereco']; ?>'>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label">
                        Bairro:
                    </label>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="bairro" readonly="" placeholder="Bairro" id="bairro" value='<?php echo (set_value('bairro') != '') ? set_value('bairro') : $vitrine['bairro']; ?>'>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label">
                        Cidade:
                    </label>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="cidade" readonly="" placeholder="Cidade" id="cidade" value='<?php echo utf8_decode((set_value('cidade') != '') ? set_value('cidade') : $vitrine['cidade']); ?>'>
                        <input type="hidden" class="form-control" name="cidade_id" id="cidade_id" value='<?php echo (set_value('cidade_id') != '') ? set_value('cidade_id') : $vitrine['cidade_id']; ?>'>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label">
                        UF:
                    </label>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="uf" readonly="" placeholder="UF" id="uf" value='<?php echo (set_value('uf') != '') ? set_value('uf') : $vitrine['uf']; ?>'>
                    </div>
                </div>   
                <div class="form-group">
                    <label class="col-md-3 control-label">
                        Número:
                    </label>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="numero" maxlength="20"  placeholder="Número" id="numero" value='<?php echo (set_value('numero') != '') ? set_value('numero') : $vitrine['numero']; ?>'>
                    </div>
                </div>   
                <div class="form-group">
                    <label class="col-md-3 control-label">
                        Complemento:
                    </label>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="complemento" placeholder="Complemento" id="complemento" value='<?php echo (set_value('complemento') != '') ? set_value('complemento') : $vitrine['complemento']; ?>'>
                    </div>
                </div>  
                </br>
                </br>
                <h3 class="form-section">
                    Preferências da vitrine <small> defina algumas características de sua vitrine</small>
                </h3>
                </br>
                <div class="form-group">
                    <label class="col-md-3 control-label">
                        Exibir Endereço:
                    </label>
                    <div class="col-md-9">
                        <div class="checkbox-list">
                            <label class="checkbox-inline">
                                <input type="checkbox" id="exibir_endereco" name="visualizar_endereco" value="sim"  <?php echo (set_checkbox('visualizar_endereco', 'sim') != '') ? set_checkbox('visualizar_endereco', 'sim') : ($vitrine['visualizar_endereco'] == 1) ? 'checked' : ''; ?> />
                                Sim
                            </label>
                            <span class="help-block" style="color:#333;">Marque esta opção para exibir o endereço do seu negócio na vitrine.</span>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label">
                        Público Adulto:
                    </label>
                    <div class="col-md-9">
                        <div class="checkbox-list">
                            <label class="checkbox-inline">
                                <input type="checkbox" id="adulto" name="adulto" value="sim"  <?php echo (set_checkbox('adulto', 'sim') != '') ? set_checkbox('adulto', 'sim') : ($vitrine['adulto'] == 1) ? 'checked' : ''; ?> />
                                Sim
                            </label>
                            <span class="help-block" style="color:#333;">Marque esta opção caso sua vitrine possua conteúdo para maiores de 18 anos.</span>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <br>
            <div class="form-actions fluid btn-submit-dados-iniciais">
                <button type="submit" name="submit" id="slvform" class="btn green" data-target="#svdados" onclick="location.href='#topscroll' ">
                    <i class="fa fa-save"></i> 
                    Salvar Dados  Iniciais
                </button>
            </div>
        </form>
    </div>
</div>