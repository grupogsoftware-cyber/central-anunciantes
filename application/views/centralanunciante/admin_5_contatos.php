<?php include 'modulos/ajuda/conta_contato.php'; ?>
<div id="msg_add_cont" class="alert alert-warning" style="display:none;">
    <h4>
        <i class="fa fa-group" style="font-size:26px;"></i>
        <strong> OPS...</strong>
    </h4>
    Você ainda nao adicionou nenhuma forma de contato. Clique no botão [+ adicionar contato].
</div>
<div class="portlet">
    <div class="portlet-body">
        <h2 class="form-section">
            <i class="fa fa-reorder"></i> Deixe seus clientes falarem com você
        </h2>
        <p>
            Informe os contatos de seu negócio a serem exibidos em sua vitrine. 
            Você pode adicionar até 5 telefones, além e-mail, site, Skype, 
            Facebook, Twitter e Google+. 
        </p>
    </div>
</div>
</br>
</br>
</br>
<div class="form-horizontal">   
    <form action="contatos" method="post">
        <div class="form-body" id='lista-contatos'>

            <?php if (is_array($contatos)): ?>
                <?php foreach ($contatos as $contato): ?>
                    <div class="form-group contact-group" id="<?php echo $contato['nome']; ?>">
                        <label class="col-md-3 control-label" id="<?php echo $contato['nome']; ?>">
                            <?php echo $contato['nome']; ?>
                        </label>
                        <div class="col-md-6">
                            <div class="input-group input-icon inputmodal">
                                <i class="fa <?php echo $tipos_icon[$contato['nome']]; ?>"></i>
                                <input type="text" class="form-control" id="valor_remover" value="<?php echo $contato['valor']; ?>" readonly>
                                <input type="hidden" class="form-control" id="id_remover" value="<?php echo $contato['id']; ?>">
                                <span class="input-group-btn">
                                    <button type="button" data-toggle="modal" data-target="#modal-exclusao" data-nome="<?php echo $contato['nome']; ?>"  data-valor="<?php echo $contato['valor']; ?>"  data-id="<?php echo $contato['id']; ?>" class="btn red remover-contato-modal">                                            
                                       Remover
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div id="contador_telefone" style="display:block"><?php echo $valida_tel['readonly']; ?></div>   
    </form>    
</div>
<div class="form-actions fluid" id="tel_contador">
    <div class="row">
        <div class="col-md-12">
            <div class="col-md-offset-3 col-md-9">
                <button class="btn green" id="plus-contact">
                    <i class="fa fa-plus"></i>
                    Adicionar Contato
                </button>
            </div>
        </div>
    </div>
