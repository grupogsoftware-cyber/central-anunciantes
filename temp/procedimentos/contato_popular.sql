USE octum_supera;

DROP PROCEDURE IF EXISTS contato_popular;

CREATE PROCEDURE contato_popular
(
    p_tipo_contato_id tinyint(3)
   ,p_dono_contato tinyint(1) -- 0: Anunciante; 1: Vitrine; 2: Distribuidor
   ,p_tipo_pesquisa enum('A_Telefone', 'A_Celular', 'A_Email', 'A_Facebook', 'A_Twitter', 'A_Skype', 'A_Site', 'V_Email', 'V_Telefone', 'V_Telefone_Adicional', 'V_Fax', 'V_Facebook', 'V_Twitter', 'V_Skype', 'V_Site', 'V_Celular', 'D_Email', 'D_Telefone', 'D_Celular')
)
BEGIN
    DECLARE v_i, v_max, v_dono_id, v_data_criacao, v_contato_id int;
    DECLARE v_valor varchar(512);

    START TRANSACTION;

    DROP TEMPORARY TABLE IF EXISTS tabela_temp_contatos;

    CREATE TEMPORARY TABLE tabela_temp_contatos
    (
        id int
       ,valor varchar(512)
       ,data_criacao int
       ,ordem int
    );

    IF p_tipo_pesquisa = 'A_Telefone' THEN
        INSERT tabela_temp_contatos
        SELECT a.id, TRIM(dcg.fone), a.data_criacao, @linha := @linha + 1
        FROM anunciante a
            INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.fone IS NOT NULL
            AND TRIM(dcg.fone) <> '';
    ELSEIF p_tipo_pesquisa = 'A_Celular' THEN
        INSERT tabela_temp_contatos
        SELECT a.id, TRIM(dcg.cel), a.data_criacao, @linha := @linha + 1
        FROM anunciante a
            INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.cel IS NOT NULL
            AND TRIM(dcg.cel) <> '';
    ELSEIF p_tipo_pesquisa = 'A_Email' THEN
        INSERT tabela_temp_contatos
        SELECT a.id, TRIM(dcg.email), a.data_criacao, @linha := @linha + 1
        FROM anunciante a
            INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.email IS NOT NULL
            AND TRIM(dcg.email) <> '';
    ELSEIF p_tipo_pesquisa = 'A_Facebook' THEN
        INSERT tabela_temp_contatos
        SELECT a.id, TRIM(dcg.facebook), a.data_criacao, @linha := @linha + 1
        FROM anunciante a
            INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.facebook IS NOT NULL
            AND TRIM(dcg.facebook) <> '';
    ELSEIF p_tipo_pesquisa = 'A_Twitter' THEN
        INSERT tabela_temp_contatos
        SELECT a.id, TRIM(dcg.twitter), a.data_criacao, @linha := @linha + 1
        FROM anunciante a
            INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.twitter IS NOT NULL
            AND TRIM(dcg.twitter) <> '';
    ELSEIF p_tipo_pesquisa = 'A_Skype' THEN
        INSERT tabela_temp_contatos
        SELECT a.id, TRIM(dcg.skype), a.data_criacao, @linha := @linha + 1
        FROM anunciante a
            INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.skype IS NOT NULL
            AND TRIM(dcg.skype) <> '';
    ELSEIF p_tipo_pesquisa = 'A_Site' THEN
        INSERT tabela_temp_contatos
        SELECT a.id, TRIM(dcg.site), a.data_criacao, @linha := @linha + 1
        FROM anunciante a
            INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.site IS NOT NULL
            AND TRIM(dcg.site) <> '';
    ELSEIF p_tipo_pesquisa = 'V_Email' THEN
        INSERT tabela_temp_contatos
        SELECT v.id, TRIM(dcg.email), v.data_criacao, @linha := @linha + 1
        FROM vitrine v
            INNER JOIN anunciante a ON v.anunciante_id = a.id
            INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.email IS NOT NULL
            AND TRIM(dcg.email) <> '';
    ELSEIF p_tipo_pesquisa = 'V_Telefone' THEN
        INSERT tabela_temp_contatos
        SELECT v.id, TRIM(dcg.fone), v.data_criacao, @linha := @linha + 1
        FROM vitrine v
            INNER JOIN anunciante a ON v.anunciante_id = a.id
            INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.fone IS NOT NULL
            AND TRIM(dcg.fone) <> '';
    ELSEIF p_tipo_pesquisa = 'V_Telefone_Adicional' THEN
        INSERT tabela_temp_contatos
        SELECT v.id, TRIM(dcg.fone_adicional), v.data_criacao, @linha := @linha + 1
        FROM vitrine v
            INNER JOIN anunciante a ON v.anunciante_id = a.id
            INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.fone_adicional IS NOT NULL
            AND TRIM(dcg.fone_adicional) <> '';
    ELSEIF p_tipo_pesquisa = 'V_Fax' THEN
        INSERT tabela_temp_contatos
        SELECT v.id, TRIM(dcg.fax), v.data_criacao, @linha := @linha + 1
        FROM vitrine v
            INNER JOIN anunciante a ON v.anunciante_id = a.id
            INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.fax IS NOT NULL
            AND TRIM(dcg.fax) <> '';
    ELSEIF p_tipo_pesquisa = 'V_Facebook' THEN
        INSERT tabela_temp_contatos
        SELECT v.id, TRIM(dcg.facebook), v.data_criacao, @linha := @linha + 1
        FROM vitrine v
            INNER JOIN anunciante a ON v.anunciante_id = a.id
            INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.facebook IS NOT NULL
            AND TRIM(dcg.facebook) <> '';
    ELSEIF p_tipo_pesquisa = 'V_Twitter' THEN
        INSERT tabela_temp_contatos
        SELECT v.id, TRIM(dcg.twitter), v.data_criacao, @linha := @linha + 1
        FROM vitrine v
            INNER JOIN anunciante a ON v.anunciante_id = a.id
            INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.twitter IS NOT NULL
            AND TRIM(dcg.twitter) <> '';
    ELSEIF p_tipo_pesquisa = 'V_Skype' THEN
        INSERT tabela_temp_contatos
        SELECT v.id, TRIM(dcg.skype), v.data_criacao, @linha := @linha + 1
        FROM vitrine v
            INNER JOIN anunciante a ON v.anunciante_id = a.id
            INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.skype IS NOT NULL
            AND TRIM(dcg.skype) <> '';
    ELSEIF p_tipo_pesquisa = 'V_Site' THEN
        INSERT tabela_temp_contatos
        SELECT v.id, TRIM(dcg.site), v.data_criacao, @linha := @linha + 1
        FROM vitrine v
            INNER JOIN anunciante a ON v.anunciante_id = a.id
            INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.site IS NOT NULL
            AND TRIM(dcg.site) <> '';
    ELSEIF p_tipo_pesquisa = 'V_Celular' THEN
        INSERT tabela_temp_contatos
        SELECT v.id, TRIM(dcg.cel), v.data_criacao, @linha := @linha + 1
        FROM vitrine v
            INNER JOIN anunciante a ON v.anunciante_id = a.id
            INNER JOIN dg_cadastro_geral dcg ON a.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.cel IS NOT NULL
            AND TRIM(dcg.cel) <> '';
    ELSEIF p_tipo_pesquisa = 'D_Email' THEN
        INSERT tabela_temp_contatos
        SELECT d.id, TRIM(dcg.email), d.data_criacao, @linha := @linha + 1
        FROM distribuidor d
            INNER JOIN dg_cadastro_geral dcg ON d.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.email IS NOT NULL
            AND TRIM(dcg.email) <> '';
    ELSEIF p_tipo_pesquisa = 'D_Telefone' THEN
        INSERT tabela_temp_contatos
        SELECT d.id, TRIM(dcg.fone), d.data_criacao, @linha := @linha + 1
        FROM distribuidor d
            INNER JOIN dg_cadastro_geral dcg ON d.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.fone IS NOT NULL
            AND TRIM(dcg.fone) <> '';
    ELSEIF p_tipo_pesquisa = 'D_Celular' THEN
        INSERT tabela_temp_contatos
        SELECT d.id, TRIM(dcg.cel), d.data_criacao, @linha := @linha + 1
        FROM distribuidor d
            INNER JOIN dg_cadastro_geral dcg ON d.id = dcg.id
            JOIN (SELECT @linha := 0) aux
        WHERE dcg.cel IS NOT NULL
            AND TRIM(dcg.cel) <> '';
    END IF;

    SET v_i = 1;
    SET v_max = (SELECT COUNT(*) FROM tabela_temp_contatos);

    WHILE v_i <= v_max DO
        SELECT id, valor, data_criacao
        INTO v_dono_id, v_valor, v_data_criacao
        FROM tabela_temp_contatos
        WHERE ordem = v_i;

        INSERT contato (tipo_contato_id, valor, data_criacao)
        VALUES (p_tipo_contato_id, v_valor, v_data_criacao);
        
        SET v_contato_id = LAST_INSERT_ID();
    
        IF p_dono_contato = 0 THEN
            INSERT rel_anunciante_contato (anunciante_id, contato_id)
            VALUES (v_dono_id, v_contato_id);
        ELSEIF p_dono_contato = 1 THEN
            INSERT rel_vitrine_contato (vitrine_id, contato_id)
            VALUES (v_dono_id, v_contato_id);
        ELSE
            INSERT rel_distribuidor_contato (distribuidor_id, contato_id)
            VALUES (v_dono_id, v_contato_id);
        END IF;

        SET v_i = v_i + 1;
    END WHILE;

    DROP TEMPORARY TABLE IF EXISTS tabela_temp_contatos;
END
