<?php include 'modulos/ajuda/parceiro.php'; ?>
<div class="portlet">
    <div class="portlet-body">
        <h2 class="form-section">
            <i class="fa fa-reorder"></i> Apresente seus parceiros de negócio
        </h2>
        <p>
            Coloque até 5 parceiros de negócio ou marcas que comercializa em seu 
            negócio que serão exibidas em sua vitrine. É uma excelente forma de divulgar 
            os seus principais parceiros de negócio e informar a seus clientes com 
            quais marcas trabalha.  
        </p>        
    </div>
</div>
</br>
</br>
</br>
<div id="parceiros">
    <div class='container partners' id='sortable'>
        <div class='upload upload-video' style="font-size: 8em;" >
        <input type='text' name='contador' id='contador' readonly="true" value="Até 24 imagens" />
            <i class="icon-image-add"></i>
        </div>
    </div>
    <div style="display: none;">
        <form action='<?php echo base_url('adicionar-parceiros'); ?>' method='post' enctype='multipart/form-data' id='form-parceiros'>
            <input type='file' name='file[]' id='file-upload' multiple/>
        </form>
    </div>
</div>