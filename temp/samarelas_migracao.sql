/*
    NOTAS:
        -   Ao popular a tabela vai se manter o id original, de modo a popular o resto das tabelas sem
            grande esforço.
        -   Ir buscar o id das cidades restantes pelo cep (é necessário processar o cep para colocar o formato igual).
        -   A senha tem de ser depois encriptada através do php, embora existem casos onde a password
            já está encriptada (qual é essa encriptação?). O campo senha na tabela anunciante passa a poder ser NULL,
            mas só para a passagem de dados, depois volta a não null.
        -   Como vai ser formatado os campos endereço, bairro, número, complemento e cep na tabela anunciante.
            (UPPER, LOWER, CAMEL_CASE)
        -   A que corresponde o tipo_cn 0?

*/

-- ----------------------------------------------------------------------------------------------------
--  Popular a tabela anunciante
-- ----------------------------------------------------------------------------------------------------
/*INSERT anunciante (id, tipo_anunciante_id, cidade_id, usuario, endereco, bairro, numero, complemento, cep, ativo, data_criacao)
SELECT
    dcg.id
   ,CASE
        WHEN dcg.cpf <> '' THEN 1
        ELSE 2
    END tipo_anunciante_id
   ,c.id cidade_id
   ,TRIM(dcg.usuario) usuario
   ,CASE
        WHEN TRIM(dcg.endereco) = '' THEN NULL
        ELSE TRIM(dcg.endereco)
    END endereco
   ,CASE
        WHEN TRIM(dcg.bairro) = '' THEN NULL
        ELSE TRIM(dcg.bairro)
    END bairro
   ,CASE
        WHEN TRIM(dcg.numero) = '' THEN NULL
        ELSE TRIM(dcg.numero)
    END numero
   ,CASE
        WHEN TRIM(dcg.complemento) = '' THEN NULL
        ELSE TRIM(dcg.complemento)
    END complemento
   ,CASE
        WHEN TRIM(dcg.cep) = '' THEN NULL
        WHEN LENGTH(REPLACE(REPLACE(TRIM(dcg.cep), '.', ''), '-', '')) <> 8 THEN NULL
        ELSE CONCAT(SUBSTRING(REPLACE(REPLACE(TRIM(dcg.cep), '.', ''), '-', ''), 1, 5), '-', SUBSTRING(REPLACE(REPLACE(TRIM(dcg.cep), '.', ''), '-', ''), 6, 3))
    END cep
   ,1 ativo
   ,UNIX_TIMESTAMP(dcg.data_cad) data_criacao
FROM dg_cadastro_geral dcg
    LEFT JOIN estado e ON dcg.estado = e.uf
    LEFT JOIN cidade c ON dcg.cidade = c.cidade
        AND c.estado_id = e.id
ORDER BY dcg.id ASC;*/

/*DELETE
FROM anunciante
WHERE usuario = 's218-s218';*/

-- ----------------------------------------------------------------------------------------------------
-- Preencher cidade_id da tabela anunciante = NULL
-- ----------------------------------------------------------------------------------------------------
/*UPDATE anunciante a
    INNER JOIN correio.tend_endereco te ON a.cep = te.cep
SET a.cidade_id = te.id_cidade
WHERE a.cidade_id IS NULL
    AND a.cep IS NOT NULL;*/

