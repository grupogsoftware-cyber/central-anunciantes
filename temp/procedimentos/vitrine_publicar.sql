USE octum_supera;

DROP PROCEDURE IF EXISTS vitrine_publicar;

CREATE PROCEDURE vitrine_publicar
(
    IN p_vitrine_id int(11)
   ,OUT p_msg varchar(50)
)
BEGIN
    DECLARE v_info, v_contato tinyint(1);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro;*/
        
        ROLLBACK;
        SET p_msg = 'db_fatal_error';
    END;

    START TRANSACTION;

    SELECT CASE WHEN categoria_id IS NULL OR cep IS NULL OR numero IS NULL THEN 1 ELSE 0 END
    INTO v_info
    FROM vitrine
    WHERE id = p_vitrine_id;

    SELECT COUNT(*)
    INTO v_contato
    FROM rel_vitrine_contato
    WHERE vitrine_id = p_vitrine_id;

    IF v_info = 1 AND v_contato = 0 THEN
        SET p_msg = 'db_publish_info_contact_missing';
    ELSEIF v_info = 1 AND v_contato > 0 THEN
        SET p_msg = 'db_publish_info_missing';
    ELSEIF v_info = 0 AND v_contato = 0 THEN
        SET p_msg = 'db_publish_contact_missing';
    ELSE
        UPDATE vitrine
        SET
            publicado = 1
           ,ativo = 1
           ,data_publicacao = UNIX_TIMESTAMP()
        WHERE id = p_vitrine_id;
    
        SET p_msg = 'db_success_publish_showcase';
    END IF;

    COMMIT;
END
