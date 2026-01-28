USE samarelas;
-- USE super_amarelas;

DROP PROCEDURE IF EXISTS codigo_inserir;

CREATE PROCEDURE codigo_inserir
(
    IN p_distribuidor_id int(11)
   ,IN p_quantidade smallint(5)
   ,IN p_s218 tinyint(1) -- 0 -> SA | 1 -> S218
   ,OUT p_msg varchar(50)
)
BEGIN
    DECLARE v_i smallint DEFAULT 1;
    DECLARE v_distribuidor_id, v_max int;
    DECLARE v_codigo char(32);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro;*/

        SET p_msg = 'db_fatal_error';
    END;

    START TRANSACTION;

    IF p_s218 = 0 THEN
        SET v_distribuidor_id = p_distribuidor_id;
    ELSE
        SELECT id
        INTO v_distribuidor_id
        FROM distribuidor
        WHERE s218_id = p_distribuidor_id;
    END IF;

    SELECT IFNULL(MAX(id) + 1, 1)
    INTO v_max
    FROM codigo;

    WHILE v_i <= p_quantidade DO
        SET v_codigo = MD5(CONCAT(v_distribuidor_id, p_quantidade, v_i, v_max, UTC_TIMESTAMP() + 0, RAND()));
        
        INSERT codigo (distribuidor_id, codigo, data_criacao)
        VALUES (v_distribuidor_id, v_codigo, UNIX_TIMESTAMP());

        SET v_max = v_max + 1;
        SET v_i = v_i + 1;
    END WHILE;

    SET p_msg = 'db_success_code_insert';

    COMMIT;
END
