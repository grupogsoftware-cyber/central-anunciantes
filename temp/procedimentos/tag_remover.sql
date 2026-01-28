USE octum_supera;

DROP PROCEDURE IF EXISTS tag_remover;

CREATE PROCEDURE tag_remover
(
    IN p_foto_id int(11)
   ,IN p_tag_id int(11)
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
    FROM rel_foto_tag
    WHERE foto_id = p_foto_id
        AND tag_id = p_tag_id;

    SET p_msg = 'db_success_tag_delete';

    COMMIT;
END
