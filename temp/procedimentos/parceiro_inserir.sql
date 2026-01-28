USE octum_supera;

DROP PROCEDURE IF EXISTS parceiro_inserir;

CREATE PROCEDURE parceiro_inserir
(
    IN p_vitrine_id int(11)
   ,IN p_imagem varchar(59)
   ,OUT p_msg varchar(50)
)
BEGIN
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
        FROM parceiro
        WHERE vitrine_id = p_vitrine_id) >= 5 THEN
        SET p_msg = 'db_max_partner_number';
    ELSE
        INSERT parceiro (vitrine_id, imagem, data_criacao)
        VALUES (p_vitrine_id, p_imagem, UNIX_TIMESTAMP());

        SELECT LAST_INSERT_ID() parceiro_id;

        SET p_msg = 'db_success_partner_insert';
    END IF;

    COMMIT;
END
