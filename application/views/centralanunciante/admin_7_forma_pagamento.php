<?php include 'modulos/ajuda/forma_pagamento.php'; ?>
<?php if(!empty($alert)){ echo $alert; }?>
<div class="portlet">
    <div class="portlet-body">
        <h2 class="form-section">
            <i class="fa fa-reorder"></i> Mostre como seu cliente pode pagar
        </h2>
        <p>Escolha abaixo as formas de pagamento aceitas por seu negócio e 
            cative cada vez mais seu cliente. 
        </p>       
    </div>
</div>
<br>
<div class="margin-top-10">
    <ul class="mix-filter">
        <li class="filter" data-filter="all">
            Todas
        </li>
        <li class="filter" data-filter="cartao-credito">
            Cartão de Crédito
        </li>
        <li class="filter" data-filter="cartao-debito">
            Cartão de Débito
        </li>
        <li class="filter" data-filter="tickets">
            Tickets
        </li>
        <li class="filter" data-filter="financiamento">
            Financiamento
        </li>
        <li class="filter" data-filter="intermediadores-online">
            Intermediadores online
        </li>
        <li class="filter" data-filter="outros">
            Outros
        </li>
    </ul>
    <form action="<?php echo base_url('forma-de-pagamento'); ?>"  method="POST" class="form-horizontal">
        <div class="row mix-grid form payment-methos">        
            <?php foreach ($forma_pagamentos as $forma_pagamento): ?>                
                <div class="col-md-3 col-sm-4 mix <?php echo $forma_pagamento['categoria']; ?>  ">
                    <div class="mix-inner">
                        <div class="checkbox">
                            <label for="<?php echo $forma_pagamento['id']; ?>">
                                <img src='<?php echo "assets/image/forms-payments/{$forma_pagamento['imagem']}"; ?>' class="pull-left img-bandeira"/>
                            </label>
                            <label style="margin-top:10px;">
                                <input type="checkbox" id="<?php echo $forma_pagamento['id']; ?>" class="checkboox" name='forma_pagamento[]' value='<?php echo $forma_pagamento['id']; ?>' <?php echo (in_array($forma_pagamento['id'], $selecionados)) ? 'checked' : ''; ?>> 
                                <span style="font-size: 12px;">
                                    <?php echo $forma_pagamento['nome']; ?>            
                                </span>
                            </label>
                        </div>
                    </div>
                </div>                
            <?php endforeach; ?>        
        </div>
        <br><br>
        <div class="fluid btn-submit-forma-pagamento">
            <button type="submit" class="btn green">
                <i class="fa fa-save"></i>
                Salvar
            </button>
        </div>
    </form>
</div>