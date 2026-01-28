USE octum_supera;

DROP PROCEDURE IF EXISTS vitrine_inserir_logotipo;

CREATE PROCEDURE vitrine_inserir_logotipo
(
    IN p_vitrine_id int(11)
   ,IN p_logotipo varchar(80)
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

    UPDATE vitrine
    SET logotipo = p_logotipo
    WHERE id = p_vitrine_id;

    SET p_msg = 'db_success_showcase_logo_insert';

    COMMIT;
END
