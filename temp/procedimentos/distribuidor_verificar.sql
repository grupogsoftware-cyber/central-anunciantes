USE samarelas;
-- USE super_amarelas;

DROP PROCEDURE IF EXISTS distribuidor_verificar;

CREATE PROCEDURE distribuidor_verificar
(
    IN p_usuario varchar(45)
   ,IN p_senha char(60)
   ,OUT p_msg varchar(50)
)
BEGIN
    DECLARE v_distribuidor_id int(11);
    DECLARE v_nome varchar(300);
    DECLARE v_ativo tinyint(1);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro;*/

        SET p_msg = 'db_fatal_error';
    END;

    SELECT id, nome, ativo
    INTO v_distribuidor_id, v_nome, v_ativo
    FROM distribuidor
    WHERE usuario = p_usuario
        AND senha = senha;

    IF v_distribuidor_id IS NULL THEN
        SET p_msg = 'db_invalid_data';
    ELSEIF v_ativo = 0 THEN
        SET p_msg = 'db_inactive_distributor';
    ELSE
        SET p_msg = 'db_valid_login';

        SELECT v_distribuidor_id distribuidor_id, v_nome nome;
    END IF;
END
