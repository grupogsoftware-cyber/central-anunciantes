<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

$config = array(
    'auth/codigo' => array(
        array(
            'field' => 'codigo',
            'label' => 'código',
            'rules' => 'required|exact_length[23]|unique_code'
        )
    ),
    'cadastro_pessoa_fisica' => array(
        array(
            'field' => 'tipo',
            'label' => 'Tipo',
            'rules' => 'required'
        ),
        array(
            'field' => 'nome',
            'label' => 'Nome',
            'rules' => 'required|max_lenght[200]'
        ),
        array(
            'field' => 'nome_exibicao',
            'label' => 'Nome de exibição',
            'rules' => 'required|max_lenght[200]'
        ),
        array(
            'field' => 'dtnasc',
            'label' => 'Data de Nascimento',
            'rules' => 'required|exact_length[10]'
        ),
        array(
            'field' => 'cpf',
            'label' => 'CPF',
            'rules' => 'required|exact_length[14]'
        ),
        array(
            'field' => 'usuario',
            'label' => 'Usuário',
            'rules' => 'required|max_lenght[40]'
        ),
        array(
            'field' => 'senha',
            'label' => 'Senha',
            'rules' => 'required|min_length[4]|max_lenght[32]'
        ),
        array(
            'field' => 'contato_telefone',
            'label' => 'Telefone',
            'rules' => 'required|exact_length[14]'
        ),
        array(
            'field' => 'contato_celular',
            'label' => 'Celular',
            'rules' => 'required|min_length[14]|max_lenght[15]'
        ),
        array(
            'field' => 'contato_email',
            'label' => 'Email',
            'rules' => 'required|valid_email|max_lenght[256]'
        )
    ),
    'cadastro_pessoa_juridica' => array(
        array(
            'field' => 'tipo',
            'label' => 'Tipo',
            'rules' => 'required'
        ),
        array(
            'field' => 'razao_social',
            'label' => 'Razão Social',
            'rules' => 'required|max_lenght[200]'
        ),
        array(
            'field' => 'nome_fantasia',
            'label' => 'Nome Fantasia',
            'rules' => 'required|max_lenght[200]'
        ),
        array(
            'field' => 'cnpj',
            'label' => 'CNPJ',
            'rules' => 'required|exact_length[18]'
        ),
        array(
            'field' => 'usuario',
            'label' => 'Usuário',
            'rules' => 'required|max_lenght[40]'
        ),
        array(
            'field' => 'senha',
            'label' => 'Senha',
            'rules' => 'required|min_length[4]'
        ),
        array(
            'field' => 'contato_nome',
            'label' => 'Nome',
            'rules' => 'required|max_lenght[200]'
        ),
        array(
            'field' => 'contato_telefone',
            'label' => 'Telefone',
            'rules' => 'required|exact_length[14]'
        ),
        array(
            'field' => 'contato_celular',
            'label' => 'Celular',
            'rules' => 'required|min_length[14]|max_lenght[15]'
        ),
        array(
            'field' => 'contato_email',
            'label' => 'Email',
            'rules' => 'required|valid_email|max_lenght[45]'
        )
    ),
    'auth/login' => array(
        array(
            'field' => 'usuario',
            'label' => 'Usuário',
            'rules' => 'required|max_lenght[40]'
        ),
        array(
            'field' => 'senha',
            'label' => 'Senha',
            'rules' => 'required|min_length[4]|max_lenght[32]'
        )
    ),
    'informacao_vitrine' => array(
        array(
            'field' => 'categoria',
            'label' => 'Categoria',
            'rules' => 'required'
        ),
        array(
            'field' => 'cep',
            'label' => 'CEP',
            'rules' => 'required|exact_length[9]'
        ),
        array(
            'field' => 'numero',
            'label' => 'Número',
            'rules' => 'required|max_lenght[30]'
        ),
        array(
            'field' => 'complemento',
            'label' => 'Complemento',
            'rules' => 'max_lenght[200]'
        ),
        array(
            'field' => 'adulto',
            'label' => 'Adulto',
            'rules' => ''
        ),
        array(
            'field' => 'exibir_endereco',
            'label' => 'Exibir Endereço',
            'rules' => ''
        ),
        array(
            'field' => 'descricao',
            'label' => 'Descrição',
            'rules' => 'max_length[300]'
        )
    ),
    'informacao_anunciante' => array(
        
        array(
            'field' => 'cep',
            'label' => 'CEP',
            'rules' => 'required|exact_length[9]'
        ),
        array(
            'field' => 'numero',
            'label' => 'Número',
            'rules' => 'required|max_lenght[30]'
        ),
        array(
            'field' => 'complemento',
            'label' => 'Complemento',
            'rules' => 'max_lenght[200]'
        )
        
    ),
    'informacao_contato' => array(
        array(
            'field' => 'valor',
            'label' => 'Valor',
            'rules' => 'required|min_length[5]'
        ),
    ),
    'usuario/senha' => array(
        array(
            'field' => 'senha_atual',
            'label' => 'Senha Atual',
            'rules' => 'required|min_length[4]'
        ),
        array(
            'field' => 'senha_nova',
            'label' => 'Nova Senha',
            'rules' => 'required|min_length[4]'
        ),
        array(
            'field' => 'resenha_nova',
            'label' => 'Confirmar Nova Senha',
            'rules' => 'required|matches[senha_nova]|min_length[4]|max_lenght[32]'
        )
    ),
    'usuario/informacoes' => array(
        array(
            'field' => 'cep',
            'label' => 'CEP',
            'rules' => 'required|exact_length[9]'
        ),
        array(
            'field' => 'numero',
            'label' => 'Número',
            'rules' => 'required|max_lenght[30]'
        ),
        array(
            'field' => 'complemento',
            'label' => 'Complemento',
            'rules' => 'max_lenght[200]'
        )
    )
);
