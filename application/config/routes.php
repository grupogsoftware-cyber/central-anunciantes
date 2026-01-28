<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
| -------------------------------------------------------------------------
| ADMINISTRAÇÃO VITRINE
| -------------------------------------------------------------------------
|
*/
$route['central/(:any)'] = 'anunciante/admin_0_central/$1';
$route['central'] = 'anunciante/admin_0_central';

/*DADOS INICIAIS*/
$route['dados-iniciais'] = 'anunciante/admin_1_dados_iniciais';
$route['subcategorias'] = 'anunciante/admin_1_dados_iniciais/subcategorias';


/*HORARIO DE FUNCIONAMENTO*/
$route['horario-funcionamento'] = 'anunciante/admin_2_horario_funcionamento';

/*LOGOTIPO*/
$route['logotipo'] = 'anunciante/admin_3_logotipo';
$route['adicionar-logotipo'] = 'anunciante/admin_3_logotipo/adicionar_logotipo';
$route['remover-logotipo'] = 'anunciante/admin_3_logotipo/remover_logotipo';
$route['get-logotipo'] = 'anunciante/admin_3_logotipo/logotipo';

/*IMAGEM DE CAPA*/
$route['imagem-de-capa'] = 'anunciante/admin_4_imagem_capa';
$route['adicionar-imagem-capa'] = 'anunciante/admin_4_imagem_capa/adicionar_imgcapa';
$route['remover-imagem-capa'] = 'anunciante/admin_4_imagem_capa/remover_imagem_capa';
$route['get-imagem-capa'] = 'anunciante/admin_4_imagem_capa/imagem_capa';

/*CONTATOS*/
$route['contatos'] = 'anunciante/admin_5_contatos/contatos';
$route['contatos/(:any)'] = 'anunciante/admin_5_contatos/contatos/$1';
$route['contatos-lista'] = 'anunciante/admin_5_contatos/contatos_lista';

/*GALERIA DE IMAGENS*/
$route['galeria-de-fotos'] = 'anunciante/admin_6_galeria_fotos';
$route['get-galeria-de-fotos'] = 'anunciante/admin_6_galeria_fotos/fotos';
$route['adicionar-galeria-de-fotos'] = 'anunciante/admin_6_galeria_fotos/adicionar_foto';
$route['alterar-ordem-galeria-fotos'] = 'anunciante/admin_6_galeria_fotos/alterar_ordem_foto';
$route['remover-galeria-de-fotos'] = 'anunciante/admin_6_galeria_fotos/remover_foto';
$route['informacoes-galeria-de-fotos'] = 'anunciante/admin_6_galeria_fotos/informacoes_foto';
$route['tags-excluir-galeria-de-fotos'] = 'anunciante/admin_6_galeria_fotos/excluir_tag';
$route['salvar-informacoes-galeria-de-fotos'] = 'anunciante/admin_6_galeria_fotos/salvar_informacoes_foto';

/*FORMA DE PAGAMENTO*/
$route['forma-de-pagamento'] = 'anunciante/admin_7_forma_pagamento';

/*PARCEIROS*/
$route['parceiros'] = 'anunciante/admin_8_parceiros';
$route['adicionar-parceiros'] = 'anunciante/admin_8_parceiros/adicionar_parceiro';
$route['remover-parceiros'] = 'anunciante/admin_8_parceiros/remover_parceiro';
$route['get-parceiros'] = 'anunciante/admin_8_parceiros/parceiros';

/*VIDEOS*/
$route['videos'] = 'anunciante/admin_9_videos/videos';
$route['videos/(:any)'] = 'anunciante/admin_9_videos/videos/$1';

/*
| -------------------------------------------------------------------------
| PAINEL ADMINISTRATIVO
| -------------------------------------------------------------------------
|
*/
/*PREVIEW*/
$route['preview'] = 'anunciante/painel_preview';
/*PUBLICAR*/
$route['publicar'] = 'anunciante/painel_publicar';

/*
| -------------------------------------------------------------------------
| PAINEL CONTA
| -------------------------------------------------------------------------
|
*/
/*CONTA CONTATO*/
$route['conta-contato'] = 'anunciante/conta_contato/contato_conta';
$route['conta-contato/(:any)'] = 'anunciante/conta_contato/contato_conta/$1';
$route['conta-contato-lista'] = 'anunciante/conta_contato/contato_conta_lista';

/*CONTA INFORMAÇÕES*/
$route['conta-informacoes'] = 'anunciante/conta_informacoes';

/*CONTA ALTERAR SENHA*/
$route['conta-alterar-senha'] = 'anunciante/conta_senha/alterar_senha';


$route['login-anunciante'] = 'auth/login';
$route['logout'] = 'auth/logout';




/*
| -------------------------------------------------------------------------
| Anunciante
| -------------------------------------------------------------------------
| 
|

*/
//$route['ajax/(:any)'] = 'ajax/$1';
//$route['ajax'] = 'ajax';
//$route['auth/(:any)'] = 'auth/$1';
//$route['auth'] = 'auth';
//$route['cep/(:any)'] = 'cep/$1';
$route['cep'] = 'cep';
//$route['restful/(:any)'] = 'restful/$1';

//$route['distribuidor/(:any)'] = 'distribuidor/distribuidor/$1';
//$route['distribuidor'] = 'distribuidor/distribuidor';

//$route['teste/(:any)'] = 'teste/$1';
//$route['teste'] = 'teste';


$route['404_override'] = '';

$route['default_controller'] = "anunciante/admin_0_central";

/* End of file routes.php */
/* Location: ./application/config/routes.php */