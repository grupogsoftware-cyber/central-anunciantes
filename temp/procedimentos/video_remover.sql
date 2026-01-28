USE octum_supera;

DROP PROCEDURE IF EXISTS video_remover;

CREATE PROCEDURE video_remover
(
    IN p_video_id int(11)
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

    DELETE
    FROM video
    WHERE id = p_video_id;

    SET p_msg = 'db_success_video_delete';

    COMMIT;
END