-- ----------------------------------------------------------------------------------------------------
-- Popular tabela pessoa_fisica
-- ----------------------------------------------------------------------------------------------------
/*SET @@SESSION.sql_mode = 'ALLOW_INVALID_DATES';
INSERT pessoa_fisica (anunciante_id, nome, cpf, data_nascimento, nome_exibicao, data_criacao)
SELECT
    aux.anunciante_id
   ,aux.nome
   ,aux.cpf
   ,CASE
        WHEN aux.data_nascimento BETWEEN -2147483648 AND 2147483647 THEN aux.data_nascimento
        ELSE NULL
    END data_nascimento
   ,aux.nome_exibicao
   ,aux.data_criacao
FROM (  SELECT
            a.id anunciante_id
           ,TRIM(dcg.nome) nome
           ,CASE
                WHEN TRIM(dcg.cpf) = '' THEN NULL
                WHEN LENGTH(REPLACE(REPLACE(TRIM(dcg.cpf), '.', ''), '-', '')) <> 11 THEN RIGHT(CONCAT('00000000000', REPLACE(REPLACE(TRIM(dcg.cpf), '.', ''), '-', '')), 11)
                ELSE REPLACE(REPLACE(TRIM(dcg.cpf), '.', ''), '-', '')
            END cpf
           ,CASE
                WHEN dcg.data_nasc LIKE '%/%/%' AND UNIX_TIMESTAMP(STR_TO_DATE(dcg.data_nasc, '%d/%m/%Y')) = 0 THEN TIMESTAMPDIFF(SECOND, FROM_UNIXTIME(0), STR_TO_DATE(dcg.data_nasc, '%d/%m/%Y'))
                WHEN dcg.data_nasc LIKE '%/%/%' THEN UNIX_TIMESTAMP(STR_TO_DATE(dcg.data_nasc, '%d/%m/%Y'))
                WHEN dcg.data_nasc LIKE '%-%-%' AND UNIX_TIMESTAMP(STR_TO_DATE(dcg.data_nasc, '%Y-%m-%d')) = 0 THEN TIMESTAMPDIFF(SECOND, FROM_UNIXTIME(0), STR_TO_DATE(dcg.data_nasc, '%Y-%m-%d'))
                WHEN dcg.data_nasc LIKE '%-%-%' THEN UNIX_TIMESTAMP(STR_TO_DATE(dcg.data_nasc, '%Y-%m-%d'))
                WHEN (LENGTH(TRIM(dcg.data_nasc)) = 8 OR LENGTH(TRIM(dcg.data_nasc)) = 6) AND UNIX_TIMESTAMP(STR_TO_DATE(dcg.data_nasc, '%d%m%Y')) = 0 THEN TIMESTAMPDIFF(SECOND, FROM_UNIXTIME(0), STR_TO_DATE(dcg.data_nasc, '%d%m%Y'))
                WHEN LENGTH(TRIM(dcg.data_nasc)) = 8 OR LENGTH(TRIM(dcg.data_nasc)) = 6 THEN TIMESTAMPDIFF(SECOND, FROM_UNIXTIME(0), STR_TO_DATE(dcg.data_nasc, '%d%m%Y'))
                ELSE NULL
            END data_nascimento
           ,TRIM(dcg.usuario) nome_exibicao
           ,UNIX_TIMESTAMP(dcg.data_cad) data_criacao
        FROM anunciante a
            INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
        WHERE a.tipo_anunciante_id = 1) aux
ORDER BY aux.anunciante_id ASC;*/

-- ----------------------------------------------------------------------------------------------------
-- Popular tabela pessoa_juridica
-- ----------------------------------------------------------------------------------------------------
/*INSERT pessoa_juridica (anunciante_id, razao_social, nome_fantasia, cnpj, data_criacao)
SELECT
    a.id anunciante_id
   ,TRIM(dcg.razao) razao_social
   ,TRIM(dcg.fantasia) nome_fantasia
   ,CASE
        WHEN TRIM(dcg.cnpj) = '' THEN NULL
        WHEN LENGTH(TRIM(dcg.cnpj)) <> 14 THEN RIGHT(CONCAT('00000000000000', TRIM(dcg.cnpj)), 14)
        ELSE TRIM(dcg.cnpj)
    END cnpj
   ,UNIX_TIMESTAMP(dcg.data_cad) data_criacao
FROM anunciante a
    INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
WHERE a.tipo_anunciante_id = 2;*/

