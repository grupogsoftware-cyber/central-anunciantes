<div class="form-horizontal">
    <div class="alert alert-danger" style="display:none;">
        <h4><i class="fa fa-frown-o" style="font-size:26px;"></i><strong> OPS...</strong></h4>
        <span id="lbl-fc-user"></span>
    </div>
    <div class="form-body" id='lista-contatos'>
        <?php if (is_array($contatos)): ?>
            <?php foreach ($contatos as $contato): ?>
                <div class="form-group contact-group" id="<?php echo $contato['nome']; ?>">
                    <label class="col-md-3 control-label" id="<?php echo $contato['nome']; ?>"  >
                        <?php echo $contato['nome']; ?>
                    </label>
                    <div class="col-md-6">
                        <div class="input-group input-icon">
                            <i class="fa <?php echo $tipos_icon[$contato['nome']]; ?>"></i>
                            <input type="text" class="form-control" nome="valor" id="valor_remover" value="<?php echo $contato['valor']; ?>" readonly>
                            <input type="hidden" class="form-control" nome="id" value="<?php echo $contato['id']; ?>">
                            <span class="input-group-btn">
                                <button type="button" class="btn red remover-contato-modal-lista" data-target="#modal-exclusao" data-toggle="modal" data-nome="<?php echo $contato['nome']; ?>"  data-valor="<?php echo $contato['valor']; ?>"  data-id="<?php echo $contato['id']; ?>">                                            
                                    Remover
                                </button>
                            </span>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>    
</div>