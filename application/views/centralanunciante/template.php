<?php
$user_data = $this->session->userdata('ss_user');
?>
<!DOCTYPE html>
<html lang="pt-br" class="no-js">
    <head>
        <meta charset="utf-8"/>
        <title>Vitrine Virtual | Central de Anuncintes - <?php echo $template['title']; ?></title>
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
        <meta name="MobileOptimized" content="320">
        <meta content="Genilson de Oliveira Silva WhatsApp (12) 98303-0650" name="author"/>
        <meta name="robots" content="noindex, nofollow">
        <?php include 'includes/style.php'; ?> 
        <?php echo $template['css']; ?>
    </head>
    <body class="page-header-fixed">
        <?php include 'includes/header.php'; ?> 
        <div class="page-container">
            <?php include 'includes/sidebar-menu.php'; ?> 
            <div class="page-content-wrapper">
                <div class="page-content">
                    <div class="row">
                        <div class="col-md-12">
                            <h3 id="topscroll" class="page-title">Vitrine Virtual | Central Anunciantes</h3>
                            <ul class="page-breadcrumb breadcrumb">                                
                                <li>
                                    <i class="fa fa-home"></i>
                                    <a href="<?php echo base_url(); ?>">Início</a>
                                    <i class="fa fa-angle-right"></i>
                                    <?php echo $template['title']; ?>
                                </li>        
                            </ul>
                        </div>
                    </div>                    
                    <?php // echo validation_errors('<div class="alert alert-error">', '</div>'); ?>
                    <?php // echo message($template['error'], '<div class="alert alert-error">', '</div>'); ?>
                    <?php echo $template['body']; ?>
                </div>
            </div>
        </div>
        <?php include 'includes/footer.php'; ?>
        <div class="modal"></div>
        <?php include 'includes/javascript.php'; ?>
        <?php echo $template['javascript']; ?>
    </body>
</html>