</div>
<div class="new-contacts" style="display: none">
    <h3 class="form-section">
        Adicionar Contatos
    </h3>
     
    <div class="form-horizontal">
        <form action="<?php echo base_url('central/contatos'); ?>" method="post" class="form-horizontal" id="form-contato" >
            <div class="form-body">
                <div class="form-group">
                    <label class="col-md-3 control-label">
                        Tipo de Contato 
                    </label>
                    <div class="col-md-6">
                        <select class="form-control" name='tipo_contato' id="tipo_contato">
                            <option value="">Selecione um tipo</option>
                            <?php foreach ($tipos as $tipo): ?>
                                <option value="<?php echo $tipo['id']; ?>" telefone="<?php echo $tipo['telefone']; ?>">  <?php echo $tipo['nome']; ?>  </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group" id="dsp-valor" style="display: none"> 
                    <label for="valor" class="col-md-3 control-label">
                        Valor
                    </label>
                    <div class="col-md-6" id="col-md-4">  

                        <div id="inputcelular" class="inputGroupContainer" style="display:none;"><input type="text" placeholder="celular" id="valor" name="celular" class="form-control" maxlength="15"<?php //echo $valida_tel['readonly']; ?> /></div>
                        <div id="inputemail" class="inputGroupContainer" style="display:none;"><input type="text" placeholder="Email" id="valor" name="Email" class="form-control" /></div>
                        <div id="inputfacebook" class="inputGroupContainer" style="display:none;"><input type="text" placeholder="Facebook" id="valor" name="Facebook" class="form-control"/>
                            <button type="button" class="help-contato-fb" style="display:none;" data-toggle="modal" data-target="#modal-help-facebook" id="btn-help-contato">
                                <i class="fa fa-question-circle"></i>
                            </button>
                        </div>
                        <div id="inputgoogleplus" class="inputGroupContainer" style="display:none;"><input type="text" placeholder="Google Plus" id="valor" name="googleplus" class="form-control" />
                            <button type="button" class="help-contato-gp" style="display:none;" class="btn btn-default" data-toggle="modal" data-target="#modal-help-gplus" id="btn-help-contato">
                                <i class="fa fa-question-circle"></i>
                            </button>
                        </div>
                        <div id="inputnome" class="inputGroupContainer" style="display:none;"><input type="text" placeholder="Nome" id="valor" name="Nome" class="form-control" /></div>
                        <div id="inputsite" class="inputGroupContainer" style="display:none;"><input type="text" placeholder="Site" id="valor" name="Site" class="form-control" /></div>
                        <div id="inputskype" class="inputGroupContainer" style="display:none;"><input type="text" placeholder="Skype" id="valor" name="Skype" class="form-control" maxlength="35"/></div>
                        <div id="inputtelefone" class="inputGroupContainer" style="display:none;"><input type="text" placeholder="Telefone" id="valor" name="telefone" class="form-control" /></div>
                        <div id="inputtelefonefree" class="inputGroupContainer" style="display:none;"><input type="text" placeholder="Telefone 0800" id="valor" name="telefonefree" class="form-control" maxlength="13"  /></div>
                        <div id="inputtwitter" class="inputGroupContainer" style="display:none;"><input type="text" placeholder="Twitter" id="valor" name="Twitter" class="form-control" />
                            <button type="button" class="help-contato-tw" style="display:none;" data-toggle="modal" data-target="#modal-help-twitter" id="btn-help-contato">
                                <i class="fa fa-question-circle"></i>
                            </button>
                        </div>


                        <div id="helper">  
                            <!--Telefone-->    
                            <span class="help-block" style="display:none; color:#333; " id="lbl-telefone"><?php echo $valida_tel['msg_alert'];?></span>
                            <span class="help-block" style="display:block; color:red; " id="lbl-telefone2">Limite excedido!!!, para para adicionar novo número deve remover um dos 5 registro inserido anteriormente.</span>
                            
                                <span class="help-block" style="display:none; color:#333;" id="lbl-telefonefree">Insira seu número +0800.</span>
                              
                            <!--Email-->
                            <span class="help-block" style="display:none; color:#333;" id="lbl-email">É por ele que entraremos em contato.</span>
                            <div id="div-lbl-email" style="display:none">
                            <span class="help-block" style="display:block; color:red;" id="lbl-email2"></span>
                            </div>
                            <!--Facebook-->    
                            <span class="help-block" style="display:none; color:#333;" id="lbl-facebook">Essa informação apenas será validada mediante url completa. Dica: http://www.facebook.com.br/usuário</span>
                                                       
                            <div id="div-lbl-facebook" style="display:none">
                            <span class="help-block" style="display:block; color:red; " id="lbl-facebook2"></span>
                            </div>  
                            <!--Google-Plus-->                                
                            <span class="help-block" style="display:none; color:#333;" id="lbl-goplus">Essa informação apenas será validada mediante url completa. Dica: http://www.plus.google.com/usuário</span>
                            <div id="div-lbl-googleplus" style="display:none">
                            <span class="help-block" style="display:block; color:red;" id="lbl-googleplus2"></span>
                            </div>  
                            <!--Nome-->    
                            <span class="help-block" style="display:none; color:#333;" id="lbl-nome">Insira seu nome completo</span>
                            <div id="div-lbl-nome" style="display:none">
                            <span class="help-block" style="display:block; color:red;" id="lbl-nome2"></span>
                            </div>
                            <!--Site-->        
                            <span class="help-block" style="display:none; color:#333;" id="lbl-site">Essa informação apenas será validada mediante url completa. Dica: http://www.seusite.com.br</span>
                            <div id="div-lbl-site" style="display:none">
                            <span class="help-block" style="display:block; color:red;" id="lbl-site2"></span>
                            </div>
                            <!--Site-->
                            <span class="help-block" style="display:none; color:#333;" id="lbl-skype">Insira seu endereço de Skype</span>
                            <div id="div-lbl-skype" style="display:none">
                            <span class="help-block" style="display:block; color:red;" id="lbl-skype2"></span>
                            </div>    
                            <!--Twitter-->
                            <span class="help-block" style="display:none; color:#333;" id="lbl-twitter">Essa informação apenas será validada mediante url completa. Dica: http://www.twitter.com.br/usuário</span>
                            <div id="div-lbl-twitter" style="display:none">
                            <span class="help-block" style="display:block;color:red;" id="lbl-twitter2"></span>
                            </div>    

                        </div>

                        </div>

                </div>
               
            </div>
            <div class="form-actions fluid" id="botoes" style="display: none">
                <div class="col-md-offset-3 col-md-9">
                    <button type="submit" name="submit" class="btn green btn-primary" id="btn-submit">
                        <i class="fa fa-save"></i>
                        Cadastrar Contato
                    </button>
                    <button type="reset" class="btn default" id="cancelar">
                        Cancelar
                    </button>
                </div>
            </div>
        </form>
    </div>
    </div>
