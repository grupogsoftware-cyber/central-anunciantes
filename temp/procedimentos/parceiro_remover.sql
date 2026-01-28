USE octum_supera;

DROP PROCEDURE IF EXISTS parceiro_remover;

CREATE PROCEDURE parceiro_remover
(
    IN p_parceiro_id int(11)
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

    SELECT p.imagem localizacao
    FROM parceiro p
    WHERE p.id = p_parceiro_id;

    DELETE
    FROM parceiro
    WHERE id = p_parceiro_id;

    SET p_msg = 'db_success_partner_delete';

    COMMIT;
END
