USE octum_supera;

DROP PROCEDURE IF EXISTS tag_inserir;

CREATE PROCEDURE tag_inserir
(
    IN p_foto_id int(11)
   ,IN p_nome varchar(50)
   ,OUT p_msg varchar(50)
)
BEGIN
    DECLARE v_tag_id int(11);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro;*/
        
        ROLLBACK;
        SET p_msg = 'db_fatal_error';
    END;

    START TRANSACTION;

    IF (SELECT COUNT(*)
        FROM rel_foto_tag
        WHERE foto_id = p_foto_id) >= 3 THEN
        SET p_msg = 'db_max_tag_number';
    ELSE
        SELECT id
        INTO v_tag_id
        FROM tag
        WHERE nome = p_nome;
        
        IF v_tag_id IS NULL THEN
            INSERT tag (nome, data_criacao)
            VALUES (LOWER(p_nome), UNIX_TIMESTAMP());
    
            SET v_tag_id = LAST_INSERT_ID();
        END IF;
    
        INSERT rel_foto_tag (foto_id, tag_id)
        VALUES (p_foto_id, v_tag_id);
    
        SET p_msg = 'db_success_tag_insert';
    END IF;

    COMMIT;
END
