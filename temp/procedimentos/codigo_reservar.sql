USE samarelas;
-- USE super_amarelas;

DROP PROCEDURE IF EXISTS codigo_reservar;

CREATE PROCEDURE codigo_reservar
(
    IN p_codigo_id int(11)
   ,IN p_distribuidor_id int(11)
   ,IN p_nome varchar(300)
   ,IN p_email varchar(512)
   ,IN p_cpf_cnpj varchar(18)
   ,IN p_valor decimal(13, 4)
   ,OUT p_msg varchar(50)
)
BEGIN
    DECLARE v_data_criacao, v_data_reserva, v_recibo_id int(11);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro;*/

        SET p_msg = 'db_fatal_error';
    END;

    START TRANSACTION;

    SELECT data_criacao, data_reserva
    INTO v_data_criacao, v_data_reserva
    FROM codigo
    WHERE codigo = p_codigo
        AND distribuidor_id = p_distribuidor_id;

    IF v_data_criacao IS NULL THEN
        SET p_msg = 'db_invalid_code';
    ELSEIF v_data_reserva IS NOT NULL THEN
        SET p_msg = 'db_code_already_reserved';
    ELSEIF DATE_ADD(FROM_UNIXTIME(v_data_criacao), INTERVAL 1 YEAR) < NOW() THEN
        SET p_msg = 'db_expired_code';
    ELSE
        INSERT recibo (distribuidor_id, nome, email, cpf_cnpj, valor, data_criacao)
        VALUES (p_distribuidor_id, p_nome, p_email, p_cpf_cnpj, p_valor, UNIX_TIMESTAMP());

        SET v_recibo_id = LAST_INSERT_ID();

        UPDATE codigo
        SET recibo_id = v_recibo_id, data_reserva = UNIX_TIMESTAMP()
        WHERE id = p_codigo_id;

        SET p_msg = 'db_success_code_reserved';
    END IF;

    COMMIT;
END
