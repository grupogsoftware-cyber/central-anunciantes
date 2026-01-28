USE samarelas;
-- USE super_amarelas;

DROP PROCEDURE IF EXISTS pre_cadastro_distribuidor_inserir;

CREATE PROCEDURE pre_cadastro_distribuidor_inserir
(
    IN p_patrocinador varchar(45)
   ,IN p_pacote_id tinyint(3)
   ,IN p_nome varchar(300)
   ,IN p_email varchar(250)
   ,IN p_telefone char(14)
   ,IN p_cidade varchar(200)
   ,IN p_estado varchar(150)
   ,OUT p_msg varchar(50)
)
BEGIN
    DECLARE v_patrocinador_id, v_pedido_id, v_pre_cadastro_id int(11);
    DECLARE v_valor_pacote decimal(13, 4);
    DECLARE v_numero bigint(10);
    DECLARE v_data_criacao int(11);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro;*/
        
        ROLLBACK;
        SET p_msg = 'db_fatal_error';
    END;

    START TRANSACTION;

    SELECT id
    INTO v_patrocinador_id
    FROM distribuidor
    WHERE usuario = p_patrocinador;

    IF v_patrocinador_id IS NULL THEN
        SET p_msg = 'db_invalid_sponsor_username';
    ELSE
        SELECT valor
        INTO v_valor_pacote
        FROM pacote
        WHERE id = p_pacote_id;

        IF v_valor_pacote IS NULL THEN
            SET p_msg = 'db_invalid_package_id';
        ELSE
            SET v_data_criacao = UNIX_TIMESTAMP();

            INSERT pedido (pacote_id, tipo_pedido_id, situacao_pedido_id, valor, data_criacao)
            VALUES (p_pacote_id, 1, 2, v_valor_pacote, v_data_criacao);

            SET v_pedido_id = LAST_INSERT_ID();
            SET v_numero = 1000000000 + v_pedido_id;

            UPDATE pedido
            SET numero = v_numero
            WHERE id = v_pedido_id;

            INSERT pre_cadastro_distribuidor (patrocinador_id, pedido_id, nome, email, telefone, cidade, estado,
                data_criacao)
            VALUES (v_patrocinador_id, v_pedido_id, p_nome, p_email, p_telefone, p_cidade, p_estado,
                v_data_criacao);

            SET v_pre_cadastro_id = LAST_INSERT_ID();
            SET p_msg = 'db_success_distributor_pre_cadastre_insert';

            SELECT v_pre_cadastro_id id, v_data_criacao data_criacao, v_numero numero, v_valor_pacote valor_pacote;
        END IF;
    END IF;

    COMMIT;
END