-- ----------------------------------------------------------------------------------------------------
-- Popular tabela codigo
-- ----------------------------------------------------------------------------------------------------
/*INSERT codigo (id, s218_id, codigo, data_criacao, data_expiracao, data_utilizacao)
SELECT
    dcp.id
   ,dcp.id_distribuidor s218_id
   ,dcp.cod codigo
   ,UNIX_TIMESTAMP(DATE_SUB(dcp.venc, INTERVAL 1 YEAR)) data_criacao
   ,UNIX_TIMESTAMP(dcp.venc) data_expiracao
   ,CASE
        WHEN dcp.utilizado = 'sim' THEN UNIX_TIMESTAMP(dcp.data_utilizacao)
        ELSE NULL
    END data_utilizacao
FROM dg_controle_pag dcp*/

-- ----------------------------------------------------------------------------------------------------
-- Popular tabela vitrine com os anúncios completos
-- ----------------------------------------------------------------------------------------------------
/*INSERT vitrine (id, codigo_id, anunciante_id, categoria_id, cidade_id, tipo_vitrine_id, logotipo, uri, endereco, bairro, numero, complemento, cep, publicado, ativo, revisado, data_publicacao, data_criacao)
SELECT
    da.id
   ,da.id_cod codigo_id
   ,da.id_anunciante anunciante_id
   ,c.id categoria_id
   ,a.cidade_id
   ,CASE WHEN da.tipo = 'G' THEN 2 ELSE 1 END tipo_vitrine_id
   ,CASE WHEN TRIM(dcg.foto) = '' THEN NULL ELSE TRIM(dcg.foto) END logotipo
   ,CASE WHEN TRIM(da.uri) = '' THEN NULL ELSE TRIM(da.uri) END uri
   ,a.endereco
   ,a.bairro
   ,a.numero
   ,a.complemento
   ,a.cep
   ,CASE WHEN da.concluido = 'sim' THEN 1 ELSE 0 END publicado
   ,CASE WHEN da.ativo = 'sim' THEN 1 ELSE 0 END ativo
   ,CASE WHEN da.revisado = 'sim' THEN 1 ELSE 0 END revisado
   ,CASE WHEN da.concluido = 'sim' THEN UNIX_TIMESTAMP(da.data_conc) ELSE NULL END data_publicacao
   ,a.data_criacao
FROM dg_anuncios da
    INNER JOIN  dg_controle_pag dcp ON da.id_cod = dcp.id
    INNER JOIN anunciante a ON da.id_anunciante = a.id
    INNER JOIN categoria c ON da.sessao LIKE CONCAT(c.uri, '%')
    INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
WHERE da.id_cod <> 0;*/

-- ----------------------------------------------------------------------------------------------------
-- Popular tabela vitrine com os anúncios grátis
-- ----------------------------------------------------------------------------------------------------
/*INSERT vitrine (id, anunciante_id, categoria_id, cidade_id, tipo_vitrine_id, logotipo, uri, endereco, bairro, numero, complemento, cep, publicado, ativo, revisado, data_publicacao, data_criacao)
SELECT
    da.id
   ,da.id_anunciante anunciante_id
   ,c.id categoria_id
   ,a.cidade_id
   ,CASE WHEN da.tipo = 'G' THEN 2 ELSE 1 END tipo_vitrine_id
   ,CASE WHEN TRIM(dcg.foto) = '' THEN NULL ELSE TRIM(dcg.foto) END logotipo
   ,CASE WHEN TRIM(da.uri) = '' THEN NULL ELSE TRIM(da.uri) END uri
   ,a.endereco
   ,a.bairro
   ,a.numero
   ,a.complemento
   ,a.cep
   ,CASE WHEN da.concluido = 'sim' THEN 1 ELSE 0 END publicado
   ,CASE WHEN da.ativo = 'sim' THEN 1 ELSE 0 END ativo
   ,CASE WHEN da.revisado = 'sim' THEN 1 ELSE 0 END revisado
   ,CASE WHEN da.concluido = 'sim' THEN UNIX_TIMESTAMP(da.data_conc) ELSE NULL END data_publicacao
   ,a.data_criacao
FROM dg_anuncios da
    INNER JOIN anunciante a ON da.id_anunciante = a.id
    INNER JOIN categoria c ON da.sessao = c.uri
    INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
WHERE da.id_cod = 0;*/

