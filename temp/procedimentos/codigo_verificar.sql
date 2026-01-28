USE samarelas;
-- USE super_amarelas;

DROP PROCEDURE IF EXISTS codigo_verificar;

CREATE PROCEDURE codigo_verificar
(
    IN p_codigo char(32)
   ,OUT p_msg varchar(50)
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro;*/

        SET p_msg = 'db_fatal_error';
    END;

    SET p_msg = verificar_codigo(p_codigo);

    IF p_msg = '' THEN
        SET p_msg = 'db_valid_code';
    END IF;
END;
