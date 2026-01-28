USE octum_supera;

DROP PROCEDURE IF EXISTS anunciante_alterar_senha;

CREATE PROCEDURE anunciante_alterar_senha
(
    IN p_anunciante_id int(11)
   ,IN p_senha_atual char(60)
   ,IN p_senha_nova char(60)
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
        FROM anunciante
        WHERE id = p_anunciante_id
            AND senha = p_senha_atual
            AND ativo = 1) <> 1 THEN
        SET p_msg = 'db_invalid_data';
    ELSE
        UPDATE anunciante
        SET senha = p_senha_nova
        WHERE id = p_anunciante_id;

        SET p_msg = 'db_success_alter_password';
    END IF;

    COMMIT;
END