-- ----------------------------------------------------------------------------------------------------
-- Popular tabela video
-- ----------------------------------------------------------------------------------------------------
/*INSERT video (vitrine_id, url, data_criacao)
SELECT
    v.id vitrine_id
   ,TRIM(da.url1) url
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.url1 IS NOT NULL
    AND TRIM(da.url1) <> ''; -- 520

INSERT video (vitrine_id, url, data_criacao)
SELECT
    v.id vitrine_id
   ,TRIM(da.url2) url
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.url2 IS NOT NULL
    AND TRIM(da.url2) <> ''; -- 373

INSERT video (vitrine_id, url, data_criacao)
SELECT
    v.id vitrine_id
   ,TRIM(da.url3) url
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.url3 IS NOT NULL
    AND TRIM(da.url3) <> ''; -- 291*/

-- ----------------------------------------------------------------------------------------------------
-- Popular tabela rel_vitrine_forma_pagamento
-- ----------------------------------------------------------------------------------------------------
/*INSERT rel_vitrine_forma_pagamento (vitrine_id, forma_pagamento_id)
SELECT
    v.id vitrine_id
   ,fp.id forma_pagamento_id
FROM dg_forma_pag_anunciante dfpa -- 10037
    INNER JOIN anunciante a ON dfpa.id_anunciante = a.id -- 9215
    INNER JOIN vitrine v ON a.id = v.anunciante_id -- 9189
    INNER JOIN forma_pagamento fp ON dfpa.id_forma_pag = fp.id -- 9189
ORDER BY 1, 2;*/

-- ----------------------------------------------------------------------------------------------------
-- Popular tabela parceiro
-- ----------------------------------------------------------------------------------------------------
/*INSERT parceiro (vitrine_id, imagem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_1_parc.jpg') imagem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN anunciante a ON da.id_anunciante = a.id
    INNER JOIN vitrine v ON a.id = v.anunciante_id
WHERE da.foto_parceiro1 = 1; -- 976

INSERT parceiro (vitrine_id, imagem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_2_parc.jpg') imagem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN anunciante a ON da.id_anunciante = a.id
    INNER JOIN vitrine v ON a.id = v.anunciante_id
WHERE da.foto_parceiro2 = 1; -- 790

INSERT parceiro (vitrine_id, imagem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_3_parc.jpg') imagem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN anunciante a ON da.id_anunciante = a.id
    INNER JOIN vitrine v ON a.id = v.anunciante_id
WHERE da.foto_parceiro3 = 1; -- 701

INSERT parceiro (vitrine_id, imagem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_4_parc.jpg') imagem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN anunciante a ON da.id_anunciante = a.id
    INNER JOIN vitrine v ON a.id = v.anunciante_id
WHERE da.foto_parceiro4 = 1; -- 535

INSERT parceiro (vitrine_id, imagem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_5_parc.jpg') imagem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN anunciante a ON da.id_anunciante = a.id
    INNER JOIN vitrine v ON a.id = v.anunciante_id
WHERE da.foto_parceiro5 = 1; -- 430*/

