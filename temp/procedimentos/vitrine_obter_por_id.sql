USE octum_supera;

DROP PROCEDURE IF EXISTS vitrine_obter_por_id;

CREATE PROCEDURE vitrine_obter_por_id
(
    p_vitrine_id int(11)
)
BEGIN
    SELECT
        v.id
       ,IFNULL(v.logotipo, '') logotipo
       ,v.uri
       ,v.endereco
       ,v.bairro
       ,v.numero
       ,IFNULL(v.complemento, '') complemento
       ,v.cep
       ,IFNULL(v.adulto, 0) adulto
       ,IFNULL(v.visualizar_endereco, 1) visualizar_endereco
       ,v.descricao
       ,IFNULL(c.cidade, '') cidade
       ,IFNULL(e.estado, '') estado
       ,cat.id cat_id
       ,cat.nome cat_nome
       ,sub_cat.id sub_cat_id
       ,sub_cat.nome sub_cat_nome
       ,IFNULL(pf.nome_exibicao, pj.nome_fantasia) nome_exibicao
    FROM vitrine v
        INNER JOIN categoria sub_cat ON v.categoria_id = sub_cat.id
        INNER JOIN categoria cat ON sub_cat.pai_id = cat.id
        LEFT JOIN cidade c ON v.cidade_id = c.id
        LEFT JOIN estado e ON c.estado_id = e.id
        LEFT JOIN pessoa_fisica pf ON v.anunciante_id = pf.anunciante_id
        LEFT JOIN pessoa_juridica pj ON v.anunciante_id = pj.anunciante_id
    WHERE v.id = p_vitrine_id
        AND v.ativo = 1
        AND v.publicado = 1;
END
