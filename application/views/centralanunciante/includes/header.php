<div class="header navbar navbar-inverse navbar-fixed-top ">
    <div class="header-inner">
        <a class="navbar-brand" href="<?php echo base_url(); ?>">
        <span id="logocentrals">Made4u</span>
        </a>
        <div class="sidebar-toggler hidden-phone"></div>
        <a href="javascript:;" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
            <img src="<?php echo base_url('assets/central/img/menu-toggler.png'); ?>" alt=""/>
        </a>
        <ul class="nav navbar-nav pull-right">                                        
            <li class="dropdown user">
                <a class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                    <span class="username hidden-480">
                        <?php echo $user_data['nome'] ?>
                    </span>
                </a>
            </li>
        </ul>
    </div>
</div>
<div class="clearfix">
</div>