</div>

<div id="modal-exclusao" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">                               
            <div class="modal-header" id="titulo-tag">
                <h3 class="modal-title">                          
                  Deseja realmente excluir o contato abaixo? 
                </h3>
            </div>

            <div class="modal-body">
            <form role="form">
            
                <div class="form-horizontal">
               
                    <div class="form-body" id='lista-contatos'>
                        <div class="form-group contact-group">
                           
                           <h3 id="nomemodaltxt" class="textnomemodal"></h3>
                                              
                            <div class="col-md-44">
                                <div class="input-group-modal ">
                                     <input type="text" class="valormodal" id="valormodal">
                                </div>
                                 <div id="blockpainel"></div>      
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            </div>

            <div class="modal-footer"> 
                    <button type="button" data-dismiss="modal" class="btn red remover-contato btn-submit" id="removerContato" >Remover Contato</button>
                    <button type="button" data-dismiss="modal" class="btn default btn-close">Cancelar</button>
                    <input type="hidden" class="form-control" id="idmodal" >
            </div>                                
                        
                    
        </div>
    </div>
</div>

<div id="modal-help-facebook" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
            <form role="form">
                <div class="form-horizontal">
                    <div class="form-body" id='lista-contatos'>
                        <div class="form-group contact-group">
                           <img SRC="<?php echo base_url('assets/image/helps/help-facebook.png'); ?>" id="img-help-contato" >
                        </div>
                    </div>
                </div>
            </form>
            </div>
            <div class="modal-footer"> 
                    <button type="button" data-dismiss="modal" class="btn default btn-close">FECHAR</button>
                    <input type="hidden" class="form-control" id="idmodal" >
            </div>                                
        </div>
    </div>
</div>

<div id="modal-help-gplus" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
            <form role="form">
                <div class="form-horizontal">
                    <div class="form-body" id='lista-contatos'>
                        <div class="form-group contact-group">
                           <img SRC="<?php echo base_url('assets/image/helps/help-gplus.png'); ?>" id="img-help-contato" >
                        </div>
                    </div>
                </div>
            </form>
            </div>
            <div class="modal-footer"> 
                    <button type="button" data-dismiss="modal" class="btn default btn-close">FECHAR</button>
                    <input type="hidden" class="form-control" id="idmodal" >
            </div>                                
        </div>
    </div>
</div>

<div id="modal-help-twitter" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
            <form role="form">
                <div class="form-horizontal">
                    <div class="form-body" id='lista-contatos'>
                        <div class="form-group contact-group">
                           <img SRC="<?php echo base_url('assets/image/helps/help-twitter.png'); ?>" id="img-help-contato" >
                        </div>
                    </div>
                </div>
            </form>
            </div>
            <div class="modal-footer"> 
                    <button type="button" data-dismiss="modal" class="btn default btn-close">FECHAR</button>
                    <input type="hidden" class="form-control" id="idmodal" >
            </div>                                
        </div>
    </div>
</div>	