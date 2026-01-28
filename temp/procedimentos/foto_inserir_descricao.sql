USE octum_supera;

DROP PROCEDURE IF EXISTS foto_inserir_descricao;

CREATE PROCEDURE foto_inserir_descricao
(
    IN p_foto_id int(11)
   ,IN p_descricao varchar(300)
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

    UPDATE foto
    SET descricao = p_descricao
    WHERE id = p_foto_id;

    SET p_msg = 'db_success_foto_description_insert';

    COMMIT;
END
