USE samarelas;
-- USE super_amarelas;

DROP PROCEDURE IF EXISTS distribuidor_inserir;

CREATE PROCEDURE distribuidor_inserir
(
    IN p_pre_cadastro_distribuidor_id int(11)
   ,IN p_nome varchar(300)
   ,IN p_usuario varchar(45)
   ,IN p_senha char(60)
   ,IN p_cpf bigint(11)
   ,IN p_data_nascimento int(11)
   ,IN p_cidade_id smallint(5)
   ,IN p_endereco varchar(300)
   ,IN p_bairro varchar(100)
   ,IN p_numero varchar(45)
   ,IN p_complemento varchar(200)
   ,IN p_cep char(9)
   ,IN p_telefone varchar(512)
   ,IN p_celular varchar(512)
   ,IN p_email varchar(512)
   ,OUT p_msg varchar(50)
)
BEGIN
    DECLARE v_patrocinador_id, v_pedido_id, v_situacao_pedido_id, v_numero_vitrines, v_distribuidor_id, v_contato_id int(11);
    DECLARE v_i, v_max smallint DEFAULT 1;
    DECLARE v_codigo char(32);


    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        /*GET DIAGNOSTICS @numero = NUMBER;
        GET DIAGNOSTICS CONDITION @numero @mensagem_erro = MESSAGE_TEXT;
        SELECT @mensagem_erro;*/
        
        ROLLBACK;
        SET p_msg = 'db_fatal_error';
    END;

    START TRANSACTION;

    SELECT pcd.patrocinador_id, pcd.pedido_id, p.situacao_pedido_id, pc.numero_vitrines
    INTO v_patrocinador_id, v_pedido_id, v_situacao_pedido_id, v_numero_vitrines
    FROM pre_cadastro_distribuidor pcd
        INNER JOIN pedido p ON pcd.pedido_id = p.id
        INNER JOIN pacote pc ON p.pacote_id = pc.id
    WHERE pcd.id = p_pre_cadastro_distribuidor_id
        AND pcd.distribuidor_id IS NULL
        AND p.distribuidor_id IS NULL;

    IF v_patrocinador_id IS NULL OR v_pedido_id IS NULL OR v_situacao_pedido_id IS NULL OR v_numero_vitrines IS NULL THEN
        SET p_msg = 'db_invalid_distributor_register';
    ELSEIF v_situacao_pedido_id <> 1 THEN
        SET p_msg = 'db_order_not_paid';
    ELSEIF (SELECT COUNT(*)
        FROM distribuidor
        WHERE usuario = p_usuario) > 0 THEN
        SET p_msg = 'db_user_already_exists';
    ELSEIF (SELECT COUNT(*)
            FROM distribuidor
            WHERE cpf = p_cpf) > 0 THEN
        SET p_msg = 'db_cpf_already_exists';
    ELSE
        INSERT distribuidor (nome, usuario, senha, cpf, data_nascimento, patrocinador_id, cidade_id, endereco,
            bairro, numero, complemento, cep, ativo, data_ativacao, data_criacao)
        VALUES (p_nome, p_usuario, p_senha, p_cpf, p_data_nascimento, v_patrocinador_id, p_cidade_id, p_endereco,
            p_bairro, p_numero, CASE WHEN TRIM(p_complemento) = '' THEN NULL ELSE p_complemento END, p_cep, 1,
            UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

        SET v_distribuidor_id = LAST_INSERT_ID();

        INSERT contato (tipo_contato_id, valor, data_criacao)
        VALUES (2, p_telefone, UNIX_TIMESTAMP());
        SET v_contato_id = LAST_INSERT_ID();
        INSERT rel_distribuidor_contato (distribuidor_id, contato_id)
        VALUES (v_distribuidor_id, v_contato_id);

        INSERT contato (tipo_contato_id, valor, data_criacao)
        VALUES (15, p_celular, UNIX_TIMESTAMP());
        SET v_contato_id = LAST_INSERT_ID();
        INSERT rel_distribuidor_contato (distribuidor_id, contato_id)
        VALUES (v_distribuidor_id, v_contato_id);

        INSERT contato (tipo_contato_id, valor, data_criacao)
        VALUES (1, p_email, UNIX_TIMESTAMP());
        SET v_contato_id = LAST_INSERT_ID();
        INSERT rel_distribuidor_contato (distribuidor_id, contato_id)
        VALUES (v_distribuidor_id, v_contato_id);

        UPDATE pre_cadastro_distribuidor
        SET distribuidor_id = v_distribuidor_id
        WHERE id = p_pre_cadastro_distribuidor_id;

        UPDATE pedido
        SET distribuidor_id = v_distribuidor_id
        WHERE id = v_pedido_id;

        -- CRIAR OS CÓDIGOS
        SELECT IFNULL(MAX(id) + 1, 1)
        INTO v_max
        FROM codigo;
    
        WHILE v_i <= v_numero_vitrines DO
            SET v_codigo = MD5(CONCAT(v_distribuidor_id, v_numero_vitrines, v_i, v_max, UTC_TIMESTAMP() + 0, RAND()));
            
            INSERT codigo (distribuidor_id, codigo, data_criacao)
            VALUES (v_distribuidor_id, v_codigo, UNIX_TIMESTAMP());
    
            SET v_max = v_max + 1;
            SET v_i = v_i + 1;
        END WHILE;

        SET p_msg = 'db_success_distributor_register';
    END IF;

    COMMIT;
END
