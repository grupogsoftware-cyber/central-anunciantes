<h3 class="form-section">
    <small>Alterar Senha</small>
</h3>

<?php if(!empty($mensagem)){echo $mensagem;}?>

<div class="note note-success" style="display:none;" id="msg-alt-pass">
    <h4 class="block"><i class="fa fa-check" style="font-size:20px;"></i>Alterado com Sucesso</h4>
    <p>Os dados de acesso foram atualizados.</p>
</div> 

<div id="msg-alt-pass-error" class="alert alert-warning" style="display:none;">
    <h4><i class="fa fa-group" style="font-size:26px;"></i><strong> OPS...</strong></h4>
    Senha atual inválida, os dados não foram atualizados.      
</div>

<div id="msg-compare-pass-error" class="alert alert-warning" style="display:none;">
    <h4><i class="fa fa-group" style="font-size:26px;"></i><strong> OPS...</strong></h4>
    Confirmar senha deve ser igual a nova senha.     
</div>

<?php $senn = $vitrine['senha'];  ?>
<div id='valid_atual' style="display:none;" >
    <input class="form-control" id="ipt_valid" value='<?php echo $senn; ?>'> 
</div>    
    
<div class="portlet-body form">
    <form action="<?php echo base_url('conta-alterar-senha'); ?>" method="post" name="formsenha" class="form-horizontal" id="form-alter-senha">
        <div class="form-body">
            <div class="form-group">
                <label class="col-md-3 control-label" id="label-class-atual">
                    Senha Atual
                </label>
                <div class="col-md-4">
                    <input type="password" class="form-control" placeholder="Senha Atual" id="senha_atual" name='senha_atual' value=''>
                </div>
            </div>                        
            <div class="form-group">
                <label class="col-md-3 control-label" id="label-class-nova">
                    Nova Senha
                </label>
                <div class="col-md-4">
                    <input type="password" class="form-control" placeholder="Nova Senha" id="senha_nova" name='senha_nova' value=''>
                </div>
            </div>                        
            <div class="form-group">
                <label class="col-md-3 control-label" id="label-class-rnova">
                    Confirma Senha
                </label>
                <div class="col-md-4">
                    <input type="password" class="form-control" placeholder="Confirma Senha" id="resenha_nova" name='resenha_nova' value=''>
                </div>
            </div>                        
        </div>
        <div class="form-actions fluid" id="asdf">
            <div class="col-md-offset-3 col-md-9" >
                <button type="submit" class="btn green" id="btn-alter-senha"  onClick="validarSenha()">
                    <i class="fa fa-check"></i> 
                    Salvar Alteração
                </button>
                <button type="reset" class="btn default red">
                    Cancelar
                </button>
            </div>
        </div>
    </form>
</div>	