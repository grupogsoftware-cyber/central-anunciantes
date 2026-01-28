<div class="form-box" id="login-box">
    <div class="header">Acessar Central Administrativa</div>
    <form action="<?php echo base_url('auth/login'); ?>" method="post">
        <div class="body bg-gray">
            <div class="form-group">
                <input type="text" name="usuario" class="form-control" placeholder="Usuário"/>
            </div>
            <div class="form-group">
                <input type="password" name="senha" class="form-control" placeholder="Senha"/>
            </div>          
            <div class="form-group">
                <input type="checkbox" name="remember_me"/> Lembrar Senha
            </div>
        </div>
        <div class="footer">                                                               
            <button type="submit" class="btn bg-olive btn-block">Acessar</button>  
            
            <p><a href="#">Esqueci minhas credenciais</a></p>
            
            <a href="#" class="text-center">Contratar Vitrine</a>
        </div>
    </form>
    <div class="margin text-center">
        <span>Siga-nos nas redes sociais</span>
        <br/>
        <button class="btn bg-light-blue btn-circle"><i class="fa fa-facebook"></i></button>
        <button class="btn bg-aqua btn-circle"><i class="fa fa-twitter"></i></button>
        <button class="btn bg-red btn-circle"><i class="fa fa-google-plus"></i></button>
    </div>
</div>