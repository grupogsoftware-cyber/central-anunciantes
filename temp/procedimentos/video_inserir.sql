USE octum_supera;

DROP PROCEDURE IF EXISTS video_inserir;

CREATE PROCEDURE video_inserir
(
    IN p_vitrine_id int(11)
   ,IN p_url varchar(50)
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
        FROM video
        WHERE vitrine_id = p_vitrine_id) >= 3 THEN
        SET p_msg = 'db_max_video_number';
    ELSE
        INSERT video (vitrine_id, url, data_criacao)
        VALUES (p_vitrine_id, p_url, UNIX_TIMESTAMP());
    
        SET p_msg = 'db_success_video_insert';
    END IF;

    COMMIT;
END
