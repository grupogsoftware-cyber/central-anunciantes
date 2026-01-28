USE octum_supera;

DROP PROCEDURE IF EXISTS foto_inserir;

CREATE PROCEDURE foto_inserir
(
    IN p_vitrine_id int(11)
   ,IN p_imagem varchar(277)
   ,OUT p_msg varchar(50)
)
BEGIN
    DECLARE v_ordem tinyint(3);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro;*/
        
        ROLLBACK;
        SET p_msg = 'db_fatal_error';
    END;

    START TRANSACTION;

    SELECT IFNULL(MAX(ordem), -1)
    INTO v_ordem
    FROM foto
    WHERE vitrine_id = p_vitrine_id;

    IF v_ordem >= 23 THEN
        SET p_msg = 'db_max_photo_number';
    ELSE
        INSERT foto (vitrine_id, imagem, ordem, data_criacao)
        VALUES (p_vitrine_id, p_imagem, v_ordem + 1, UNIX_TIMESTAMP());
        
        SELECT LAST_INSERT_ID() foto_id;

        SET p_msg = 'db_success_photo_insert';
    END IF;

    COMMIT;
END
