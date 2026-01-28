USE samarelas;
-- USE super_amarelas;

DROP PROCEDURE IF EXISTS codigo_cancelar;

CREATE PROCEDURE codigo_cancelar
(
    IN p_codigo_id int(11)
   ,IN p_distribuidor_id int(11)
   ,OUT p_msg varchar(50)
)
BEGIN
    DECLARE v_data_criacao, v_data_reserva, v_data_cancelamento, v_max int(11);
    DECLARE v_codigo char(32);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro;*/

        SET p_msg = 'db_fatal_error';
    END;

    START TRANSACTION;

    SELECT data_criacao, data_reserva, data_cancelamento
    INTO v_data_criacao, v_data_reserva, v_data_cancelamento
    FROM codigo
    WHERE codigo = p_codigo
        AND distribuidor_id = p_distribuidor_id;

    IF v_data_criacao IS NULL THEN
        SET p_msg = 'db_invalid_code';
    ELSEIF v_data_reserva IS NULL THEN
        SET p_msg = 'db_code_not_reserved';
    ELSEIF data_cancelamento IS NOT NULL THEN
        SET p_msg = 'db_code_already_canceled';
    ELSEIF DATE_ADD(FROM_UNIXTIME(v_data_reserva), INTERVAL 2 DAY) < NOW() THEN
        SET p_msg = 'db_cancel_time_expired';
    ELSE
        UPDATE codigo
        SET data_cancelamento = UNIX_TIMESTAMP()
        WHERE id = p_codigo_id;

        SELECT IFNULL(MAX(id) + 1, 1)
        INTO v_max
        FROM codigo;

        SET v_codigo = MD5(CONCAT(p_distribuidor_id, 1, 1, v_max, UTC_TIMESTAMP() + 0, RAND()));
        
        INSERT codigo (distribuidor_id, codigo, data_criacao)
        VALUES (p_distribuidor_id, v_codigo, UNIX_TIMESTAMP());

        SET p_msg = 'db_success_code_canceled';
    END IF;

    COMMIT;
END
