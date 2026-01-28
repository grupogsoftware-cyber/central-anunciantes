<?php include 'modulos/ajuda/videos.php'; ?>
<div class="portlet">
    <div class="portlet-body">
        <h2 class="form-section">
            <i class="fa fa-reorder"></i> Enriqueça sua vitrine com vídeos
        </h2>
        <p>
            Coloque até 3 vídeos do You Tube em sua vitrine referentes ao seu negócio, 
            o ramo de atuação, produtos que oferece e muito mais.
        </p>        
    </div>
</div>
</br>
</br>
</br>
<?php if (is_array($videos)): ?>
    <?php foreach ($videos as $video): ?>        
        <div class="col-md-3 col-sm-6 video-container">
            <input type="hidden" name="video_id" value="<?php echo $video['id']; ?>" />
            <iframe class="youtube-player" type="text/html" width="100%" height="300" src="<?php echo "http://www.youtube.com/embed/" . youtube_video_code($video['url']); ?>" allowfullscreen frameborder="0">
            </iframe>
            <button class="btn btn-lg red btn-delete btn-block" id="remover-video" style="margin-top: -5px;">
                Remover
                <i class="fa fa-trash-o"></i>
            </button>
            <div class="popover confirmation fade top in" id="del_video" style="top: 220px; left: 88px; width:250px; display: none;">
                <div class="arrow" style="left: 63%;"></div>
                <h3 class="popover-title">  <i class="glyphicon glyphicon-trash"></i> Remover Video?</h3>
                 <div class="popover-content text-center">
                     <div class="btn-group">
                         <a class="btn btn-xs btn-success" data-apply="confirmation">
                         <i class="glyphicon glyphicon-ok"></i>  Remover</a>
                         <a class="btn btn-xs btn-danger" id="btn-cancel" >
                         <i class="glyphicon glyphicon-remove"></i> Cancelar</a>
                     </div>
                 </div>
             </div>

        </div>
    <?php endforeach; ?>
<?php endif; ?>       
<div class="col-md-3 col-sm-6 add-video-container" href="#modal-add-video" data-toggle="modal">                
    <div class="upload-video-icon upload-video" id="upload-move">
        <i class="icon-video-add"></i>
    </div>
</div>
<div id="modal-add-video" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?php echo base_url('videos'); ?>" method="post" class="form-horizontal" id="form-video" >
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                    <h4 class="modal-title">Adicionar novo video</h4>
                </div>
                <div class="modal-body">
                    <div class="scroller" style="height:150px;" data-always-visible="1" data-rail-visible1="1">
                        <div class="row">
                            <div class="form-group">
                                <label class="col-md-3 control-label">
                                    Url
                                </label>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" placeholder="URL" id="video_url" name='video_url'>
                                    <span class="help-block">
                                        Coloque o endereço de acesso ao vídeo 
                                        no You Tube. Esse endereço é no formato
                                        http://www.youtube.com/watch?v=xxxxxxxxxxx, 
                                        onde xxxxxxxxxxx é o código exclusivo 
                                        que identifica o vídeo.
                                    </span>
                                </div>
                            </div>     
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" data-dismiss="modal" class="btn red default">
                        <i class="fa fa-times"></i>
                        Fechar
                    </button>
                    <button type="submit" class="btn green btn-submit">
                        <i class="fa fa-save"></i>
                        Salvar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>