-- ----------------------------------------------------------------------------------------------------
-- Popular tabela foto
-- ----------------------------------------------------------------------------------------------------
/*INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_p.jpg') imagem
   ,CASE WHEN TRIM(da.texto_fotop) = '' THEN NULL ELSE TRIM(da.texto_fotop) END descricao
   ,0 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.fotop = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_1.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto1) = '' THEN NULL ELSE TRIM(da.texto_foto1) END descricao
   ,1 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto1 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_2.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto2) = '' THEN NULL ELSE TRIM(da.texto_foto2) END descricao
   ,2 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto2 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_3.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto3) = '' THEN NULL ELSE TRIM(da.texto_foto3) END descricao
   ,3 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto3 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_4.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto4) = '' THEN NULL ELSE TRIM(da.texto_foto4) END descricao
   ,4 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto4 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_5.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto5) = '' THEN NULL ELSE TRIM(da.texto_foto5) END descricao
   ,5 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto5 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_6.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto6) = '' THEN NULL ELSE TRIM(da.texto_foto6) END descricao
   ,6 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto6 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_7.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto7) = '' THEN NULL ELSE TRIM(da.texto_foto7) END descricao
   ,7 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto7 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_8.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto8) = '' THEN NULL ELSE TRIM(da.texto_foto8) END descricao
   ,8 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto8 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_9.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto9) = '' THEN NULL ELSE TRIM(da.texto_foto9) END descricao
   ,9 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto9 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_10.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto10) = '' THEN NULL ELSE TRIM(da.texto_foto10) END descricao
   ,10 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto10 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_11.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto11) = '' THEN NULL ELSE TRIM(da.texto_foto11) END descricao
   ,11 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto11 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_12.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto12) = '' THEN NULL ELSE TRIM(da.texto_foto12) END descricao
   ,12 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto12 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_13.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto13) = '' THEN NULL ELSE TRIM(da.texto_foto13) END descricao
   ,13 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto13 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_14.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto14) = '' THEN NULL ELSE TRIM(da.texto_foto14) END descricao
   ,14 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto14 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_15.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto15) = '' THEN NULL ELSE TRIM(da.texto_foto15) END descricao
   ,15 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto15 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_16.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto16) = '' THEN NULL ELSE TRIM(da.texto_foto16) END descricao
   ,16 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto16 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_17.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto17) = '' THEN NULL ELSE TRIM(da.texto_foto17) END descricao
   ,17 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto17 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_18.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto18) = '' THEN NULL ELSE TRIM(da.texto_foto18) END descricao
   ,18 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto18 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_19.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto19) = '' THEN NULL ELSE TRIM(da.texto_foto19) END descricao
   ,19 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto19 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_20.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto20) = '' THEN NULL ELSE TRIM(da.texto_foto20) END descricao
   ,20 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto20 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_21.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto21) = '' THEN NULL ELSE TRIM(da.texto_foto21) END descricao
   ,21 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto21 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_22.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto22) = '' THEN NULL ELSE TRIM(da.texto_foto22) END descricao
   ,22 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto22 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_23.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto23) = '' THEN NULL ELSE TRIM(da.texto_foto23) END descricao
   ,23 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto23 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_24.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto24) = '' THEN NULL ELSE TRIM(da.texto_foto24) END descricao
   ,24 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto24 = 1;

INSERT foto (vitrine_id, imagem, descricao, ordem, data_criacao)
SELECT
    v.id vitrine_id
   ,CONCAT('files/', v.id, '_25.jpg') imagem
   ,CASE WHEN TRIM(da.texto_foto25) = '' THEN NULL ELSE TRIM(da.texto_foto25) END descricao
   ,25 ordem
   ,v.data_criacao
FROM dg_anuncios da
    INNER JOIN vitrine v ON da.id = v.id
WHERE da.foto25 = 1;*/

-- ----------------------------------------------------------------------------------------------------
-- Popular tabela foto
-- ----------------------------------------------------------------------------------------------------
-- Popular tabela contato e tabela rel_anunciante_contato
/*CALL contato_popular(2, 0, 'A_Telefone'); -- OK
CALL contato_popular(15, 0, 'A_Celular'); -- OK
CALL contato_popular(1, 0, 'A_Email'); -- OK
CALL contato_popular(5, 0, 'A_Facebook'); -- OK
CALL contato_popular(6, 0, 'A_Twitter'); -- OK
CALL contato_popular(7, 0, 'A_Skype'); -- OK
CALL contato_popular(9, 0, 'A_Site'); -- OK

CALL contato_popular(1, 1, 'V_Email'); -- OK
CALL contato_popular(2, 1, 'V_Telefone'); -- OK
CALL contato_popular(2, 1, 'V_Telefone_Adicional'); -- OK
CALL contato_popular(4, 1, 'V_Fax'); -- OK
CALL contato_popular(5, 1, 'V_Facebook'); -- OK
CALL contato_popular(6, 1, 'V_Twitter'); -- OK
CALL contato_popular(7, 1, 'V_Skype'); -- OK
CALL contato_popular(9, 1, 'V_Site'); -- OK
CALL contato_popular(15, 1, 'V_Celular'); -- OK*/
