USE samarelas;

DROP FUNCTION IF EXISTS verificar_codigo;

CREATE FUNCTION verificar_codigo
(
    p_codigo char(32)
)
RETURNS varchar(50)
BEGIN
    DECLARE v_result varchar(50);
    DECLARE v_codigo_id, v_data_criacao, v_data_reserva, v_data_cancelamento, v_data_ativacao int(11);

    SELECT id, data_criacao, data_reserva, data_cancelamento, data_ativacao
    INTO v_codigo_id, v_data_criacao, v_data_reserva, v_data_cancelamento, v_data_ativacao
    FROM codigo
    WHERE codigo = p_codigo;

    IF v_codigo_id IS NULL OR v_data_criacao IS NULL THEN
        SET v_result = 'db_invalid_code';
    ELSEIF v_data_reserva IS NULL THEN
        SET v_result = 'db_code_not_reserved';
    ELSEIF v_data_cancelamento IS NOT NULL THEN
        SET v_result = 'db_canceled_code';
    ELSEIF v_data_ativacao IS NOT NULL THEN
        SET v_result = 'db_used_code';
    ELSEIF DATE_ADD(FROM_UNIXTIME(v_data_reserva), INTERVAL 1 YEAR) < NOW() THEN
        SET v_result = 'db_expired_code';
    ELSE
        SET v_result = '';
    END IF;

    RETURN v_result;
END
