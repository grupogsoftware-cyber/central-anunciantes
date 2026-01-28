INSERT anunciante (id, tipo_anunciante_id, cidade_id, usuario, endereco, bairro, numero, cep, ativo, data_criacao)
VALUES (1, 1, 9267, 'onurbcd', 'Rua Cônego José Bento', 'Centro', '477', '12308-530', 1, UNIX_TIMESTAMP());

INSERT pessoa_fisica (id, anunciante_id, nome, cpf, data_nascimento, nome_exibicao, data_criacao)
VALUES (1, 1, 'Bruno Miguel Leite Velho da Costa Domingues', 23610237848, UNIX_TIMESTAMP(STR_TO_DATE('1982-06-06', '%Y-%m-%d')), 'Bruno Domingues', UNIX_TIMESTAMP());

INSERT codigo (id, s218_id, codigo, data_criacao, data_expiracao)
VALUES (1, 1, '01234567890123456789012345678901', UNIX_TIMESTAMP(), UNIX_TIMESTAMP(DATE_ADD(NOW(), INTERVAL 1 YEAR)));

INSERT vitrine (id, codigo_id, anunciante_id, categoria_id, cidade_id, tipo_vitrine_id, logotipo, uri, endereco, bairro, numero, cep, publicado, ativo, adulto, revisado, data_publicacao, data_criacao)
VALUES (1, 1, 1, 16, 9267, 1, 'logotipo', 'uri', 'Rua Cônego José Bento', 'Centro', '477', '12308-530', 1, 1, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

INSERT foto (id, vitrine_id, imagem, ordem, data_criacao)
VALUES (6, 1, 'foto_6', 4, UNIX_TIMESTAMP());

INSERT foto (id, vitrine_id, imagem, ordem, data_criacao)
VALUES (7, 1, 'foto_7', 5, UNIX_TIMESTAMP());

INSERT foto (id, vitrine_id, imagem, ordem, data_criacao)
VALUES (8, 1, 'foto_8', 6, UNIX_TIMESTAMP());

INSERT foto (id, vitrine_id, imagem, ordem, data_criacao)
VALUES (9, 1, 'foto_9', 7, UNIX_TIMESTAMP());

INSERT foto (id, vitrine_id, imagem, ordem, data_criacao)
VALUES (10, 1, 'foto_10', 8, UNIX_TIMESTAMP());
