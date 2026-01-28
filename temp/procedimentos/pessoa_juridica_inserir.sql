USE octum_supera;

DROP PROCEDURE IF EXISTS pessoa_juridica_inserir;

CREATE PROCEDURE pessoa_juridica_inserir
(
    IN p_anunciante_id int(11)
   ,IN p_razao_social varchar(200)
   ,IN p_nome_fantasia varchar(200)
   ,IN p_cnpj bigint(14)
   ,OUT p_msg varchar(50)
   ,OUT p_erro tinyint(1)
)
BEGIN
    SET p_erro = 1;

    IF (SELECT COUNT(*)
        FROM pessoa_juridica
        WHERE cnpj = p_cnpj) > 0 THEN
        SET p_msg = 'db_cnpj_already_exists';
    ELSE
        INSERT pessoa_juridica (anunciante_id, razao_social, nome_fantasia, cnpj, data_criacao)
        VALUES (p_anunciante_id, p_razao_social, p_nome_fantasia, p_cnpj, UNIX_TIMESTAMP());

        SET p_erro = 0;
    END IF;
END
