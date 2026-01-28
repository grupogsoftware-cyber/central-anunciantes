<?php include 'modulos/ajuda/horario_funcionamento.php'; ?>
<div class="portlet">
    <div class="portlet-body">
        <h2 class="form-section">
            <i class="fa fa-reorder"></i> Publique aqui quais horários de atendimento.
        </h2>
        <p>
          Para informar horários de intervalos basta clicar no icone (+), essa informação gravada, sua vitrine mostrará quando seu negócio estiver indisponível para atendimento. 
        </p>        
    </div>
</div>
<div class="container-horafuncionamento col-md-12">
  <form action="<?php echo base_url("horario-funcionamento"); ?>"  method="post" class="form-horizontal" id="form_horario_funcionamento">
    <div class="  ">         
      <div class="col-md-12">
        <div class="entrada col-md-2 mar20">
            <div class="time-day"><input type="checkbox" class="check-dom" value="1" name="chk-dom" >
            Domingo
            </div>
        </div>
        <div class="entrada coluna2 col-md-2 mar20">
            <input type="text" readonly='true' class="dom_hora" placeholder="<?php if(!empty($_dom_hora_1)){echo $_dom_hora_1;}else{echo 'Horário Inicial';} ?>" value="" name="dom-hora1" >
            <?php if(empty($_dom_hora_1)) 
                { echo "<span id='tooltipconf' class='small'>
                          <a class='tooltips'><span class='exclamation-dom'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>
                            <span id='tooltipcep' class='texttooltip'>
                                <strong>Inserir horário de início (Domingo)</strong>
                              <span class='tooltipatention'><br><br>
                                Se caso não houver esse expediênte, não se preocupe, deixa assim mesmo.
                              </span>
                            </span>
                          </a>
                        </span>"; 
                }
            ?>
        </div>
        <div class="entrada col-md-2 mar20"> <!- -set-col-hora col-md-2- ->
            <input type="text" readonly='true' class="dom_hora" placeholder="<?php if(!empty($_dom_hora_2)){echo $_dom_hora_2;}else{echo 'Horário Final';} ?>" value="" name="dom-hora2">
            <?php if(empty($_dom_hora_2)) 
                { echo "<span id='tooltipconf' class='small'>
                          <a class='tooltips'><span class='exclamation-dom'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>
                            <span id='tooltipcep' class='texttooltip'>
                                <strong>Inserir horário final de expediênte (Domingo)</strong>
                              <span class='tooltipatention'><br>
                                Se caso não houver esse expediênte, não se preocupe, deixa assim mesmo.
                              </span>
                            </span>
                          </a>
                        </span>"; 
                }
            ?>
        </div>
        <div class="col-md-1 btn-intervalo-dom mar20">
            <span id='tooltipconf' class='small'>
              <a class='tooltips plus-intervalo-dom'><span ><i class='fa fa-plus exclamation-color'></i></span>
                <span id='tooltipcep' class='texttooltip'>
                    <strong>Inserir horário de intervalo</strong>
                    <br>
                  <span class='tooltipatention'><br>
                    Ignore essa opção caso não fecha para almoço e janta.
                  </span>
                </span>
              </a>
            </span>
        </div>
        <div class="intervalo-dom" style="display: none;">
            <div class="entrada coluna4 col-sm-6 col-md-2 mar20">
                <input type="text" readonly='true' class="dom_hora" placeholder="<?php if(!empty($_dom_hora_3)){echo $_dom_hora_3;}else{echo 'Início intervalo';} ?>" value="" name="dom-hora3">
                <?php if(empty($_dom_hora_3)) {/*echo "<span class='exclamation-dom'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>"; */} ?>
            </div>
            <div class="entrada coluna5 col-sm-6 col-md-2 mar20">
                <input type="text" readonly='true' class="dom_hora" placeholder="<?php if(!empty($_dom_hora_4)){echo $_dom_hora_4;}else{echo 'Fim intervalo';} ?>" value="" name="dom-hora4">
                <?php if(empty($_dom_hora_4)) {/*echo "<span class='exclamation-dom'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>";*/ } ?>
            </div>
        </div>
        <div class="col-md-1 btn-intervalo-remove-dom mar20" style="display: none;">
            <span id='tooltipconf' class='small'>
              <a class='tooltips minus-intervalo-dom'><span ><i class='fa fa-minus exclamation-color'></i></span>
                <span id='tooltipcep' class='texttooltip'>
                    <strong>Remover horário de intervalo</strong>
                    <br>
                  <span class='tooltipatention'><br>
                    Oculte essa opção caso não fecha para almoço e janta.
                  </span>
                </span>
              </a>
            </span>
        </div> 
      </div>
      <div class="col-md-12 col-input line-y"> 
        <div class="entrada col-md-2 mar20">
            <div class="time-day">
                <input type="checkbox" class="check-seg" value="1" name="chk-seg" >
                Segunda-Feira
            </div>
        </div>
        <div class="entrada coluna2 col-md-2 mar20">
            <input type="text" readonly='true' class="seg_hora" placeholder="<?php if(!empty($_seg_hora_1)){echo $_seg_hora_1;}else{echo 'Horário Inicial';} ?>" value="" name="seg-hora1">
            <?php if(empty($_seg_hora_1)) 
                { echo "<span id='tooltipconf' class='small'>
                          <a class='tooltips'><span class='exclamation-seg'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>
                            <span id='tooltipcep' class='texttooltip'>
                                <strong>Inserir horário de início (Segunda-Feira)</strong>
                              <span class='tooltipatention'><br><br>
                                Se caso não houver esse expediênte, não se preocupe, deixa assim mesmo.
                              </span>
                            </span>
                          </a>
                        </span>"; 
                }
            ?>   
        </div>
        <div class="entrada col-md-2 mar20">
            <input type="text" readonly='true' class="seg_hora" placeholder="<?php  if(!empty($_seg_hora_2)){echo $_seg_hora_2;}else{echo 'Horário Final';} ?>" value="" name="seg-hora2">
            <?php if(empty($_seg_hora_2)) 
                { echo "<span id='tooltipconf' class='small'>
                          <a class='tooltips'><span class='exclamation-seg'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>
                            <span id='tooltipcep' class='texttooltip'>
                                <strong>Inserir horário final de expediênte (Segunda-Feira)</strong>
                              <span class='tooltipatention'><br>
                                Se caso não houver esse expediênte, não se preocupe, deixa assim mesmo.
                              </span>
                            </span>
                          </a>
                        </span>"; 
                }
            ?>   
        </div>
        <div class="col-md-1 btn-intervalo-seg mar20">
            <span id='tooltipconf' class='small'>
              <a class='tooltips plus-intervalo-seg'><span ><i class='fa fa-plus exclamation-color'></i></span>
                <span id='tooltipcep' class='texttooltip'>
                    <strong>Inserir horário de intervalo</strong>
                    <br>
                  <span class='tooltipatention'><br>
                    Ignore essa opção caso não fecha para almoço e janta.
                  </span>
                </span>
              </a>
            </span>
        </div>
        <div class="intervalo-seg" style="display: none;">
            <div class="entrada coluna4 col-md-2 mar20">
                <input type="text" readonly='true' class="seg_hora" placeholder="<?php  if(!empty($_seg_hora_3)){echo $_seg_hora_3;}else{echo 'Início intervalo';} ?>" value="" name="seg-hora3">
                <?php if(empty($_seg_hora_3)) {/*echo "<span class='exclamation-seg'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>";*/ } ?>
            </div>
            <div class="entrada coluna5 col-md-2 mar20">
                <input type="text" readonly='true' class="seg_hora" placeholder="<?php  if(!empty($_seg_hora_4)){echo $_seg_hora_4;}else{echo 'Fim intervalo';} ?>" value="" name="seg-hora4">
                <?php if(empty($_seg_hora_4)) {/*echo "<span class='exclamation-seg'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>"; */} ?>
            </div>
        </div>
        <div class="col-md-1 btn-intervalo-remove-seg mar20" style="display: none;">
            <span id='tooltipconf' class='small'>
              <a class='tooltips minus-intervalo-seg'><span ><i class='fa fa-minus exclamation-color'></i></span>
                <span id='tooltipcep' class='texttooltip'>
                    <strong>Remover horário de intervalo</strong>
                    <br>
                  <span class='tooltipatention'><br>
                    Oculte essa opção caso não fecha para almoço e janta.
                  </span>
                </span>
              </a>
            </span>
        </div>
      </div>
      <div class="col-md-12 col-input line-y"> 
        <div class="entrada col-md-2 mar20">
            <div class="time-day"><input type="checkbox" class="check-ter" value="1" name="chk-ter" >
                Terça-Feira
            </div>
        </div>
        <div class="entrada coluna2 col-md-2 mar20">
            <input type="text" readonly='true' class="ter_hora" placeholder="<?php if(!empty($_ter_hora_1)){echo $_ter_hora_1;}else{echo 'Horário Inicial';} ?>" value="" name="ter-hora1">
            <?php if(empty($_ter_hora_1)) 
                { echo "<span id='tooltipconf' class='small'>
                          <a class='tooltips'><span class='exclamation-ter'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>
                            <span id='tooltipcep' class='texttooltip'>
                                <strong>Inserir horário de início (Terça-Feira)</strong>
                              <span class='tooltipatention'><br><br>
                                Se caso não houver esse expediênte, não se preocupe, deixa assim mesmo.
                              </span>
                            </span>
                          </a>
                        </span>"; 
                }
            ?>   
        </div>
        <div class="entrada coluna3 col-md-2 mar20">
            <input type="text" readonly='true' class="ter_hora" placeholder="<?php if(!empty($_ter_hora_2)){echo $_ter_hora_2;}else{echo 'Horário Final';} ?>" value="" name="ter-hora2">
            <?php if(empty($_ter_hora_2)) 
                { echo "<span id='tooltipconf' class='small'>
                          <a class='tooltips'><span class='exclamation-ter'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>
                            <span id='tooltipcep' class='texttooltip'>
                                <strong>Inserir horário final de expediênte</br>(Terça-Feira)</strong>
                              <span class='tooltipatention'><br>
                                Se caso não houver esse expediênte, não se preocupe, deixa assim mesmo.
                              </span>
                            </span>
                          </a>
                        </span>"; 
                }
            ?>
        </div>
        <div class="col-md-1 btn-intervalo-ter mar20">
            <span id='tooltipconf' class='small'>
              <a class='tooltips plus-intervalo-ter'><span ><i class='fa fa-plus exclamation-color'></i></span>
                <span id='tooltipcep' class='texttooltip'>
                    <strong>Inserir horário de intervalo</strong>
                    <br>
                  <span class='tooltipatention'><br>
                    Ignore essa opção caso não fecha para almoço e janta.
                  </span>
                </span>
              </a>
            </span>
        </div>
        <div class="intervalo-ter" style="display: none;">
            <div class="entrada coluna4 col-md-2 mar20">
                <input type="text" readonly='true' class="ter_hora" placeholder="<?php if(!empty($_ter_hora_3)){echo $_ter_hora_3;}else{echo 'Início intervalo';} ?>" value="" name="ter-hora3">
                <?php if(empty($_ter_hora_3)) {/*echo "<span class='exclamation-ter'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>"; */} ?>
            </div>
            <div class="entrada coluna5 col-md-2 mar20">
                <input type="text" readonly='true' class="ter_hora" placeholder="<?php if(!empty($_ter_hora_4)){echo $_ter_hora_4;}else{echo 'Fim intervalo';} ?>" value="" name="ter-hora4">
                <?php if(empty($_ter_hora_4)) {/*echo "<span class='exclamation-ter'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>"; */} ?>
            </div>
        </div>
        <div class="col-md-1 btn-intervalo-remove-ter mar20" style="display: none;">                        
            <span id='tooltipconf' class='small'>
              <a class='tooltips minus-intervalo-ter'><span ><i class='fa fa-minus exclamation-color'></i></span>
                <span id='tooltipcep' class='texttooltip'>
                    <strong>Remover horário de intervalo</strong>
                    <br>
                  <span class='tooltipatention'><br>
                    Oculte essa opção caso não fecha para almoço e janta.
                  </span>
                </span>
              </a>
            </span>
        </div> 
      </div>                
      <div class="col-md-12 col-input line-y"> 
        <div class="entrada col-md-2 mar20">
            <div class="time-day"><input type="checkbox" class="check-qua" value="1" name="chk-qua" >                            
                Quarta-Feira
            </div>
        </div>
        <div class="entrada coluna2 col-md-2 mar20">
            <input type="text" readonly='true' class="qua_hora" placeholder="<?php if(!empty($_qua_hora_1)){echo $_qua_hora_1;}else{echo 'Horário Inicial';} ?>" value="" name="qua-hora1">
            <?php if(empty($_qua_hora_1)) 
                { echo "<span id='tooltipconf' class='small'>
                          <a class='tooltips'><span class='exclamation-qua'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>
                            <span id='tooltipcep' class='texttooltip'>
                                <strong>Inserir horário de início</br> (Quarta-Feira)</strong>
                              <span class='tooltipatention'><br>
                                Se caso não houver esse expediênte, não se preocupe, deixa assim mesmo.
                              </span>
                            </span>
                          </a>
                        </span>"; 
                }
            ?>   
        </div>
        <div class="entrada coluna3 col-md-2 mar20">
            <input type="text" readonly='true' class="qua_hora" placeholder="<?php if(!empty($_qua_hora_2)){echo $_qua_hora_2;}else{echo 'Horário Final';} ?>" value="" name="qua-hora2">
            <?php if(empty($_qua_hora_2)) 
                { echo "<span id='tooltipconf' class='small'>
                          <a class='tooltips'><span class='exclamation-qua'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>
                            <span id='tooltipcep' class='texttooltip'>
                                <strong>Inserir horário final de expediênte</br> (Quarta-Feira)</strong>
                              <span class='tooltipatention'><br>
                                Se caso não houver esse expediênte, não se preocupe, deixa assim mesmo.
                              </span>
                            </span>
                          </a>
                        </span>"; 
                }
            ?>   
        </div>
        <div class="col-md-1 btn-intervalo-qua mar20">
            <span id='tooltipconf' class='small'>
              <a class='tooltips plus-intervalo-qua'><span ><i class='fa fa-plus exclamation-color'></i></span>
                <span id='tooltipcep' class='texttooltip'>
                    <strong>Inserir horário de intervalo</strong>
                    <br>
                  <span class='tooltipatention'><br>
                    Ignore essa opção caso não fecha para almoço e janta.
                  </span>
                </span>
              </a>
            </span>
        </div>
        <div class="intervalo-qua" style="display: none;">
            <div class="entrada coluna4 col-md-2 mar20">
                <input type="text" readonly='true' class="qua_hora" placeholder="<?php if(!empty($_qua_hora_3)){echo $_qua_hora_3;}else{echo 'Início intervalo';} ?>" value="" name="qua-hora3">
                <?php if(empty($_qua_hora_3)) {/*echo "<span class='exclamation-qua'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>"; */} ?>
            </div>

            <div class="entrada coluna5 col-md-2 mar20">
                <input type="text" readonly='true' class="qua_hora" placeholder="<?php if(!empty($_qua_hora_4)){echo $_qua_hora_4;}else{echo 'Fim intervalo';} ?>" value="" name="qua-hora4">
                <?php if(empty($_qua_hora_4)) {/*echo "<span class='exclamation-qua'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>";*/ } ?>
            </div>
        </div>    
        <div class="col-md-1 btn-intervalo-remove-qua mar20" style="display: none;">
            <span id='tooltipconf' class='small'>
              <a class='tooltips minus-intervalo-qua'><span ><i class='fa fa-minus exclamation-color'></i></span>
                <span id='tooltipcep' class='texttooltip'>
                    <strong>Remover horário de intervalo</strong>
                    <br>
                  <span class='tooltipatention'><br>
                    Oculte essa opção caso não fecha para almoço e janta.
                  </span>
                </span>
              </a>
            </span>
        </div>
      </div>
      <div class="col-md-12 col-input line-y"> 
        <div class="entrada col-md-2 mar20">
            <div class="time-day"><input type="checkbox" class="check-qui" value="1" name="chk-qui" >                            
                Quinta-Feira
            </div>
        </div>
        <div class="entrada coluna2 col-md-2 mar20">
            <input type="text" readonly='true' class="qui_hora" placeholder="<?php if(!empty($_qui_hora_1)){echo $_qui_hora_1;}else{echo 'Horário Inicial';} ?>" value="" name="qui-hora1">
            <?php if(empty($_qui_hora_1)) 
                { echo "<span id='tooltipconf' class='small'>
                          <a class='tooltips'><span class='exclamation-qui'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>
                            <span id='tooltipcep' class='texttooltip'>
                                <strong>Inserir horário de início</br> (Quinta-Feira)</strong>
                              <span class='tooltipatention'><br>
                                Se caso não houver esse expediênte, não se preocupe, deixa assim mesmo.
                              </span>
                            </span>
                          </a>
                        </span>"; 
                }
            ?>   
        </div>
        <div class="entrada coluna3 col-md-2 mar20">
            <input type="text" readonly='true' class="qui_hora" placeholder="<?php if(!empty($_qui_hora_2)){echo $_qui_hora_2;}else{echo 'Horário Final';} ?>" value="" name="qui-hora2">
            <?php if(empty($_qui_hora_2)) 
                { echo "<span id='tooltipconf' class='small'>
                          <a class='tooltips'><span class='exclamation-qui'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>
                            <span id='tooltipcep' class='texttooltip'>
                                <strong>Inserir horário final de expediênte (Quinta-Feira)</strong>
                              <span class='tooltipatention'><br>
                                Se caso não houver esse expediênte, não se preocupe, deixa assim mesmo.
                              </span>
                            </span>
                          </a>
                        </span>"; 
                }
            ?>
        </div>
        <div class="col-md-1 btn-intervalo-qui mar20">
            <span id='tooltipconf' class='small'>
              <a class='tooltips plus-intervalo-qui'><span ><i class='fa fa-plus exclamation-color'></i></span>
                <span id='tooltipcep' class='texttooltip'>
                    <strong>Inserir horário de intervalo</strong>
                    <br>
                  <span class='tooltipatention'><br>
                    Ignore essa opção caso não fecha para almoço e janta.
                  </span>
                </span>
              </a>
            </span>
        </div>
        <div class="intervalo-qui" style="display: none;">
            <div class="entrada coluna4 col-md-2 mar20">
                <input type="text" readonly='true' class="qui_hora" placeholder="<?php if(!empty($_qui_hora_3)){echo $_qui_hora_3;}else{echo 'Início intervalo';} ?>" value="" name="qui-hora3">
                <?php if(empty($_qui_hora_3)) {/*echo "<span class='exclamation-qui'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>";*/ } ?>
            </div>
            <div class="entrada coluna5 col-md-2 mar20">
                <input type="text" readonly='true' class="qui_hora" placeholder="<?php if(!empty($_qui_hora_4)){echo $_qui_hora_4;}else{echo 'Fim intervalo';} ?>" value="" name="qui-hora4">
                <?php if(empty($_qui_hora_4)) {/*echo "<span class='exclamation-qui'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>"; */} ?>
            </div>
        </div>
        <div class="col-md-1 btn-intervalo-remove-qui mar20" style="display: none;">                        
            <span id='tooltipconf' class='small'>
              <a class='tooltips minus-intervalo-qui'><span ><i class='fa fa-minus exclamation-color'></i></span>
                <span id='tooltipcep' class='texttooltip'>
                    <strong>Remover horário de intervalo</strong>
                    <br>
                  <span class='tooltipatention'><br>
                    Oculte essa opção caso não fecha para almoço e janta.
                  </span>
                </span>
              </a>
            </span>
        </div> 
      </div>
      <div class="col-md-12 col-input line-y"> 
        <div class="entrada coluna1 col-md-2 mar20">
            <div class="time-day"><input type="checkbox" class="check-sex" value="1" name="chk-sex" >
                Sexta-Feira
            </div>
        </div>
        <div class="entrada coluna2 col-md-2 mar20">
            <input type="text" readonly='true' class="sex_hora" placeholder="<?php if(!empty($_sex_hora_1)){echo $_sex_hora_1;}else{echo 'Horário Inicial';} ?>" value="" name="sex-hora1">
            <?php if(empty($_sex_hora_1)) 
                { echo "<span id='tooltipconf' class='small'>
                          <a class='tooltips'><span class='exclamation-sex'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>
                            <span id='tooltipcep' class='texttooltip'>
                                <strong>Inserir horário de início (Sexta-Feira)</strong>
                              <span class='tooltipatention'><br><br>
                                Se caso não houver esse expediênte, não se preocupe, deixa assim mesmo.
                              </span>
                            </span>
                          </a>
                        </span>"; 
                }
            ?>
        </div>
        <div class="entrada coluna3 col-md-2 mar20">
            <input type="text" readonly='true' class="sex_hora" placeholder="<?php if(!empty($_sex_hora_2)){echo $_sex_hora_2;}else{echo 'Horário Final';} ?>" value="" name="sex-hora2">
            <?php if(empty($_sex_hora_2)) 
                { echo "<span id='tooltipconf' class='small'>
                          <a class='tooltips'><span class='exclamation-sex'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>
                            <span id='tooltipcep' class='texttooltip'>
                                <strong>Inserir horário final de expediênte</br> (Sexta-Feira)</strong>
                              <span class='tooltipatention'><br>
                                Se caso não houver esse expediênte, não se preocupe, deixa assim mesmo.
                              </span>
                            </span>
                          </a>
                        </span>"; 
                }
            ?>   
        </div>
        <div class="col-md-1 btn-intervalo-sex mar20">
            <span id='tooltipconf' class='small'>
              <a class='tooltips plus-intervalo-sex'><span ><i class='fa fa-plus exclamation-color'></i></span>
                <span id='tooltipcep' class='texttooltip'>
                    <strong>Inserir horário de intervalo</strong>
                    <br>
                  <span class='tooltipatention'><br>
                    Ignore essa opção caso não fecha para almoço e janta.
                  </span>
                </span>
              </a>
            </span>
        </div>
        <div class="intervalo-sex" style="display: none;">
            <div class="entrada coluna4 col-md-2 mar20">
                <input type="text" readonly='true' class="sex_hora" placeholder="<?php if(!empty($_sex_hora_3)){echo $_sex_hora_3;}else{echo 'Início intervalo';} ?>" value="" name="sex-hora3">
                <?php if(empty($_sex_hora_3)) {/*echo "<span class='exclamation-sex'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>"; */} ?>
            </div>
            <div class="entrada coluna5 col-md-2 mar20">
                <input type="text" readonly='true' class="sex_hora" placeholder="<?php if(!empty($_sex_hora_4)){echo $_sex_hora_4;}else{echo 'Fim intervalo';} ?>" value="" name="sex-hora4">
                <?php if(empty($_sex_hora_4)) {/*echo "<span class='exclamation-sex'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>";*/ } ?>
            </div>
        </div>
        <div class="col-md-1 btn-intervalo-remove-sex mar20" style="display: none;">                        
            <span id='tooltipconf' class='small'>
              <a class='tooltips minus-intervalo-sex'><span ><i class='fa fa-minus exclamation-color'></i></span>
                <span id='tooltipcep' class='texttooltip'>
                    <strong>Remover horário de intervalo</strong>
                    <br>
                  <span class='tooltipatention'><br>
                    Oculte essa opção caso não fecha para almoço e janta.
                  </span>
                </span>
              </a>
            </span>
        </div>
      </div>
      <div class="col-md-12 col-input line-y"> 
        <div class="entrada coluna1 col-md-2 mar20">
            <div class="time-day"><input type="checkbox" class="check-sab" value="1" name="chk-sab">                           
                Sábado
            </div>
        </div>
        <div class="entrada coluna2 col-md-2 mar20">
            <input type="text" readonly='true' class="sab_hora" placeholder="<?php if(!empty($_sab_hora_1)){echo $_sab_hora_1;}else{echo 'Horário Inicial';} ?>" value="" name="sab-hora1">
            <?php if(empty($_sab_hora_1)) 
                { echo "<span id='tooltipconf' class='small'>
                          <a class='tooltips'><span class='exclamation-sab'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>
                            <span id='tooltipcep' class='texttooltip'>
                                <strong>Inserir horário de início (Sábado)</strong>
                              <span class='tooltipatention'><br><br>
                                Se caso não houver esse expediênte, não se preocupe, deixa assim mesmo.
                              </span>
                            </span>
                          </a>
                        </span>"; 
                }
            ?>   
        </div>
        <div class="entrada coluna3 col-md-2 mar20">
            <input type="text" readonly='true' class="sab_hora" placeholder="<?php if(!empty($_sab_hora_2)){echo $_sab_hora_2;}else{echo 'Horário Final';} ?>" value="" name="sab-hora2">
            <?php if(empty($_sab_hora_2)) 
                { echo "<span id='tooltipconf' class='small'>
                          <a class='tooltips'><span class='exclamation-sab'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>
                            <span id='tooltipcep' class='texttooltip'>
                                <strong>Inserir horário final de expediênte </br>(Sábado)</strong>
                              <span class='tooltipatention'><br>
                                Se caso não houver esse expediênte, não se preocupe, deixa assim mesmo.
                              </span>
                            </span>
                          </a>
                        </span>"; 
                }
            ?>   
        </div>
        <div class="col-md-1 btn-intervalo-sab mar20">
            <span id='tooltipconf' class='small'>
              <a class='tooltips plus-intervalo-sab'><span ><i class='fa fa-plus exclamation-color'></i></span>
                <span id='tooltipcep' class='texttooltip'>
                    <strong>Inserir horário de intervalo</strong>
                    <br>
                  <span class='tooltipatention'><br>
                    Ignore essa opção caso não fecha para almoço e janta.
                  </span>
                </span>
              </a>
            </span>
        </div>
        <div class="intervalo-sab" style="display: none;">
            <div class="entrada coluna4 col-md-2 mar20">
                <input type="text" readonly='true' class="sab_hora" placeholder="<?php if(!empty($_sab_hora_3)){echo $_sab_hora_3;}else{echo 'Início intervalo';} ?>" value="" name="sab-hora3">
                <?php if(empty($_sab_hora_3)) {/*echo "<span class='exclamation-sab'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>"; */} ?>
            </div>
            <div class="entrada coluna col-md-2 mar20">
                <input type="text" readonly='true' class="sab_hora" placeholder="<?php if(!empty($_sab_hora_4)){echo $_sab_hora_4;}else{echo 'Fim intervalo';} ?>" value="" name="sab-hora4">
                <?php if(empty($_sab_hora_4)) {/*echo "<span class='exclamation-sab'><i class='fa fa-exclamation-triangle exclamation-color'></i></span>"; */} ?>
            </div>
        </div>
        <div class="col-md-1 btn-intervalo-remove-sab mar20" style="display: none;">                        
            <span id='tooltipconf' class='small'>
              <a class='tooltips minus-intervalo-sab'><span ><i class='fa fa-minus exclamation-color'></i></span>
                <span id='tooltipcep' class='texttooltip'>
                    <strong>Remover horário de intervalo</strong>
                    <br>
                  <span class='tooltipatention'><br>
                    Oculte essa opção caso não fecha para almoço e janta.
                  </span>
                </span>
              </a>
            </span>
        </div>
      </div>      
    </div>   
    <div class="fluid btn-submit-horarios">                 
      <button type="submit"  class=" btn green"  value="salvar" name="salvar"><i class="fa fa-save"></i> Salvar Horários </button>              
    </div>      
  </form>
</div>