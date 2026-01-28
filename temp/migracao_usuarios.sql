-- Verificar quais os distribuidores do SA que vieram do S218, e não existem no S218
/*SELECT *
FROM octum_supera_teste.distribuidor d
    LEFT JOIN s218.`user` u ON REPLACE(d.usuario, '-s218', '') = u.`user`
WHERE d.usuario LIKE '%-s218'
    AND u.id IS NOT NULL;*/

-- Verificar se existem distribuidores com o campo usuario igual
/*SELECT usuario, COUNT(*)
FROM octum_supera_teste.distribuidor
GROUP BY usuario
HAVING COUNT(*) > 1;*/

-- Inserir no SA os distribuidores do S218 que ainda não lá estejam criados
/*INSERT octum_supera_teste.distribuidor (nome, usuario, senha, cpf, data_nascimento, s218_id, endereco, bairro, numero, complemento, cep, ativo, data_criacao, data_ativacao)
SELECT u.nome, u.user, u.pass, REPLACE(REPLACE(u.cpf, '.', ''), '-', ''), u.data_nasc, u.id, u.endereco, u.bairro, u.num, u.compl, d.cep,
    CASE WHEN u.status = 'on' THEN 1 ELSE 0 END, UNIX_TIMESTAMP(), CASE WHEN u.status = 'on' THEN UNIX_TIMESTAMP() ELSE NULL END
FROM s218.user u -- 467
    LEFT JOIN octum_supera_teste.distribuidor d ON CONCAT(u.user, '-s218') = d.usuario
WHERE d.id IS NULL;*/

-- Voltar a verificar se existem distribuidores com o campo usuario igual, para checkar se não deu zica e fazer update ao nome de usuario
/*UPDATE octum_supera_teste.distribuidor d
    INNER JOIN (SELECT usuario, COUNT(*) volume
                FROM octum_supera_teste.distribuidor
                GROUP BY usuario
                HAVING COUNT(*) > 1) aux ON d.usuario = aux.usuario
SET d.usuario = CONCAT(d.usuario, '-s218')
WHERE d.s218_id IS NOT NULL;*/

-- Fazer update ao cidade_id dos distribuidores inseridos no passo anterior
/*UPDATE octum_supera_teste.distribuidor d
    INNER JOIN correio.tend_endereco te ON d.cep = te.cep
SET d.cidade_id = te.id_cidade
WHERE d.s218_id IS NOT NULL
    AND d.cidade_id IS NULL
    AND d.cep IS NOT NULL;*/

-- Ir buscar a pass e id dos distribuidores do SA que já existiam antes do 1º passo
/*UPDATE octum_supera_teste.distribuidor d
    LEFT JOIN s218.`user` u ON REPLACE(d.usuario, '-s218', '') = u.`user`
SET d.senha = u.pass, d.s218_id = u.id
WHERE d.usuario LIKE '%-s218'
    AND u.id IS NOT NULL;*/

-- Popular o campo patrocinador_id dos distribuidores com s218_id <> NULL
UPDATE octum_supera_teste.distribuidor d
    INNER JOIN s218.`user` u ON d.s218_id = u.id
    INNER JOIN octum_supera_teste.distribuidor d1 ON u.pat_id = d1.s218_id
SET d.patrocinador_id = d1.id
WHERE d.s218_id IS NOT NULL;
