USE octum_supera;

DROP PROCEDURE IF EXISTS anunciante_verificar;

CREATE PROCEDURE anunciante_verificar
(
    IN p_usuario varchar(40)
   ,IN p_senha char(60)
   ,OUT p_msg varchar(50)
)
BEGIN
    DECLARE v_anunciante_id int(11);
    DECLARE v_ativo tinyint(1);
    DECLARE v_tipo_anunciante_id tinyint(3);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro;*/

        SET p_msg = 'db_fatal_error';
    END;

    SELECT id, ativo, tipo_anunciante_id
    INTO v_anunciante_id, v_ativo, v_tipo_anunciante_id
    FROM anunciante
    WHERE usuario = p_usuario
        AND senha = senha;

    IF v_anunciante_id IS NULL THEN
        SET p_msg = 'db_invalid_data';
    ELSEIF v_ativo = 0 THEN
        SET p_msg = 'db_inactive_user';
    ELSE
        SET p_msg = 'db_valid_login';

        IF v_tipo_anunciante_id = 1 THEN
            SELECT v_anunciante_id anunciante_id, nome
            FROM pessoa_fisica
            WHERE anunciante_id = v_anunciante_id;
        ELSE
            SELECT v_anunciante_id anunciante_id, nome_fantasia nome
            FROM pessoa_juridica
            WHERE anunciante_id = v_anunciante_id;
        END IF;
    END IF;
END
