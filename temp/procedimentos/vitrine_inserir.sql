USE octum_supera;

DROP PROCEDURE IF EXISTS vitrine_inserir;

CREATE PROCEDURE vitrine_inserir
(
    p_codigo_id int(11)
   ,p_anunciante_id int(11)
   ,p_uri varchar(250)
)
BEGIN
    INSERT vitrine (codigo_id, anunciante_id, tipo_vitrine_id, uri, publicado, ativo, revisado, data_criacao)
    VALUES (p_codigo_id, p_anunciante_id, 1, CONCAT(p_uri, '/', p_anunciante_id), 0, 0, 0, UNIX_TIMESTAMP());
END
